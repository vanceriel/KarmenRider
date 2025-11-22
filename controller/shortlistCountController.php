<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';

class ShortlistCountController {
    private $car;

    public function __construct() {
        $db = new DBconn();
        $conn = $db->getConn();
        $this->car = new Car($conn);
    }

    public function getShortlistCount($carId) {
        return $this->car->getShortlistCount($carId);
    }

    public function getCarsBySellerId($sellerId) {
        return $this->car->getCarsBySellerId($sellerId);
    }
}
?>
