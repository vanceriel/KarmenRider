<?php
require_once '../entity/Review.php';
require_once '../dbConnect.php';


class AgentRatingController {
    private $review;

    public function __construct() {
        $db = new DBconn();
        $conn = $db->getConn();
        $this->review = new Review($conn);
    }

    public function submitRating($reviewId, $rating) {
        // Validate rating
        if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
            return [
                'success' => false,
                'message' => 'Invalid rating value'
            ];
        }

        // Update the review with the rating
        if ($this->review->updateReviewRating($reviewId, $rating)) {
            return [
                'success' => true,
                'message' => 'Rating submitted successfully'
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to submit rating'
        ];
    }
}
?>