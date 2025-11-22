<?php
session_start();

// Check if the user is logged in and has an admin role
if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect to login page if not logged in as admin
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Landing Page</title>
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
            margin: 20px 0
            ;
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
    <h1>Welcome to the Admin Dashboard</h1>
</header>

<nav>
    <a href="adminLanding.php">Home</a>
    <a href="viewUsers.php">View Users</a>
    <a href="manageRoles.php">Manage Roles</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Admin Control Panel</h2>
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! You are logged in as an admin.</p>
    <p>Use the navigation links above to manage users and roles in the system.</p>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer Admin. All rights reserved.</p>
</footer>

</body>
</html>
