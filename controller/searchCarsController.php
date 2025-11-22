<?php
/* This is view & search Cars Controller */

// Include the database connection and Car model
include '../dbConnect.php';
include '../entity/Car.php';

// Start the session to access the logged-in user's information
session_start();

// Instantiate the database connection
$db = new DBConn();
$conn = $db->getConn();

// Initialize search term
$searchTerm = isset($_POST['searchTerm']) ? $_POST['searchTerm'] : '';

// Create an instance of the Car class
$carModel = new Car($conn);

// Handle the add to favorites action
if (isset($_POST['addToFavorites'])) {
    // Ensure the user is logged in and has a buyer role
    if (isset($_SESSION['logged']) && $_SESSION['role'] === 'buyer') {
        $buyerId = $_SESSION['id']; // Get the logged-in buyer's ID
        $carId = $_POST['carId']; // Get the car ID from the form

        // Add the car to favorites using the Car model
        $added = $carModel->addToFavorites($buyerId, $carId);

        if ($added) {
            // Success message or redirect (Optional)
            echo "<script>alert('Car added to favorites successfully!');</script>";
        } else {
            // Failure message (Optional)
            echo "<script>alert('Car is already in your favorites.');</script>";
        }
    } else {
        echo "<script>alert('You must be logged in as a buyer to add cars to favorites.');</script>";
    }
}

// Fetch cars based on the search term
$carsResult = $carModel->searchCars($searchTerm);

// Initialize an array to store cars
$cars = [];

// Check if any cars are returned
if ($carsResult->num_rows > 0) {
    // Fetch all cars into the $cars array
    while ($row = $carsResult->fetch_assoc()) {
        $cars[] = $row;
    }

    // Increment view count for each car
    foreach ($cars as $car) {
        $carId = $car['id'];
        $carModel->incrementViewCount($carId);
    }
}

// Close the database connection
$conn->close();
?>
