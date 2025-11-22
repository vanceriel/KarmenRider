<?php
// Include the database connection
require_once 'dbConnect.php';
$dbConnection = new DBconn();
$conn = $dbConnection->getConn();

// Check if the connection was successful
if ($conn === null) {
    die("Connection failed: " . mysqli_connect_error());
}

// Clear existing data
echo "Cleaning up existing data...\n";
$tables = ['reviews', 'favoriteCarLists', 'cars', 'userProfiles', 'users'];

foreach ($tables as $table) {
    $sql = "DELETE FROM $table";
    if ($conn->query($sql)) {
        echo "Cleared $table table.\n";
    }
}

// Reset auto-increment values
foreach ($tables as $table) {
    $sql = "ALTER TABLE $table AUTO_INCREMENT = 1";
    if ($conn->query($sql)) {
        echo "Reset auto-increment for $table table.\n";
    }
}

// for admin1 details
$username = "admin1";
$password = "admin1_pw";
$role = "admin";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, 'active')");

if ($stmt) {
    $stmt->bind_param("sss", $username, $hashedPassword, $role);
    if ($stmt->execute()) {
        $admin1Id = $stmt->insert_id;
        echo "User $username created successfully with role $role.\n";
        
        // Create admin1 profile
        $stmt2 = $conn->prepare("INSERT INTO userProfiles (userId, firstName, lastName, email, phoneNumber, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt2) {
            $firstName = "Admin1";
            $lastName = "Smith";
            $email = "admin1@example.com";
            $phone = "1111111111";
            $address = "123 Admin St";
            
            $stmt2->bind_param("isssss", $admin1Id, $firstName, $lastName, $email, $phone, $address);
            if ($stmt2->execute()) {
                echo "Profile created for admin1.\n";
            }
            $stmt2->close();
        }
    } else {
        echo "Error creating user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// for buyer1 details
$username = "buyer1";
$password = "buyer1_pw";
$role = "buyer";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, 'active')");

if ($stmt) {
    $stmt->bind_param("sss", $username, $hashedPassword, $role);
    if ($stmt->execute()) {
        $buyer1Id = $stmt->insert_id;
        echo "User $username created successfully with role $role.\n";
        
        // Create buyer1 profile
        $stmt2 = $conn->prepare("INSERT INTO userProfiles (userId, firstName, lastName, email, phoneNumber, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt2) {
            $firstName = "Buyer1";
            $lastName = "Brown";
            $email = "buyer1@example.com";
            $phone = "2222222221";
            $address = "123 Buyer Ave";
            
            $stmt2->bind_param("isssss", $buyer1Id, $firstName, $lastName, $email, $phone, $address);
            if ($stmt2->execute()) {
                echo "Profile created for buyer1.\n";
            }
            $stmt2->close();
        }
    } else {
        echo "Error creating user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// for seller1 details
$username = "seller1";
$password = "seller1_pw";
$role = "seller";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, 'active')");

if ($stmt) {
    $stmt->bind_param("sss", $username, $hashedPassword, $role);
    if ($stmt->execute()) {
        $seller1Id = $stmt->insert_id;
        echo "User $username created successfully with role $role.\n";
        
        // Create seller1 profile
        $stmt2 = $conn->prepare("INSERT INTO userProfiles (userId, firstName, lastName, email, phoneNumber, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt2) {
            $firstName = "Seller1";
            $lastName = "Davis";
            $email = "seller1@example.com";
            $phone = "3333333331";
            $address = "123 Seller Rd";
            
            $stmt2->bind_param("isssss", $seller1Id, $firstName, $lastName, $email, $phone, $address);
            if ($stmt2->execute()) {
                echo "Profile created for seller1.\n";
            }
            $stmt2->close();
        }
    } else {
        echo "Error creating user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// for agent1 details
$username = "agent1";
$password = "agent1_pw";
$role = "agent";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, 'active')");

if ($stmt) {
    $stmt->bind_param("sss", $username, $hashedPassword, $role);
    if ($stmt->execute()) {
        $agent1Id = $stmt->insert_id;
        echo "User $username created successfully with role $role.\n";
        
        // Create agent1 profile
        $stmt2 = $conn->prepare("INSERT INTO userProfiles (userId, firstName, lastName, email, phoneNumber, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt2) {
            $firstName = "Agent1";
            $lastName = "Taylor";
            $email = "agent1@example.com";
            $phone = "4444444441";
            $address = "123 Agent Blvd";
            
            $stmt2->bind_param("isssss", $agent1Id, $firstName, $lastName, $email, $phone, $address);
            if ($stmt2->execute()) {
                echo "Profile created for agent1.\n";
            }
            $stmt2->close();
        }
    } else {
        echo "Error creating user: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// Create a car listing
$stmt = $conn->prepare("
    INSERT INTO cars (
        agentId, sellerId, title, description, make, model, 
        year, price, image, mileage, color, vehicleType
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if ($stmt) {
    $title = "2019 Toyota Camry - Excellent Condition";
    $description = "Well-maintained Toyota Camry with low mileage";
    $make = "Toyota";
    $model = "Camry";
    $year = 2019;
    $price = 25000.00;
    $image = "default-car.jpg";
    $mileage = 45000;
    $color = "Silver";
    $vehicleType = "sedan";

    $stmt->bind_param(
        "iissssidsiss", 
        $agent1Id, 
        $seller1Id, 
        $title,
        $description,
        $make,
        $model,
        $year,
        $price,
        $image,
        $mileage,
        $color,
        $vehicleType
    );

    if ($stmt->execute()) {
        $car1Id = $stmt->insert_id;
        echo "Car listing created successfully.\n";

        // Create a favorite car listing
        $stmt2 = $conn->prepare("INSERT INTO favoriteCarLists (buyerId, carListingId) VALUES (?, ?)");
        if ($stmt2) {
            $stmt2->bind_param("ii", $buyer1Id, $car1Id);
            if ($stmt2->execute()) {
                echo "Favorite listing created for buyer1.\n";
            }
            $stmt2->close();
        }
    } else {
        echo "Error creating car listing: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// Create a review
$stmt = $conn->prepare("INSERT INTO reviews (authorId, agentId, score, content) VALUES (?, ?, ?, ?)");

if ($stmt) {
    $score = 5;
    $content = "Excellent service and very professional!";

    $stmt->bind_param("iiis", $buyer1Id, $agent1Id, $score, $content);
    if ($stmt->execute()) {
        echo "Review created successfully.\n";
    } else {
        echo "Error creating review: " . $stmt->error . "\n";
    }
    $stmt->close();
}

// Create an array of roles to insert
$roles = ['admin', 'buyer', 'seller'];

// Prepare the SQL statement
$stmt = $conn->prepare("INSERT INTO roles (roleName) VALUES (?)");

if ($stmt === false) {
    die('Prepare failed: ' . $conn->error);
}

// Loop through each role and insert it into the table
foreach ($roles as $role) {
    // Bind the role name to the prepared statement
    $stmt->bind_param("s", $role);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Role '$role' inserted successfully.<br>";
    } else {
        echo "Error inserting role '$role': " . $stmt->error . "<br>";
    }
}

$conn->close();
echo "\nDatabase loaded successfully!\n";
?>