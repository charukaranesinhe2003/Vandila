<?php
class ContactMessageBLL {
    private $dal;

    public function __construct($dal) {
        $this->dal = $dal;
    }

    public function submitMessage($data) {
        if (empty($data['name']) || empty($data['email']) || empty($data['message'])) {
            return ['success' => false, 'error' => 'Name, email, and message are required.'];
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Invalid email address.'];
        }

        if ($this->dal->createMessage($data)) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'Failed to submit message. Please try again later.'];
        }
    }

    public function getAllMessages() {
        return $this->dal->getAllMessages();
    }
}
