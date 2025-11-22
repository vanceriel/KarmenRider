<?php
// Include the database connection
require_once 'dbConnect.php'; // Adjust the path as needed
$dbConnection = new DBConn();
$conn = $dbConnection->getConn();

// Check if the connection was successful
if ($conn === null) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to create a new user
function createUser($conn, $username, $password, $role, $email) {
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL statement to insert the new user with email and status
    $stmt = $conn->prepare("INSERT INTO users (username, password, role, email, status) VALUES (?, ?, ?, ?, 'active')");

    if ($stmt) {
        // Bind parameters and execute the statement
        $stmt->bind_param("ssss", $username, $hashedPassword, $role, $email);
        if ($stmt->execute()) {
            echo "User $username created successfully with role $role.\n";
        } else {
            echo "Error creating user: " . $stmt->error . "\n";
        }
        $stmt->close(); // Close the statement
    } else {
        echo "Error preparing statement: " . $conn->error . "\n";
    }
}

// Creating admin user
createUser($conn, "admin1", "admin1_pw", "admin", "admin1@example.com");

// Creating buyer user
createUser($conn, "buyer1", "buyer1_pw", "buyer", "buyer1@example.com");

// Creating seller user
createUser($conn, "seller1", "seller1_pw", "seller", "seller1@example.com");

// Creating agent user
createUser($conn, "agent1", "agent1_pw", "agent", "agent1@example.com");

// Close the database connection
$conn->close();
?>
