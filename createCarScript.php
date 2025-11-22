<?php
// Include the database connection
require_once 'dbConnect.php'; // Adjust the path if needed
$dbConnection = new DBConn();
$conn = $dbConnection->getConn();

// Check if the connection was successful
if ($conn === null) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to add a car to the cars table
function addCar($conn, $model, $price, $sold, $year, $color, $mileage) {
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO cars (model, price, sold, year, color, mileage, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");

    if ($stmt) {
        // Bind parameters to the prepared statement
        $stmt->bind_param("sdisss", $model, $price, $sold, $year, $color, $mileage);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            echo "Car $model added successfully.\n";
        } else {
            echo "Error adding car: " . $stmt->error . "\n";
        }
        $stmt->close(); // Close the statement
    } else {
        echo "Error preparing statement: " . $conn->error . "\n";
    }
}

// Insert car records
addCar($conn, 'Toyota Camry', 19999.99, false, 2021, 'White', 15000);
addCar($conn, 'Honda Civic', 17500.00, true, 2019, 'Black', 32000);
addCar($conn, 'Ford Mustang', 35000.00, false, 2020, 'Red', 22000);

// Close the database connection
$conn->close();
?>
