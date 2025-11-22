<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'seller') {
    header("Location: login.php");
    exit();
}

require_once '../controller/ShortlistCountController.php';
require_once '../controller/ViewCountController.php';

$shortlistController = new ShortlistCountController();
$viewController = new ViewCountController();

// Get listings
$listings = $viewController->getCarsBySellerId($_SESSION['id']);

function displayShortlistCount($count) {
    echo '<div class="stat-item">';
    echo '<span class="stat-icon">⭐</span>';
    echo '<span>Shortlisted: ' . htmlspecialchars($count) . '</span>';
    echo '</div>';
}

function displayViewCount($count) {
    echo '<div class="stat-item">';
    echo '<span class="stat-icon">👁️</span>';
    echo '<span>Views: ' . htmlspecialchars($count) . '</span>';
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listings</title>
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
            margin-bottom: 60px; /* Added to prevent footer overlap */
        }

        .listings-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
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

        .stats-container {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .stat-icon {
            color: #666;
        }

        .empty-listings {
            text-align: center;
            grid-column: 1 / -1;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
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
        <h1>My Car Listings</h1>
    </header>

    <nav>
        <a href="sellerLanding.php">Home</a>
        <a href="viewSellerListings.php">My Listings</a>
        <a href="viewAgentFeedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>

    <div class="container">
        <?php if (isset($result['message'])): ?>
            <div class="message <?php echo $result['success'] ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($result['message']); ?>
            </div>
        <?php endif; ?>

        <h2>My Listed Cars</h2>
        
        <div class="listings-container">
            <?php if (!empty($listings)): ?>
                <?php foreach($listings as $listing): 
                    $shortlistCount = $shortlistController->getShortlistCount($listing['id']);
                    $viewCount = $viewController->getViewCount($listing['id']);
                ?>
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
                            <p><strong>Agent:</strong> <?php echo htmlspecialchars($listing['agentName']); ?></p>
                        </div>
                        
                        <div class="stats-container">
                            <?php 
                                displayViewCount($viewCount); 
                                displayShortlistCount($shortlistCount); 
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-listings">
                    <p>No listings found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Used Car Dealer Seller. All rights reserved.</p>
    </footer>
</body>
</html>