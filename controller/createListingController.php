<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';

class CreateListingController {
    private $car;

    public function __construct() {
        session_start();

        // Check if user is logged in and is an agent
        if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
            header("Location: ../login.php");
            exit();
        }

        $db = new DBconn();
        $this->car = new Car($db->getConn());
    }

    public function processRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->handleCreate($_POST);
            $message = $result['message'];

            if ($result['success']) {
                header("Location: ../boundary/viewAgentListings.php?message=" . urlencode($message));
                exit();
            } else {
                header("Location: ../boundary/createListing.php?message=" . urlencode($message));
                exit();
            }
        } else {
            header("Location: ../boundary/createListing.php");
            exit();
        }
    }

    public function handleCreate($data) {
        // Validate required fields
        if (!$this->validateListingData($data)) {
            return [
                'success' => false, 
                'message' => 'Required fields are missing'
            ];
        }

        // Add agent ID from session
        $data['agentId'] = $_SESSION['id'];

        // Call Car model to create listing
        $created = $this->car->createListing($data);

        return [
            'success' => $created,
            'message' => $created ? 'Listing created successfully' : 'Error creating listing'
        ];
    }

    private function validateListingData($data) {
        return !empty($data['title']) && 
               !empty($data['make']) && 
               !empty($data['model']) && 
               !empty($data['year']) && 
               !empty($data['price']) && 
               !empty($data['sellerId']);
    }
}

// Instantiate the controller and process the request when accessed directly
$controller = new CreateListingController();
$controller->processRequest();
?>
