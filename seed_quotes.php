<?php
require_once __DIR__ . '/config/init.php';

echo "<h1>Initializing Quote Management Database...</h1>";

try {
    global $pdo;

    // 1. Create Quotes Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS quotes (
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
    echo "<p>Table 'quotes' created.</p>";

    // 2. Create Quote Line Items Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS quote_line_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            quote_id INT NOT NULL,
            description VARCHAR(255) NOT NULL,
            unit_cost DECIMAL(10, 2) NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE
        )
    ");
    echo "<p>Table 'quote_line_items' created.</p>";

    // 3. Create Quote Templates Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS quote_templates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p>Table 'quote_templates' created.</p>";

    // 4. Create Quote Template Items Table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS quote_template_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            template_id INT NOT NULL,
            description VARCHAR(255) NOT NULL,
            default_cost DECIMAL(10, 2) NOT NULL,
            default_quantity INT NOT NULL DEFAULT 1,
            FOREIGN KEY (template_id) REFERENCES quote_templates(id) ON DELETE CASCADE
        )
    ");
    echo "<p>Table 'quote_template_items' created.</p>";

    // 5. Seed Default Templates
    // Check if templates exist
    $count = $pdo->query("SELECT COUNT(*) FROM quote_templates")->fetchColumn();
    if ($count == 0) {
        // Honeymoon Package
        $pdo->exec("INSERT INTO quote_templates (name, description) VALUES ('Honeymoon Base Package', 'Standard 5-day romantic getaway package.')");
        $templateId1 = $pdo->lastInsertId();
        
        $pdo->exec("INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) VALUES 
            ($templateId1, 'Luxury Accommodation (5 Nights)', 45000.00, 5),
            ($templateId1, 'Private Chauffeur & Vehicle', 12000.00, 5),
            ($templateId1, 'Romantic Dinner Setup', 15000.00, 1),
            ($templateId1, 'Airport Transfers', 8000.00, 2)
        ");

        // Adventure Package
        $pdo->exec("INSERT INTO quote_templates (name, description) VALUES ('Adventure Expedition Base', '7-day rugged adventure covering main trekking routes.')");
        $templateId2 = $pdo->lastInsertId();
        
        $pdo->exec("INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) VALUES 
            ($templateId2, 'Standard Accommodation (7 Nights)', 15000.00, 7),
            ($templateId2, 'Experienced Trekking Guide', 10000.00, 7),
            ($templateId2, 'National Park Entrance Fees', 5000.00, 3),
            ($templateId2, '4x4 Safari Jeep', 20000.00, 2)
        ");
        
        echo "<p>Default templates seeded successfully.</p>";
    } else {
        echo "<p>Templates already exist, skipping seed.</p>";
    }

    echo "<h3>Database ready for Quote Management!</h3>";
    echo "<a href='admin_dashboard.php'>Go to Dashboard</a>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
