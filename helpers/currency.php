<?php

function vt_currency_service(): CurrencyService {
    global $pdo;
    static $service = null;
    if ($service === null) {
        $service = new CurrencyService($pdo);
    }
    return $service;
}

function vt_currency_code(): string {
    return vt_currency_service()->currentCurrency();
}

function vt_currency_options(): array {
    return vt_currency_service()->supported();
}

function vt_money(float $lkrAmount, array $attrs = []): string {
    $service = vt_currency_service();
    $attrText = '';
    foreach ($attrs as $key => $value) {
        $attrText .= ' ' . htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') . '="' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '"';
    }
    return '<span class="js-currency-price" data-lkr="' . htmlspecialchars((string)$lkrAmount, ENT_QUOTES, 'UTF-8') . '"' . $attrText . '>' .
        htmlspecialchars($service->format($lkrAmount), ENT_QUOTES, 'UTF-8') .
        '</span>';
}

function vt_price_from_label(?string $label): ?float {
    if (!$label) {
        return null;
    }
    if (preg_match('/([0-9]+(?:,[0-9]{3})*(?:\.[0-9]+)?|[0-9]+(?:\.[0-9]+)?)/', $label, $matches)) {
        return (float)str_replace(',', '', $matches[1]);
    }
    return null;
}
