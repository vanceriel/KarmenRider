<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
    header("Location: login.php");
    exit();
}

require_once '../Controller/ViewListingsController.php';

// Initialize controller
$viewController = new ViewListingsController();

// Retrieve message from GET parameters
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}

// Get listing ID from URL
$listingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($listingId === 0) {
    header("Location: viewAgentListings.php");
    exit();
}

// Get current listing data
$result = $viewController->handleViewSingleListing($listingId);
if (!$result['success']) {
    header("Location: viewAgentListings.php?message=" . urlencode("Listing not found"));
    exit();
}
$listing = $result['listing'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- (Your existing head content) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car Listing</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* (Your existing styles) */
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

        /*nav bar alignment default is left align*/
        nav {
            margin: 20px 0;
            /*text-align: center*/;
        }
        
        nav a {
            margin: 0 15px;
            color: #35424a;
            text-decoration: none;
            padding: 5px 10px;
        }

        /*hover over color change, commented out for consistency*/
        /*nav a:hover {
            background: #35424a;
            color: white;
            border-radius: 3px;
        }*/
        
        .container {
            width: 80%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 60px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76,175,80,0.2);
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .button {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.1s;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .save-button {
            background: #28a745;
            color: white;
        }

        .save-button:hover {
            background: #218838;
        }

        .cancel-button {
            background: #dc3545;
            color: white;
        }

        .cancel-button:hover {
            background: #c82333;
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .image-preview {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
        }

        .image-preview img {
            display: block;
            max-width: 200px;
            height: auto;
            margin: 10px 0;
            border-radius: 4px;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .price-input {
            position: relative;
        }

        .price-input::before {
            content: "$";
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .price-input input {
            padding-left: 25px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Edit Car Listing</h1>
    </header>

    <nav>
        <a href="agentLanding.php">Home</a>
        <a href="viewAgentListings.php">Manage Listings</a>
        <a href="viewFeedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../Controller/UpdateListingController.php">
            <!-- Include the listing ID as a hidden field -->
            <input type="hidden" name="listingId" value="<?php echo htmlspecialchars($listingId); ?>">

            <div class="form-group">
                <label for="sellerId" class="required-field">Seller ID</label>
                <input type="number" 
                       id="sellerId" 
                       name="sellerId" 
                       value="<?php echo htmlspecialchars($listing['sellerId']); ?>" 
                       required 
                       readonly>
            </div>

            <div class="form-group">
                <label for="title" class="required-field">Title</label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="<?php echo htmlspecialchars($listing['title']); ?>" 
                       required 
                       maxlength="255">
            </div>

            <div class="form-group">
                <label for="make" class="required-field">Make</label>
                <input type="text" 
                       id="make" 
                       name="make" 
                       value="<?php echo htmlspecialchars($listing['make']); ?>" 
                       required 
                       maxlength="100">
            </div>

            <div class="form-group">
                <label for="model" class="required-field">Model</label>
                <input type="text" 
                       id="model" 
                       name="model" 
                       value="<?php echo htmlspecialchars($listing['model']); ?>" 
                       required 
                       maxlength="100">
            </div>

            <div class="form-group">
                <label for="year" class="required-field">Year</label>
                <input type="number" 
                       id="year" 
                       name="year" 
                       value="<?php echo htmlspecialchars($listing['year']); ?>" 
                       required 
                       min="1900" 
                       max="<?php echo date('Y') + 1; ?>">
            </div>

            <div class="form-group">
                <label for="price" class="required-field">Price</label>
                <div class="price-input">
                    <input type="number" 
                           id="price" 
                           name="price" 
                           value="<?php echo htmlspecialchars($listing['price']); ?>" 
                           required 
                           min="0" 
                           step="0.01">
                </div>
            </div>

            <div class="form-group">
                <label for="mileage" class="required-field">Mileage</label>
                <input type="number" 
                       id="mileage" 
                       name="mileage" 
                       value="<?php echo htmlspecialchars($listing['mileage']); ?>" 
                       required 
                       min="0">
            </div>

            <div class="form-group">
                <label for="color" class="required-field">Color</label>
                <input type="text" 
                       id="color" 
                       name="color" 
                       value="<?php echo htmlspecialchars($listing['color']); ?>" 
                       required 
                       maxlength="50">
            </div>

            <div class="form-group">
                <label for="vehicleType" class="required-field">Vehicle Type</label>
                <select id="vehicleType" name="vehicleType" required>
                    <?php
                    $types = ['sedan', 'suv', 'truck', 'van', 'coupe', 'wagon', 'other'];
                    foreach ($types as $type):
                        $selected = ($listing['vehicleType'] === $type) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $type; ?>" <?php echo $selected; ?>>
                            <?php echo ucfirst($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Image URL</label>
                <input type="text" 
                       id="image" 
                       name="image" 
                       value="<?php echo htmlspecialchars($listing['image']); ?>"
                       placeholder="Enter image URL">
            </div>

            <div class="form-group">
                <label for="description" class="required-field">Description</label>
                <textarea id="description" 
                          name="description" 
                          required 
                          maxlength="2000"><?php echo htmlspecialchars($listing['description']); ?></textarea>
            </div>

            <div class="button-group">
                <a href="viewAgentListings.php" class="button cancel-button">Cancel</a>
                <button type="submit" class="button save-button">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>
