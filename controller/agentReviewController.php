<?php
require_once '../entity/Review.php';
require_once '../dbConnect.php';


class AgentReviewController {
    private $review;

    public function __construct() {
        $db = new DBconn();
        $conn = $db->getConn();
        $this->review = new Review($conn);
    }

    public function getAgentsForReview() {
        return $this->review->getAllAgents();
    }

    public function submitReview($authorId, $agentId, $content) {
        // Check if already reviewed
        if ($this->review->hasReviewedAgent($authorId, $agentId)) {
            return [
                'success' => false,
                'message' => 'You have already reviewed this agent'
            ];
        }

        // Submit the review
        $reviewId = $this->review->submitReview($authorId, $agentId, $content);
        
        if ($reviewId) {
            return [
                'success' => true,
                'message' => 'Review submitted successfully',
                'reviewId' => $reviewId
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to submit review'
        ];
    }

    public function getUserReviews($userId) {
        return $this->review->getReviewsByUserId($userId);
    }
}
?>
