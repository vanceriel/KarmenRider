<?php
// Include the database connection
require_once 'dbConnect.php';
$dbConnection = new DBconn();
$conn = $dbConnection->getConn();

if ($conn === null) {
    die("Connection failed: " . mysqli_connect_error());
}

// Helper function to generate random strings
function randomString($length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

// Helper function to generate random numbers
function randomNumber($min, $max) {
    return rand($min, $max);
}

// Generate 100 user records
for ($i = 0; $i < 100; $i++) {
    $username = 'user' . $i;
    $password = 'password' . $i;
    $role = ['admin', 'buyer', 'seller', 'agent'][rand(0, 3)];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, role, status) VALUES (?, ?, ?, 'active')");
    if ($stmt) {
        $stmt->bind_param("sss", $username, $hashedPassword, $role);
        $stmt->execute();
        $userId = $stmt->insert_id;
        $stmt->close();
        
        // Generate profile data
        $firstName = 'First' . $i;
        $lastName = 'Last' . $i;
        $email = 'user' . $i . '@example.com';
        $phone = randomNumber(1000000000, 9999999999);
        $address = randomString(10) . ' St';
        
        $stmt2 = $conn->prepare("INSERT INTO userProfiles (userId, firstName, lastName, email, phoneNumber, address) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt2) {
            $stmt2->bind_param("isssss", $userId, $firstName, $lastName, $email, $phone, $address);
            $stmt2->execute();
            $stmt2->close();
        }
    }
}

// Generate 100 car records
for ($i = 0; $i < 100; $i++) {
    $agentId = randomNumber(1, 20); // Assuming agents exist with IDs between 1 and 20
    $sellerId = randomNumber(1, 20); // Assuming sellers exist with IDs between 1 and 20
    $title = 'Car ' . $i;
    $description = 'Description for Car ' . $i;
    $make = ['Toyota', 'Honda', 'Ford'][rand(0, 2)];
    $model = 'Model' . randomString(3);
    $year = randomNumber(2000, 2023);
    $price = randomNumber(5000, 50000);
    $image = 'default-car.jpg';
    $mileage = randomNumber(10000, 200000);
    $color = ['Red', 'Blue', 'Green'][rand(0, 2)];
    $vehicleType = ['sedan', 'SUV', 'truck'][rand(0, 2)];

    $stmt = $conn->prepare("
        INSERT INTO cars (agentId, sellerId, title, description, make, model, year, price, image, mileage, color, vehicleType)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    if ($stmt) {
        $stmt->bind_param("iissssidsiss", $agentId, $sellerId, $title, $description, $make, $model, $year, $price, $image, $mileage, $color, $vehicleType);
        $stmt->execute();
        $stmt->close();
    }
}

// Generate 100 reviews
for ($i = 0; $i < 100; $i++) {
    $authorId = randomNumber(1, 20); // Assuming authors exist with IDs between 1 and 20
    $agentId = randomNumber(1, 20); // Assuming agents exist with IDs between 1 and 20
    $score = randomNumber(1, 5);
    $content = 'Review content ' . $i;

    $stmt = $conn->prepare("INSERT INTO reviews (authorId, agentId, score, content) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("iiis", $authorId, $agentId, $score, $content);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
echo "\nDatabase loaded successfully with 100 records per table!\n";
?>