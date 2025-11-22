<?php
require_once '../entity/Car.php';
require_once '../dbConnect.php';


class ViewCountController {
    private $car;

    public function __construct() {
        $db = new DBconn();
        $conn = $db->getConn();
        $this->car = new Car($conn);
    }

    public function getViewCount($carId) {
        return $this->car->getViewCount($carId);
    }
    
    public function getCarsBySellerId($sellerId) {
        return $this->car->getCarsBySellerId($sellerId);
    }
}
?>