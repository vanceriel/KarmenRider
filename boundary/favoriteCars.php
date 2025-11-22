<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit();
}

require_once '../controller/favoriteCarsController.php';
$controller = new FavoriteCarsController();

$searchTerm = isset($_POST['searchTerm']) ? $_POST['searchTerm'] : '';
$favoriteCars = $controller->getFavoriteCars($_SESSION['id'], $searchTerm);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorite Cars</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            max-width: 1000px;
            margin: auto;
            overflow: hidden;
            padding: 20px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            flex: 1;
        }
        h1 {
            color: #ffffff/*#35424a*/;
            text-align: center;
        }
        form {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        input[type="text"] {
            padding: 8px;
            font-size: 16px;
            width: 60%;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        button {
            padding: 10px 15px;
            font-size: 16px;
            background-color: #35424a;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2a3740;
        }
        footer {
            text-align: center;
            padding: 10px 0;
            background: #35424a;
            color: white;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>
<body>

<header>
    <h1>Favorite Car Listings</h1>
</header>

<nav>
    <a href="buyerLanding.php">Home</a>
    <a href="searchCars.php">View & Search Car Listings</a>
    <a href="favoriteCars.php">Favorite Car Listings</a>
    <a href="calculateLoan.php">Loan Calculator</a>
    <a href="viewAgentFeedback.php">Agent Feedback</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Your Favorite Cars</h2>

    <!-- Search Form -->
    <form method="post" action="favoriteCars.php">
        <input type="text" name="searchTerm" placeholder="Search favorite cars..." value="<?php echo htmlspecialchars($searchTerm); ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Favorite Car Table -->
    <?php if ($favoriteCars && count($favoriteCars) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Make & Model</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($favoriteCars as $car): ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>" width="100" /></td>
                        <td><?php echo htmlspecialchars($car['title']); ?></td>
                        <td><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></td>
                        <td><?php echo htmlspecialchars($car['year']); ?></td>
                        <td><?php echo "$" . number_format($car['price'], 2); ?></td>
                        <td><button onclick="removeFromFavorites(<?php echo $car['id']; ?>)">Remove</button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No favorite cars found.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

<script>
    function removeFromFavorites(carId) {
        fetch('../controller/favoriteCarsController.php?action=remove&carId=' + carId, {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Car removed from favorites.');
                window.location.reload();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
</script>

</body>
</html>
