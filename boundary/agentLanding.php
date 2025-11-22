<?php
session_start();

// Check if the user is logged in and has an agent role
if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
    header("Location: login.php"); // Redirect to login page if not logged in as agent
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Landing Page</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background: #35424a;
            color: #ffffff;
            padding: 10px 0;
            text-align: center;
        }
        nav {
            margin: 20px 0;
        }
        nav a {
            margin: 0 15px;
            color: #35424a;
            text-decoration: none;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
            padding: 20px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background: #35424a;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to the Agent Dashboard</h1>
</header>

<nav>
    <a href="agentLanding.php">Home</a>
    <a href="viewAgentListings.php">Manage Listings</a>
    <a href="viewFeedback.php">Feedback</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Agent Control Panel</h2>
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! You are logged in as an agent.</p>
    <p>Use the navigation links above to create and manage car listings, view reviews.</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

</body>
</html>
