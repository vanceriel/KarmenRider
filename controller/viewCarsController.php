<?php
// Include the database connection and Car model
include '../dbConnect.php';
include 'entity/Car.php';

// Instantiate the database connection
$db = new DBConn();
$conn = $db->getConn();

// Create an instance of the Car class
$carModel = new Car($conn);

// Fetch all cars (no search term required)
$cars = $carModel->getAllCars();

// Close the database connection
$conn->close();
?>
