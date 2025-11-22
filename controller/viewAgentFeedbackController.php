<?php
require_once '../entity/Review.php';
require_once '../dbConnect.php';

class ViewAgentFeedbackController {
    private $review;
    private $data;

    public function __construct() {
        $db = new DBconn();
        $this->review = new Review($db->getConn());
    }

    public function initialize() {
        // Check for login and role
        if (!isset($_SESSION['logged']) || $_SESSION['role'] !== 'agent') {
            header("Location: login.php");
            exit();
        }

        // Get feedback using the agent's ID from session
        $result = $this->handleGetFeedback($_SESSION['id']);
        
        // Prepare the view data
        $this->data = [
            'reviews' => $result['success'] ? $result['reviews'] : [],
            'stats' => $result['stats'],
            'message' => $result['message'] ?? null,
            'success' => $result['success']
        ];

        return $this->data;
    }

    public function handleGetFeedback($agentId) {
        // Get reviews
        $reviews = $this->review->getReviewsByAgentId($agentId);
        // Get basic stats
        $stats = $this->review->getAgentStats($agentId);

        if (!$reviews) {
            return [
                'success' => false,
                'message' => 'Unable to fetch reviews',
                'reviews' => [],
                'stats' => [
                    'averageRating' => 0,
                    'totalReviews' => 0
                ]
            ];
        }

        return [
            'success' => true,
            'reviews' => $reviews,
            'stats' => $stats
        ];
    }

    public function getData() {
        return $this->data;
    }
}
?>