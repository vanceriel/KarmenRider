<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
    header("Location: login.php");
    exit();
}

require_once '../controller/viewAgentFeedbackController.php';

// Initialize controller and get data
$feedbackController = new ViewAgentFeedbackController();
$viewData = $feedbackController->initialize();

// Extract data for the view
$reviews = $viewData['reviews'];
$stats = $viewData['stats'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews</title>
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

        .reviews-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .review-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .stats-summary {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            justify-content: space-around;
        }

        .stat-box {
            text-align: center;
            padding: 10px;
        }

        .rating {
            color: #ffd700;
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .review-meta {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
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

        .empty-reviews {
            text-align: center;
            grid-column: 1 / -1;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <header>
        <h1>My Reviews</h1>
    </header>

    <nav>
        <a href="agentLanding.php">Home</a>
        <a href="viewAgentListings.php">Manage Listings</a>
        <a href="viewFeedback.php">Feedback</a>
        <a href="../logout.php">Logout</a>
    </nav>

    <div class="container">
        <?php if (isset($result['message'])): ?>
            <div class="message <?php echo $result['success'] ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($result['message']); ?>
            </div>
        <?php endif; ?>

        <div class="stats-summary">
            <div class="stat-box">
                <h3>Average Rating</h3>
                <p><?php echo number_format($stats['averageRating'], 1); ?> / 5.0</p>
            </div>
            <div class="stat-box">
                <h3>Total Reviews</h3>
                <p><?php echo $stats['totalReviews']; ?></p>
            </div>
        </div>

        <div class="reviews-container">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="rating">
                            <?php echo str_repeat('★', $review['score']) . str_repeat('☆', 5 - $review['score']); ?>
                        </div>
                        <div class="review-meta">
                            <span>By: <?php echo htmlspecialchars($review['authorName']); ?></span>
                            <span><?php echo date('M d, Y', strtotime($review['timestamp'])); ?></span>
                        </div>
                        <div class="review-content">
                            <p><?php echo htmlspecialchars($review['content']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-reviews">
                    <p>No reviews found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Used Car Dealer Agent. All rights reserved.</p>
    </footer>
</body>
</html>