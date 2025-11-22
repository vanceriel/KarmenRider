<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';

class SearchListingsController {
    private $car;

    public function __construct() {
        $db = new DBconn();
        $this->car = new Car($db->getConn());
    }

    public function handleSearch($searchTerm) {
        if (empty($searchTerm)) {
            return [
                'success' => false,
                'message' => 'Search term is required',
                'listings' => null
            ];
        }

        $listings = $this->car->searchListings($_SESSION['id'], $searchTerm);

        return [
            'success' => true,
            'listings' => $listings
        ];
    }
}
?>