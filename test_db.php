<?php
require_once __DIR__ . '/config/init.php';

try {
    // 1. Drop the FK from bookings
    $stmt = $pdo->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'bookings' AND COLUMN_NAME = 'quote_id' AND REFERENCED_TABLE_NAME = 'quotes'");
    $fk = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fk) {
        $pdo->exec("ALTER TABLE bookings DROP FOREIGN KEY " . $fk['CONSTRAINT_NAME']);
    }

    // 2. Drop the FKs from quote_line_items
    $stmt = $pdo->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'quote_line_items' AND COLUMN_NAME = 'quote_id' AND REFERENCED_TABLE_NAME = 'quotes'");
    while($fk = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $pdo->exec("ALTER TABLE quote_line_items DROP FOREIGN KEY " . $fk['CONSTRAINT_NAME']);
    }

    // 3. Drop quotes completely
    $pdo->exec("DROP TABLE IF EXISTS quotes");
    
    // 4. Recreate quotes with the correct schema
    $pdo->exec("
        CREATE TABLE quotes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            request_id INT NOT NULL,
            client_id INT NOT NULL,
            status ENUM('DRAFT', 'PENDING_CLIENT_APPROVAL', 'ACCEPTED', 'REJECTED', 'EXPIRED') DEFAULT 'DRAFT',
            total_amount DECIMAL(10, 2) DEFAULT 0.00,
            valid_until DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (request_id) REFERENCES custom_tour_requests(id) ON DELETE CASCADE,
            FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");
    
    // 5. Restore bookings FK
    $pdo->exec("ALTER TABLE bookings ADD FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE SET NULL");

    // 6. Ensure quote_line_items is ok
    $pdo->exec("DROP TABLE IF EXISTS quote_line_items");
    $pdo->exec("
        CREATE TABLE quote_line_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            quote_id INT NOT NULL,
            description VARCHAR(255) NOT NULL,
            unit_cost DECIMAL(10, 2) NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE
        )
    ");

    echo "Successfully recreated quotes table with the correct schema.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
