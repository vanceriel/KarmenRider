<?php
session_start();

if (!isset($_SESSION['logged']) || !in_array($_SESSION['role'], ['seller', 'buyer'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculator</title>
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
            margin: auto;
            overflow: hidden;
            padding: 20px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            flex: 1;
            margin-bottom: 20px;
        }
        .loan-form {
            max-width: 600px;
            margin: 20px auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group label[title] {
            cursor: pointer;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .submit-btn {
            background: #35424a;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background: #2a3740;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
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
    <h1>Loan Calculator</h1>
</header>

<nav>
    <?php if ($_SESSION['role'] === 'buyer'): ?>
        <a href="buyerLanding.php">Home</a>
        <a href="searchCars.php">View & Search Car Listings</a>
        <a href="favoriteCars.php">Favorite Car Listings</a>
        <a href="calculateLoan.php">Loan Calculator</a>
        <a href="viewAgentFeedback.php">Agent Feedback</a>
        <a href="../logout.php">Logout</a>
    <?php else: ?>
        <a href="sellerLanding.php">Home</a>
        <a href="viewSellerListings.php">My Listings</a>
        <a href="viewAgentFeedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    <?php endif; ?>
</nav>

<div class="container">
    <h2>Car Loan Calculator</h2>
    
    <div class="loan-form">
        <form method="POST" action="../controller/calculateLoanController.php">
            <div class="form-group">
                <label for="car_price">Car Price ($)</label>
                <input type="number" id="car_price" name="car_price" required>
            </div>
            <div class="form-group">
                <label for="down_payment">Down Payment ($)</label>
                <input type="number" id="down_payment" name="down_payment" required>
            </div>
            <div class="form-group">
                <label for="interest_rate" title="1% = 0.01 (arrow keys increment by 0.01)">Interest Rate (%)</label>
                <input type="number" id="interest_rate" name="interest_rate" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="loan_term">Loan Term (Years)</label>
                <input type="number" id="loan_term" name="loan_term" required>
            </div>

            <button type="submit" class="submit-btn">Calculate Monthly Payment</button>
        </form>
    </div>

    <?php if (isset($monthly_payment)): ?>
        <div class="result">
            <p>Your estimated monthly payment is: $<?php echo number_format($monthly_payment, 2); ?></p>
        </div>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

</body>
</html>
