<?php
require_once __DIR__ . '/../config/db.php';

try {
    // We explicitly alter the table to drop columns as requested by the user
    // First, check if columns exist before dropping to avoid errors if run multiple times.
    $stmt = $pdo->query("SHOW COLUMNS FROM tours");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $fieldsToDrop = ['slug', 'publication_status', 'pricing_status', 'currency', 'seo_title', 'seo_description', 'seo_keywords'];
    $dropped = [];
    
    // Some indexes might rely on slug, let's drop the unique index if it exists first
    $indexStmt = $pdo->query("SHOW INDEX FROM tours WHERE Key_name = 'slug'");
    if ($indexStmt->rowCount() > 0) {
        $pdo->exec("ALTER TABLE tours DROP INDEX slug");
    }

    foreach ($fieldsToDrop as $field) {
        if (in_array($field, $columns)) {
            $pdo->exec("ALTER TABLE tours DROP COLUMN $field");
            $dropped[] = $field;
        }
    }
    
    if (count($dropped) > 0) {
        echo "<h3 style='color:green'>Successfully dropped columns: " . implode(', ', $dropped) . "</h3>";
    } else {
        echo "<h3 style='color:blue'>No columns needed to be dropped (they may have already been removed).</h3>";
    }
} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
?>
