<?php
require_once __DIR__ . '/../dal/QuoteDAL.php';
require_once __DIR__ . '/../dal/TourRequestDAL.php';

class QuoteBLL {
    private $quoteDal;
    private $tourRequestDal;
    
    public function __construct($pdo) {
        $this->quoteDal = new QuoteDAL($pdo);
        $this->tourRequestDal = new TourRequestDAL($pdo);
    }
    
    public function getTemplates() {
        return $this->quoteDal->getAllTemplates();
    }
    
    public function getTemplateItems($templateId) {
        return $this->quoteDal->getTemplateItems($templateId);
    }
    
    public function getQuotesByClientId($clientId) {
        return $this->quoteDal->getQuotesByClientId($clientId);
    }
    
    public function getQuoteByRequestId($reqId) {
        return $this->quoteDal->getQuoteByRequestId($reqId);
    }
    
    public function acceptQuote($quoteId, $requestId) {
        try {
            // Update Quote Status to ACCEPTED
            $this->quoteDal->updateQuoteStatus($quoteId, 'ACCEPTED');
            // Update Request Status to CONFIRMED
            $this->tourRequestDal->updateRequestStatus($requestId, 'CONFIRMED');
            
            return ['success' => true, 'message' => 'Quote accepted successfully.'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function saveQuote($data) {
        // Validate inputs
        if (empty($data['request_id']) || empty($data['client_id']) || empty($data['items'])) {
            return ['success' => false, 'error' => 'Missing required fields or line items.'];
        }
        
        // Calculate Total
        $total = 0;
        foreach ($data['items'] as $item) {
            $total += ($item['cost'] * $item['qty']);
        }
        
        try {
            $existingQuote = $this->quoteDal->getQuoteByRequestId($data['request_id']);
            
            if ($existingQuote) {
                $quoteId = $existingQuote['id'];
                $this->quoteDal->updateQuote($quoteId, $total);
                $this->quoteDal->deleteQuoteItems($quoteId);
            } else {
                $quoteData = [
                    'request_id' => $data['request_id'],
                    'client_id' => $data['client_id'],
                    'total_amount' => $total,
                    'valid_until' => $data['valid_until'] ?? date('Y-m-d', strtotime('+30 days'))
                ];
                $quoteId = $this->quoteDal->createQuote($quoteData);
            }
            
            // Add Line Items
            foreach ($data['items'] as $item) {
                $this->quoteDal->addLineItem($quoteId, $item['desc'], $item['cost'], $item['qty']);
            }
            
            // Update Quote Status to PENDING_CLIENT_APPROVAL
            $this->quoteDal->updateQuoteStatus($quoteId, 'PENDING_CLIENT_APPROVAL');
            
            // Update Original Request Status to AWAITING_CONFIRMATION
            $this->tourRequestDal->updateRequestStatus($data['request_id'], 'AWAITING_CONFIRMATION');
            
            return ['success' => true, 'quote_id' => $quoteId, 'message' => 'Quote saved and sent successfully.'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function saveTemplate($name, $desc, $items) {
        if (empty($name) || empty($items)) {
            return ['success' => false, 'error' => 'Template name and items are required.'];
        }
        
        try {
            $templateId = $this->quoteDal->createTemplate($name, $desc);
            foreach ($items as $item) {
                $this->quoteDal->addTemplateItem($templateId, $item['desc'], $item['cost'], $item['qty']);
            }
            return ['success' => true, 'message' => 'Template saved.'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function updateTemplate($id, $name, $desc, $items) {
        if (empty($id) || empty($name) || empty($items)) {
            return ['success' => false, 'error' => 'Template ID, name and items are required.'];
        }
        
        try {
            $this->quoteDal->updateTemplate($id, $name, $desc);
            $this->quoteDal->deleteTemplateItems($id);
            foreach ($items as $item) {
                $this->quoteDal->addTemplateItem($id, $item['desc'], $item['cost'], $item['qty']);
            }
            return ['success' => true, 'message' => 'Template updated.'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
}
