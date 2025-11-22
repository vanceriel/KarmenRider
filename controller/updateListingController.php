<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';

class UpdateListingController {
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
            // Get listing ID from POST data
            if (isset($_POST['listingId'])) {
                $listingId = (int)$_POST['listingId'];
                $result = $this->handleUpdate($listingId, $_POST);
                $message = $result['message'];
                if ($result['success']) {
                    header("Location: ../boundary/viewAgentListings.php?message=" . urlencode($message));
                    exit();
                } else {
                    header("Location: ../boundary/editListing.php?id=" . $listingId . "&message=" . urlencode($message));
                    exit();
                }
            } else {
                header("Location: ../boundary/viewAgentListings.php?message=" . urlencode("Invalid request"));
                exit();
            }
        } else {
            header("Location: ../boundary/viewAgentListings.php");
            exit();
        }
    }

    public function handleUpdate($listingId, $data) {
        if (!$this->validateListingData($data)) {
            return [
                'success' => false,
                'message' => 'Required fields are missing'
            ];
        }

        $updated = $this->car->updateListing($listingId, $_SESSION['id'], $data);

        return [
            'success' => $updated,
            'message' => $updated ? 'Listing updated successfully' : 'Error updating listing'
        ];
    }

    private function validateListingData($data) {
        return !empty($data['title']) && 
               !empty($data['make']) && 
               !empty($data['model']) && 
               !empty($data['year']) && 
               !empty($data['price']);
    }
}

// Instantiate the controller and process the request when accessed directly
$controller = new UpdateListingController();
$controller->processRequest();
?>
