<?php
include 'dbConnect.php';

// Instantiate the database connection
$dbConnection = new DBconn();
$conn = $dbConnection->getConn();

// Fetch all cars from the database
$sql = "SELECT id, model, price, sold, year, color, mileage, created_at FROM cars";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Manage Cars</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Model</th>
                <th>Price</th>
                <th>Sold Status</th>
                <th>Year</th>
                <th>Color</th>
                <th>Mileage</th>
                <th>Date Added</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["model"]) . "</td>";
                    echo "<td>$" . htmlspecialchars(number_format($row["price"], 2)) . "</td>";
                    echo "<td>" . ($row["sold"] ? "Sold" : "Available") . "</td>";
                    echo "<td>" . htmlspecialchars($row["year"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["color"]) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($row["mileage"])) . " km</td>";
                    echo "<td>" . htmlspecialchars($row["created_at"]) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No cars found in the database.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php $conn->close(); // Close the database connection ?>
</body>
</html>
