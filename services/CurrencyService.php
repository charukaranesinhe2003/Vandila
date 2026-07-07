<?php

class CurrencyService {
    private PDO $pdo;
    private const BASE = 'LKR';
    private const CACHE_HOURS = 12;

    private array $supported = [
        'LKR' => ['label' => 'Sri Lankan Rupee', 'symbol' => 'LKR', 'decimals' => 0],
        'USD' => ['label' => 'US Dollar', 'symbol' => 'USD', 'decimals' => 0],
        'EUR' => ['label' => 'Euro', 'symbol' => 'EUR', 'decimals' => 0],
        'GBP' => ['label' => 'British Pound', 'symbol' => 'GBP', 'decimals' => 0],
        'AUD' => ['label' => 'Australian Dollar', 'symbol' => 'AUD', 'decimals' => 0],
        'CAD' => ['label' => 'Canadian Dollar', 'symbol' => 'CAD', 'decimals' => 0],
        'INR' => ['label' => 'Indian Rupee', 'symbol' => 'INR', 'decimals' => 0],
        'CNY' => ['label' => 'Chinese Yuan', 'symbol' => 'CNY', 'decimals' => 0],
        'JPY' => ['label' => 'Japanese Yen', 'symbol' => 'JPY', 'decimals' => 0],
        'CHF' => ['label' => 'Swiss Franc', 'symbol' => 'CHF', 'decimals' => 0],
    ];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->ensureTable();
    }

    public function supported(): array {
        return $this->supported;
    }

    public function currentCurrency(): string {
        $code = strtoupper((string)($_SESSION['currency_code'] ?? self::BASE));
        return isset($this->supported[$code]) ? $code : self::BASE;
    }

    public function setCurrency(string $code): string {
        $code = strtoupper(trim($code));
        if (!isset($this->supported[$code])) {
            $code = self::BASE;
        }
        $_SESSION['currency_code'] = $code;
        return $code;
    }

    public function rates(bool $forceRefresh = false): array {
        $cached = $this->cachedRates();
        if (!$forceRefresh && $cached && !$this->isStale($cached['fetched_at'])) {
            return $cached['rates'];
        }

        $fresh = $this->fetchLiveRates();
        if ($fresh) {
            $this->saveRates($fresh);
            return $fresh;
        }

        return $cached['rates'] ?? $this->fallbackRates();
    }

    public function convert(float $lkrAmount, ?string $currency = null): float {
        $currency = $currency ? strtoupper($currency) : $this->currentCurrency();
        if ($currency === self::BASE || !isset($this->supported[$currency])) {
            return $lkrAmount;
        }
        $rates = $this->rates(false);
        return $lkrAmount * (float)($rates[$currency] ?? 1);
    }

    public function format(float $lkrAmount, ?string $currency = null): string {
        $currency = $currency ? strtoupper($currency) : $this->currentCurrency();
        $meta = $this->supported[$currency] ?? $this->supported[self::BASE];
        $amount = $this->convert($lkrAmount, $currency);
        return $meta['symbol'] . ' ' . number_format($amount, (int)$meta['decimals']);
    }

    public function payload(bool $forceRefresh = false): array {
        $rates = $this->rates($forceRefresh);
        return [
            'base' => self::BASE,
            'currency' => $this->currentCurrency(),
            'rates' => $rates,
            'supported' => $this->supported,
            'updated_at' => $this->cachedRates()['fetched_at'] ?? null,
        ];
    }

    private function ensureTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS currency_rates (
                id INT AUTO_INCREMENT PRIMARY KEY,
                base_currency VARCHAR(3) NOT NULL UNIQUE,
                rates_json JSON NOT NULL,
                fetched_at DATETIME NOT NULL,
                source VARCHAR(255) DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    private function cachedRates(): ?array {
        $stmt = $this->pdo->prepare("SELECT rates_json, fetched_at FROM currency_rates WHERE base_currency = ? LIMIT 1");
        $stmt->execute([self::BASE]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $rates = json_decode($row['rates_json'], true);
        if (!is_array($rates)) {
            return null;
        }
        $rates[self::BASE] = 1;
        return ['rates' => $rates, 'fetched_at' => $row['fetched_at']];
    }

    private function isStale(string $fetchedAt): bool {
        return strtotime($fetchedAt) < (time() - self::CACHE_HOURS * 3600);
    }

    private function saveRates(array $rates): void {
        $rates[self::BASE] = 1;
        $stmt = $this->pdo->prepare("
            INSERT INTO currency_rates (base_currency, rates_json, fetched_at, source)
            VALUES (?, ?, NOW(), ?)
            ON DUPLICATE KEY UPDATE rates_json = VALUES(rates_json), fetched_at = VALUES(fetched_at), source = VALUES(source)
        ");
        $stmt->execute([self::BASE, json_encode($rates), 'https://open.er-api.com/v6/latest/LKR']);
    }

    private function fetchLiveRates(): ?array {
        $url = 'https://open.er-api.com/v6/latest/' . self::BASE;
        $body = null;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $body = curl_exec($ch);
            curl_close($ch);
        }

        if (!$body && ini_get('allow_url_fopen')) {
            $context = stream_context_create(['http' => ['timeout' => 6]]);
            $body = @file_get_contents($url, false, $context);
        }

        if (!$body) {
            return null;
        }

        $data = json_decode($body, true);
        if (!is_array($data) || ($data['result'] ?? '') !== 'success' || empty($data['rates']) || !is_array($data['rates'])) {
            return null;
        }

        $rates = [self::BASE => 1];
        foreach (array_keys($this->supported) as $code) {
            if ($code === self::BASE) {
                continue;
            }
            if (isset($data['rates'][$code])) {
                $rates[$code] = (float)$data['rates'][$code];
            }
        }

        return count($rates) > 1 ? $rates : null;
    }

    private function fallbackRates(): array {
        return [
            'LKR' => 1,
            'USD' => 0.0033,
            'EUR' => 0.0030,
            'GBP' => 0.0026,
            'AUD' => 0.0050,
            'CAD' => 0.0045,
            'INR' => 0.28,
            'CNY' => 0.024,
            'JPY' => 0.52,
            'CHF' => 0.0029,
        ];
    }
}
