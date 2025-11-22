<?php
// Include the database connection and the User model
include '../dbConnect.php';
include '../entity/User.php';

// Instantiate the database connection
$db = new DBConn();
$conn = $db->getConn();

// Initialize search term
$searchTerm = isset($_POST['searchTerm']) ? $_POST['searchTerm'] : '';

// Create an instance of the User class
$userModel = new User($conn);

// Fetch users based on the search term
$users = $userModel->getUsers($searchTerm);

// Close the database connection
$conn->close();
?>
