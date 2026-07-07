<?php
class QuoteDAL {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ensureTablesExist();
    }
    
    private function ensureTablesExist() {
        try {
            // Check if tables exist
            $this->pdo->query("SELECT 1 FROM quote_templates LIMIT 1");
        } catch (PDOException $e) {
            // Tables don't exist, create them
            $this->pdo->exec("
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
            
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS quote_line_items (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    quote_id INT NOT NULL,
                    description VARCHAR(255) NOT NULL,
                    unit_cost DECIMAL(10, 2) NOT NULL,
                    quantity INT NOT NULL DEFAULT 1,
                    FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE
                )
            ");
            
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS quote_templates (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    description TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS quote_template_items (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    template_id INT NOT NULL,
                    description VARCHAR(255) NOT NULL,
                    default_cost DECIMAL(10, 2) NOT NULL,
                    default_quantity INT NOT NULL DEFAULT 1,
                    FOREIGN KEY (template_id) REFERENCES quote_templates(id) ON DELETE CASCADE
                )
            ");
            
            // Seed Default Templates
            $this->pdo->exec("INSERT INTO quote_templates (name, description) VALUES ('Honeymoon Base Package', 'Standard 5-day romantic getaway package.')");
            $templateId1 = $this->pdo->lastInsertId();
            
            $this->pdo->exec("INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) VALUES 
                ($templateId1, 'Luxury Accommodation (5 Nights)', 45000.00, 5),
                ($templateId1, 'Private Chauffeur & Vehicle', 12000.00, 5),
                ($templateId1, 'Romantic Dinner Setup', 15000.00, 1),
                ($templateId1, 'Airport Transfers', 8000.00, 2)
            ");
    
            $this->pdo->exec("INSERT INTO quote_templates (name, description) VALUES ('Adventure Expedition Base', '7-day rugged adventure covering main trekking routes.')");
            $templateId2 = $this->pdo->lastInsertId();
            
            $this->pdo->exec("INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) VALUES 
                ($templateId2, 'Standard Accommodation (7 Nights)', 15000.00, 7),
                ($templateId2, 'Experienced Trekking Guide', 10000.00, 7),
                ($templateId2, 'National Park Entrance Fees', 5000.00, 3),
                ($templateId2, '4x4 Safari Jeep', 20000.00, 2)
            ");
        }
    }
    
    // --- Quote Operations ---
    
    public function createQuote($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO quotes (request_id, client_id, status, total_amount, valid_until) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['request_id'], $data['client_id'], 'DRAFT', $data['total_amount'], $data['valid_until']
        ]);
        return $this->pdo->lastInsertId();
    }
    
    public function updateQuoteStatus($quoteId, $status) {
        $stmt = $this->pdo->prepare("UPDATE quotes SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $quoteId]);
    }
    
    public function updateQuote($id, $totalAmount) {
        $stmt = $this->pdo->prepare("UPDATE quotes SET total_amount = ? WHERE id = ?");
        return $stmt->execute([$totalAmount, $id]);
    }
    
    public function deleteQuoteItems($quoteId) {
        $stmt = $this->pdo->prepare("DELETE FROM quote_line_items WHERE quote_id = ?");
        return $stmt->execute([$quoteId]);
    }
    
    // --- Line Item Operations ---
    
    public function getQuotesByClientId($clientId) {
        // Fetch all quotes for the client with the parent request's basic info
        $stmt = $this->pdo->prepare("
            SELECT q.*, r.destination, r.start_date, r.end_date, r.status as request_status
            FROM quotes q
            JOIN custom_tour_requests r ON q.request_id = r.id
            WHERE q.client_id = ?
            ORDER BY q.created_at DESC
        ");
        $stmt->execute([$clientId]);
        $quotes = $stmt->fetchAll();
        
        // Hydrate quotes with their line items
        foreach ($quotes as &$quote) {
            $quote['items'] = $this->getLineItemsByQuoteId($quote['id']);
        }
        
        return $quotes;
    }
    
    public function getLineItemsByQuoteId($quoteId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quote_line_items WHERE quote_id = ?");
        $stmt->execute([$quoteId]);
        return $stmt->fetchAll();
    }
    
    public function getQuoteByRequestId($reqId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quotes WHERE request_id = ? LIMIT 1");
        $stmt->execute([$reqId]);
        $quote = $stmt->fetch();
        if ($quote) {
            $quote['items'] = $this->getLineItemsByQuoteId($quote['id']);
        }
        return $quote;
    }
    
    public function addLineItem($quoteId, $description, $unitCost, $quantity) {
        $stmt = $this->pdo->prepare("
            INSERT INTO quote_line_items (quote_id, description, unit_cost, quantity) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$quoteId, $description, $unitCost, $quantity]);
    }
    
    // --- Template Operations ---
    
    public function getAllTemplates() {
        $stmt = $this->pdo->query("SELECT * FROM quote_templates ORDER BY name ASC");
        return $stmt->fetchAll();
    }
    
    public function getTemplateItems($templateId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quote_template_items WHERE template_id = ?");
        $stmt->execute([$templateId]);
        return $stmt->fetchAll();
    }
    
    public function createTemplate($name, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO quote_templates (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        return $this->pdo->lastInsertId();
    }
    
    public function addTemplateItem($templateId, $description, $cost, $qty) {
        $stmt = $this->pdo->prepare("
            INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$templateId, $description, $cost, $qty]);
    }
    
    public function updateTemplate($id, $name, $description) {
        $stmt = $this->pdo->prepare("UPDATE quote_templates SET name = ?, description = ? WHERE id = ?");
        return $stmt->execute([$name, $description, $id]);
    }
    
    public function deleteTemplateItems($templateId) {
        $stmt = $this->pdo->prepare("DELETE FROM quote_template_items WHERE template_id = ?");
        return $stmt->execute([$templateId]);
    }
}
