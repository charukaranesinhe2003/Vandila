<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI execution only.\n");
}

require_once __DIR__ . '/../config/db.php';

$directory = __DIR__ . '/backups';
if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
    throw new RuntimeException('Unable to create backup directory.');
}
$path = $directory . '/vandila_tours_db_before_production_seed_' . date('Ymd_His') . '.sql';
$stream = fopen($path, 'wb');
if (!$stream) throw new RuntimeException('Unable to open backup file.');

fwrite($stream, "-- Vandila Tours local backup created " . date(DATE_ATOM) . "\n");
fwrite($stream, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");

$tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\'')->fetchAll(PDO::FETCH_NUM);
foreach ($tables as [$table]) {
    $quotedTable = '`' . str_replace('`', '``', $table) . '`';
    $create = $pdo->query("SHOW CREATE TABLE {$quotedTable}")->fetch(PDO::FETCH_NUM)[1];
    fwrite($stream, "DROP TABLE IF EXISTS {$quotedTable};\n{$create};\n\n");
    $rows = $pdo->query("SELECT * FROM {$quotedTable}", PDO::FETCH_ASSOC);
    while ($row = $rows->fetch()) {
        $columns = implode(',', array_map(fn($name) => '`' . str_replace('`', '``', $name) . '`', array_keys($row)));
        $values = implode(',', array_map(fn($value) => $value === null ? 'NULL' : $pdo->quote((string)$value), array_values($row)));
        fwrite($stream, "INSERT INTO {$quotedTable} ({$columns}) VALUES ({$values});\n");
    }
    fwrite($stream, "\n");
}

fwrite($stream, "SET FOREIGN_KEY_CHECKS=1;\n");
fclose($stream);
echo $path . PHP_EOL;
