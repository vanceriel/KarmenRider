<?php 
require_once '../controller/searchCarsController.php'; 
?>



<!-- This is view & search Cars -->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- (Your existing head content) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Cars</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* (Your existing CSS styles) */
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
            /*text-align: center;*/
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
            color: #ffffff;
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
    <h1>View & Search Car Listings</h1>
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
    <h2>Car Inventory</h2>

    <!-- Search Form -->
    <form method="post" action="searchCars.php">
        <input type="text" name="searchTerm" placeholder="Search cars..." value="<?php echo htmlspecialchars($searchTerm); ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Car Table -->
    <?php if (!empty($cars)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Model</th>
                    <th>Make</th>
                    <!--<th>Image</th>-->
                    <!--<th>Title</th>-->
                    <!--<th>Make & Model</th>-->
                    <th>Year</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cars as $car): ?>
                    <tr>
                        <!-- ID Column -->
                        <td><?php echo htmlspecialchars($car["id"]); ?></td>

                        <!-- Model Column -->
                        <td><?php echo htmlspecialchars($car["model"]); ?></td>

                        <!-- Make Column -->
                        <td><?php echo htmlspecialchars($car["make"]); ?></td>

                        <!-- Image Column -->
                        <!--<td>
                            <img src="</*?php echo isset($car["image"]) ? htmlspecialchars($car["image"]) : 'default_image_path.jpg'; ?>" 
                                alt="<*/?php echo htmlspecialchars($car["make"] . ' ' . $car["model"]); ?>" 
                                width="100" />
                        </td>-->
                        
                        <!-- Title Column -->
                        <!--<td></*?php echo isset($car["title"]) ? htmlspecialchars($car["title"]) : 'No Title Available'; ?*/></td>-->
                        
                        <!-- Make & Model Column -->
                        <!--<td></*?php echo htmlspecialchars($car["make"] . ' ' . $car["model"]); ?*/></td>-->
                        
                        <!-- Year Column -->
                        <td><?php echo htmlspecialchars($car["year"]); ?></td>
                        
                        <!-- Price Column -->
                        <td><?php echo "$" . number_format($car["price"], 2); ?></td>
                        
                        <!-- Action Column -->
                        <td>
                            <form method="post" action="searchCars.php">
                                <input type="hidden" name="carId" value="<?php echo htmlspecialchars($car["id"]); ?>">
                                <button type="submit" name="addToFavorites">Add to Favorites</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No cars found.</p>
    <?php endif; ?>


</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

</body>
</html>
