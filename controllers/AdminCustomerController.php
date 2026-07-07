<?php

class AdminCustomerController {
    private $userBLL;

    public function __construct($pdo) {
        $userDAL = new UserDAL($pdo);
        $this->userBLL = new UserBLL($userDAL);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
            $clientId = $_POST['client_id'] ?? 0;
            if ($clientId) {
                $this->userBLL->toggleClientStatus($clientId);
            }
            header("Location: admin_customers.php");
            exit();
        }
        
        $clients = $this->userBLL->getAllClients();
        
        include __DIR__ . '/../views/admin/customers.php';
    }
}
