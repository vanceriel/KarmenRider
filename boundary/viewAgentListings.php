<?php
session_start();

// Check if user is logged in and is an agent
if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
    header("Location: login.php");
    exit();
}

require_once '../Controller/ViewListingsController.php';
require_once '../Controller/SearchListingsController.php';

// Initialize controllers
$viewController = new ViewListingsController();
$searchController = new SearchListingsController();

// Retrieve message from GET parameters
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}

// Handle search or get all listings
$searchTerm = $_GET['search'] ?? '';
if (!empty($searchTerm)) {
    $result = $searchController->handleSearch($searchTerm);
    $listings = $result['listings'];
} else {
    $result = $viewController->handleViewListings();
    $listings = $result['listings'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Car Listings</title>
    <link rel="stylesheet" href="styles.css">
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

        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .search-form {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
        }

        .search-input {
            flex-grow: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .listings-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .car-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .car-card:hover {
            transform: translateY(-5px);
        }

        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .car-info {
            margin-bottom: 15px;
        }

        .car-info h3 {
            margin: 0 0 10px 0;
            color: #35424a;
        }

        .car-info p {
            margin: 5px 0;
            color: #666;
        }

        .action-buttons {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 15px;
        }

        .button {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            transition: background-color 0.2s;
        }

        .create-button {
            background: #28a745;
            color: white;
        }

        .edit-button {
            background: #007bff;
            color: white;
        }

        .suspend-button {
            background: #dc3545;
            color: white;
        }

        .reactivate-button {
            background: #17a2b8;
            color: white;
        }

        .button:hover {
            opacity: 0.9;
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
        <h1>Manage Car Listings</h1>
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

        <div class="search-form">
            <form method="GET" style="flex-grow: 1; display: flex; gap: 10px;">
                <input type="text" name="search" 
                       class="search-input"
                       placeholder="Search listings..." 
                       value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="button">Search</button>
            </form>
            <a href="createListing.php" class="button create-button">Create New Listing</a>
        </div>

        <div class="listings-container">
            <?php if (!empty($listings)): ?>
                <?php foreach($listings as $listing): ?>
                    <div class="car-card">
                        <?php if($listing['image']): ?>
                            <img src="<?php echo htmlspecialchars($listing['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model']); ?>" 
                                 class="car-image">
                        <?php endif; ?>
                        
                        <div class="car-info">
                            <h3><?php echo htmlspecialchars($listing['title']); ?></h3>
                            <p><strong>Make:</strong> <?php echo htmlspecialchars($listing['make']); ?></p>
                            <p><strong>Model:</strong> <?php echo htmlspecialchars($listing['model']); ?></p>
                            <p><strong>Year:</strong> <?php echo htmlspecialchars($listing['year']); ?></p>
                            <p><strong>Price:</strong> $<?php echo number_format($listing['price'], 2); ?></p>
                            <p><strong>Seller:</strong> <?php echo htmlspecialchars($listing['sellerName']); ?></p>
                            <p><strong>Status:</strong> <?php echo $listing['sold'] ? 'Suspended' : 'Active'; ?></p>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="editListing.php?id=<?php echo $listing['id']; ?>" 
                               class="button edit-button">Edit</a>
                            
                            <form method="POST" action="suspendListing.php" style="display: inline;">
                                <input type="hidden" name="listingId" 
                                       value="<?php echo $listing['id']; ?>">
                                <input type="hidden" name="action" 
                                       value="<?php echo $listing['sold'] ? 'reactivate' : 'suspend'; ?>">
                                <button type="submit" 
                                        class="button <?php echo $listing['sold'] ? 'reactivate-button' : 'suspend-button'; ?>">
                                    <?php echo $listing['sold'] ? 'Reactivate' : 'Suspend'; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center;">No listings found.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Used Car Dealer Agent. All rights reserved.</p>
    </footer>
</body>
</html>