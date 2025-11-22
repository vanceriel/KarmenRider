<?php
require_once '../entity/FavoriteCar.php';

class FavoriteCarsController {
    
    private $favoriteCarModel;

    public function __construct() {
        $this->favoriteCarModel = new FavoriteCar();
    }

    public function getFavoriteCars($buyerId, $searchTerm = '') {
        return $this->favoriteCarModel->getFavoriteCars($buyerId, $searchTerm);
    }

    public function addToFavorites($buyerId, $carId) {
        if ($this->favoriteCarModel->addToFavorites($buyerId, $carId)) {
            return json_encode(['success' => true]);
        } else {
            return json_encode(['success' => false, 'error' => 'Failed to add to favorites']);
        }
    }

    public function removeFromFavorites($buyerId, $carId) {
        if ($this->favoriteCarModel->removeFromFavorites($buyerId, $carId)) {
            return json_encode(['success' => true]);
        } else {
            return json_encode(['success' => false, 'error' => 'Failed to remove from favorites']);
        }
    }
}

// Handle actions
if (isset($_GET['action'])) {
    session_start();
    $controller = new FavoriteCarsController();
    $buyerId = $_SESSION['id'];

    if ($_GET['action'] == 'remove' && isset($_GET['carId'])) {
        echo $controller->removeFromFavorites($buyerId, $_GET['carId']);
    }
}
?>
