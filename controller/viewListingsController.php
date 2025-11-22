<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';
class ViewListingsController {
    private $car;

    public function __construct() {
        $db = new DBconn();
        $this->car = new Car($db->getConn());
    }

    public function handleViewListings() {
        $listings = $this->car->getListingsByAgentId($_SESSION['id']);
        
        if (!$listings) {
            return [
                'success' => false,
                'message' => 'Error retrieving listings',
                'listings' => null
            ];
        }

        return [
            'success' => true,
            'listings' => $listings
        ];
    }

    public function handleViewSingleListing($listingId) {
        $listing = $this->car->getListingById($listingId, $_SESSION['id']);
        
        if (!$listing) {
            return [
                'success' => false,
                'message' => 'Listing not found',
                'listing' => null
            ];
        }

        return [
            'success' => true,
            'listing' => $listing
        ];
    }
}
?>