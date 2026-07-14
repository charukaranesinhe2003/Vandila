<?php

class AdminAccountDAL
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        try {
            $this->pdo->exec("ALTER TABLE users ADD COLUMN status ENUM('ACTIVE','DISABLED') NOT NULL DEFAULT 'ACTIVE'");
        } catch (PDOException $e) {
            // Existing installations already have this column.
        }
    }

    public function getAll(): array
    {
        return $this->pdo->query("SELECT id, full_name, email, mobile, country, profile_photo, status, created_at
            FROM users WHERE role = 'ADMIN' ORDER BY status ASC, full_name ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, full_name, email, mobile, country, profile_photo, status, created_at
            FROM users WHERE id = ? AND role = 'ADMIN' LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function emailBelongsToAnother(string $email, int $ignoreId = 0): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
        $stmt->execute([$email, $ignoreId]);
        return (bool)$stmt->fetchColumn();
    }

    public function create(array $data, string $passwordHash): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, mobile, country, password, role, status)
            VALUES (?, ?, ?, ?, ?, 'ADMIN', ?)");
        $stmt->execute([$data['full_name'], $data['email'], $data['mobile'], $data['country'], $passwordHash, $data['status']]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data, ?string $passwordHash = null): void
    {
        $sql = 'UPDATE users SET full_name = ?, email = ?, mobile = ?, country = ?, status = ?';
        $params = [$data['full_name'], $data['email'], $data['mobile'], $data['country'], $data['status']];
        if ($passwordHash !== null) {
            $sql .= ', password = ?, oauth_provider = NULL, oauth_uid = NULL';
            $params[] = $passwordHash;
        }
        $sql .= " WHERE id = ? AND role = 'ADMIN'";
        $params[] = $id;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'ADMIN'");
        $stmt->execute([$id]);
    }

    public function activeCount(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE role = 'ADMIN' AND status = 'ACTIVE'")->fetchColumn();
    }
}
