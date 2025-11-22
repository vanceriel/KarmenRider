<?php
ini_set('display_errors', 0);       // Prevents errors from displaying in the response
ini_set('log_errors', 1);           // Enables error logging
ini_set('error_log', 'error_log.txt'); // Logs errors to error_log.txt in the same directory

session_start(); // Start the session

// Clear all session variables
session_unset(); 

// Include the database connection and the LoginController
require_once 'dbConnect.php';
require_once 'controller/loginController.php';

$dbConnection = new DBconn();
$conn = $dbConnection->getConn();

// Instantiate the LoginController
$controller = new LoginController();

// Check if user is already logged in
if (isset($_SESSION['logged']) && $_SESSION['logged'] == true) {
    switch ($_SESSION['role']) {
        case "Buyer":
            header("Location: boundary/buyerLanding.php");
            exit();
        case "Seller":
            header("Location: boundary/sellerLanding.php");
            exit();
        case "Agent":
            header("Location: boundary/agentLanding.php");
            exit();
        case "Admin":
            header("Location: boundary/AdminLanding.php");
            exit();
        default:
            exit();
    }
}

// Handle POST request for login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'login') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['username'], $input['password'], $input['role'])) {
        $username = $input['username'];
        $password = $input['password'];
        $selectedRole = $input['role'];

        $authResult = $controller->auth($username, $password, $selectedRole);

        header('Content-Type: application/json');

        if ($authResult['success']) {
            $redirectUrl = '';
            switch ($_SESSION['role']) {
                case "buyer":
                    $redirectUrl = "boundary/buyerLanding.php";
                    break;
                case "seller":
                    $redirectUrl = "boundary/sellerLanding.php";
                    break;
                case "agent":
                    $redirectUrl = "boundary/agentLanding.php";
                    break;
                case "admin":
                    $redirectUrl = "boundary/AdminLanding.php";
                    break;
            }
            echo json_encode(['success' => true, 'redirect' => $redirectUrl]);
        } else {
            echo json_encode(['success' => false, 'error' => $authResult['error']]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing input fields.']);
    }
    exit();
}

// Log the input for verification (temporary)
$input = json_decode(file_get_contents('php://input'), true);
error_log(print_r($input, true)); // Logs input to error_log.txt for verification
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Used Car Dealer System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            background-image: url('background.jpg'); /* Path to your background image */
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-right: 50px;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
        }
        .login-title {
            font-size: 28px;
            font-weight: bold;
            color: #c0392b; /* Matching red color */
            margin-bottom: 10px;
        }
        #loginForm {
            display: flex;
            flex-direction: column;
        }
        #loginForm select,
        #loginForm input[type="text"],
        #loginForm input[type="password"],
        #loginForm button {
            margin-bottom: 15px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        #loginForm button {
            background-color: #c0392b; /* Matching red color for button */
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        #loginForm button:hover {
            background-color: #e74c3c; /* Slightly lighter red for hover effect */
        }
    </style>
</head>
<body>

<div class="login-container">
        <div class="login-title">KARMEN RIDER</div>
        <h2>Log In</h2>
        <form id="loginForm" method="POST" action="index.php?action=login">
            <select id="profile" name="profile" required>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
                <option value="agent">Agent</option>
                <option value="admin">Admin</option>
            </select>
            <input type="text" name="username" id="username" placeholder="Username" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p id="loginMessage"></p>
    </div>
    <script src="../loginManager.js"></script>
</body>
</html>
