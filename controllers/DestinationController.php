<?php
require_once __DIR__ . '/../dal/DestinationDAL.php';
require_once __DIR__ . '/../bll/DestinationBLL.php';

class DestinationController {
    private $bll;
    private $dal;

    public function __construct() {
        global $pdo;
        $this->dal = new DestinationDAL($pdo);
        $this->bll = new DestinationBLL($this->dal);
    }

    public function handleAdminDestinations() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit;
        }

        require_once __DIR__ . '/../dal/TourDAL.php';
        global $pdo;
        $tourDAL = new TourDAL($pdo);
        $allTours = $tourDAL->getAllTours();
        $destinations = $this->bll->getAllDestinations();

        require_once __DIR__ . '/../views/admin/admin_destinations.php';
    }

    public function handleApi() {
        header('Content-Type: application/json');
        
        // Only allow admins
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            exit;
        }

        $method = $_SERVER['REQUEST_METHOD'];
        
        if ($method === 'GET') {
            $action = $_GET['action'] ?? '';
            
            if ($action === 'list') {
                $destinations = $this->bll->getAllDestinations();
                echo json_encode(['success' => true, 'destinations' => $destinations]);
                exit;
            } elseif ($action === 'get') {
                $id = $_GET['id'] ?? null;
                if ($id) {
                    $destination = $this->bll->getDestinationById($id);
                    echo json_encode(['success' => true, 'destination' => $destination]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'No ID provided']);
                }
                exit;
            }
        } elseif ($method === 'POST') {
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            $action = $data['action'] ?? '';
            
            if ($action === 'create') {
                $result = $this->bll->createDestination($data);
                echo json_encode($result);
                exit;
            } elseif ($action === 'update') {
                $id = $data['id'] ?? null;
                $result = $this->bll->updateDestination($id, $data);
                echo json_encode($result);
                exit;
            } elseif ($action === 'delete') {
                $id = $data['id'] ?? null;
                $result = $this->bll->deleteDestination($id);
                echo json_encode($result);
                exit;
            }
        }
        
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        exit;
    }
}
