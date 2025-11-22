<?php
session_start();

if (!isset($_SESSION['logged']) || !in_array($_SESSION['role'], ['seller', 'buyer'])) {
    header("Location: login.php");
    exit();
}


require_once '../Controller/agentReviewController.php';
require_once '../Controller/agentRatingController.php';

class FeedbackPage {
    private $reviewController;
    private $ratingController;
    private $agents;
    private $previousReviews;
    private $message = [];

    public function __construct() {
        $this->reviewController = new AgentReviewController();
        $this->ratingController = new AgentRatingController();
        $this->agents = $this->reviewController->getAgentsForReview();
        $this->previousReviews = $this->reviewController->getUserReviews($_SESSION['id']);
    }

    private function handleFormSubmission() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $agentId = $_POST['agent_id'] ?? null;
            $rating = $_POST['rating'] ?? null;
            $feedback = $_POST['feedback'] ?? null;

            if (!$agentId || !$rating || !$feedback) {
                $this->message = ['type' => 'error', 'text' => "All fields are required"];
                return;
            }

            $reviewResult = $this->reviewController->submitReview(
                $_SESSION['id'],
                $agentId,
                $feedback
            );

            if ($reviewResult['success']) {
                $ratingResult = $this->ratingController->submitRating(
                    $reviewResult['reviewId'],
                    $rating
                );

                if ($ratingResult['success']) {
                    $this->message = ['type' => 'success', 'text' => "Review and rating submitted successfully"];
                } else {
                    $this->message = ['type' => 'error', 'text' => "Review submitted but rating failed"];
                }
            } else {
                $this->message = ['type' => 'error', 'text' => $reviewResult['message']];
            }
        }
    }

    private function getStyles() {
        return '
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
            .feedback-form {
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
            .form-group select,
            .form-group textarea {
                width: 100%;
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px;
            }
            .rating-container {
                display: flex;
                gap: 10px;
                margin-bottom: 15px;
            }
            .rating-btn {
                padding: 10px 15px;
                border: 1px solid #35424a;
                background: white;
                cursor: pointer;
                border-radius: 4px;
            }
            .rating-btn.selected {
                background: #35424a;
                color: white;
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
            .feedback-list {
                margin-top: 40px;
            }
            .feedback-item {
                background: #f8f9fa;
                padding: 15px;
                margin-bottom: 15px;
                border-radius: 4px;
                border-left: 4px solid #35424a;
            }
            .alert {
                padding: 10px;
                margin: 20px 0;
                border-radius: 4px;
            }
            .alert-success {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .alert-error {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
            footer {
                text-align: center;
                padding: 10px 0;
                background: #35424a;
                color: white;
                width: 100%;
                margin-top: auto;
            }
        </style>';
    }

    private function getScript() {
        return '
        <script>
            document.querySelectorAll(".rating-btn").forEach(button => {
                button.addEventListener("click", function() {
                    document.querySelectorAll(".rating-btn").forEach(btn => {
                        btn.classList.remove("selected");
                    });
                    this.classList.add("selected");
                    document.getElementById("selected-rating").value = this.dataset.rating;
                });
            });
        </script>';
    }

    private function renderNav() {
        if ($_SESSION['role'] === 'buyer') {
            return '
            <a href="buyerLanding.php">Home</a>
            <a href="searchCars.php">View & Search Car Listings</a>
            <a href="favoriteCars.php">Favorite Car Listings</a>
            <a href="calculateLoan.php">Loan Calculator</a>
            <a href="viewAgentFeedback.php">Agent Feedback</a>
            <a href="../logout.php">Logout</a>';
        } else {
            return '
            <a href="sellerLanding.php">Home</a>
            <a href="viewSellerListings.php">My Listings</a>
            <a href="viewAgentFeedback.php">Feedback</a>
            <a href="../logout.php">Logout</a>';
        }
    }

    private function renderFeedbackForm() {
        $html = '<div class="feedback-form">
            <form method="POST" action="viewAgentFeedback.php">
                <div class="form-group">
                    <label for="agent_id">Select Agent</label>
                    <select id="agent_id" name="agent_id" required>
                        <option value="">Select an agent</option>';
        
        while($agent = $this->agents->fetch_assoc()) {
            $html .= sprintf(
                '<option value="%s">%s</option>',
                $agent['id'],
                htmlspecialchars($agent['username'])
            );
        }

        $html .= '</select>
                </div>
                <div class="form-group">
                    <label>Rating</label>
                    <div class="rating-container">';
        
        for($i = 1; $i <= 5; $i++) {
            $html .= sprintf(
                '<button type="button" class="rating-btn" data-rating="%d">%d</button>',
                $i, $i
            );
        }

        $html .= '</div>
                    <input type="hidden" name="rating" id="selected-rating" required>
                </div>
                <div class="form-group">
                    <label for="feedback">Feedback</label>
                    <textarea id="feedback" name="feedback" rows="4" required></textarea>
                </div>
                <button type="submit" class="submit-btn">Submit Feedback</button>
            </form>
        </div>';

        return $html;
    }

    private function renderPreviousFeedback() {
        $html = '<div class="feedback-list">
            <h3>Your Previous Feedback</h3>';

        if ($this->previousReviews && $this->previousReviews->num_rows > 0) {
            while($review = $this->previousReviews->fetch_assoc()) {
                $html .= sprintf('
                    <div class="feedback-item">
                        <div class="rating">%s</div>
                        <div class="feedback-meta">
                            Agent: %s | 
                            Date: %s
                        </div>
                        <div class="feedback-content">%s</div>
                    </div>',
                    str_repeat('★', $review['score']) . str_repeat('☆', 5 - $review['score']),
                    htmlspecialchars($review['agentName']),
                    date('Y-m-d', strtotime($review['timestamp'])),
                    htmlspecialchars($review['content'])
                );
            }
        } else {
            $html .= '<p>No feedback submitted yet.</p>';
        }

        $html .= '</div>';
        return $html;
    }

    public function display() {
        $this->handleFormSubmission();

        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Agent Feedback</title>
            <link rel="stylesheet" href="styles.css">'
            . $this->getStyles() .
        '</head>
        <body>
            <header>
                <h1>Agent Feedback</h1>
            </header>

            <nav>' . $this->renderNav() . '</nav>

            <div class="container">';

        if (!empty($this->message)) {
            echo sprintf(
                '<div class="alert alert-%s">%s</div>',
                $this->message['type'],
                $this->message['text']
            );
        }

        echo '<h2>Submit Agent Feedback</h2>'
            . $this->renderFeedbackForm()
            . $this->renderPreviousFeedback() .
            '</div>

            <footer>
                <p>&copy; ' . date("Y") . ' Used Car Dealer. All rights reserved.</p>
            </footer>'
            . $this->getScript() .
        '</body>
        </html>';
    }
}

// Usage
$page = new FeedbackPage();
$page->display();