<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';

class SuspendListingController {
    private $car;

    public function __construct() {
        session_start();
        // Check if user is logged in and is an agent
        if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
            header("Location: login.php");
            exit();
        }

        $db = new DBconn();
        $this->car = new Car($db->getConn());
    }

    public function processRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'], $_POST['listingId'])) {
                $action = $_POST['action'];
                $listingId = $_POST['listingId'];
    
                switch ($action) {
                    case 'suspend':
                        $result = $this->handleSuspend($listingId);
                        break;
                    case 'reactivate':
                        $result = $this->handleReactivate($listingId);
                        break;
                    default:
                        $result = ['message' => 'Invalid action'];
                        break;
                }
            } else {
                $result = ['message' => 'Invalid request'];
            }

            // Redirect back to viewAgentListings.php with a message
            $message = $result['message'];
            header("Location: viewAgentListings.php?message=" . urlencode($message));
            exit();
        } else {
            // Invalid request method
            header("Location: viewAgentListings.php");
            exit();
        }
    }

    public function handleSuspend($listingId) {
        $suspended = $this->car->suspendListing($listingId, $_SESSION['id']);

        return [
            'success' => $suspended,
            'message' => $suspended ? 'Listing suspended successfully' : 'Error suspending listing'
        ];
    }

    public function handleReactivate($listingId) {
        $reactivated = $this->car->reactivateListing($listingId, $_SESSION['id']);

        return [
            'success' => $reactivated,
            'message' => $reactivated ? 'Listing reactivated successfully' : 'Error reactivating listing'
        ];
    }
}
?>
