<?php
session_start();

// Check if the user is logged in and has a buyer role
if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php"); // Redirect to login page if not logged in as buyer
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Landing Page</title>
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
            text-align: center;
            padding: 10px 0;
            background: #35424a;
            color: white;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to the Buyer Dashboard</h1>
</header>

<nav>
    <a href="buyerLanding.php">Home</a>
    <!--<a href="viewCars.php">All Car Listings</a>-->
    <a href="searchCars.php">View & Search Car Listings</a>
    <a href="favoriteCars.php">Favorite Car Listings</a>
    <a href="calculateLoan.php">Loan Calculator</a>
    <a href="viewAgentFeedback.php">Agent Feedback</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Buyer Control Panel</h2>
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! You are logged in as a buyer.</p>
    <p>Use the navigation links above to browse cars, manage your favorites, and calculate loan payments.</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

</body>
</html>
