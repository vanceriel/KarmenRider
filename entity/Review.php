<?php
class Review {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Get all active agents
    public function getAllAgents() {
        $sql = "SELECT id, username FROM users WHERE role = 'agent' AND status = 'active'";
        return $this->conn->query($sql);
    }

    // Submit a review with initial minimum score of 1
    public function submitReview($authorId, $agentId, $content) {
        $initialScore = 3; // Set initial score to 3 to satisfy the constraint
        $sql = "INSERT INTO reviews (authorId, agentId, content, score) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisi", $authorId, $agentId, $content, $initialScore);
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        return false;
    }

    // Update review rating
    public function updateReviewRating($reviewId, $score) {
        if ($score < 1 || $score > 5) {
            return false;
        }
        
        $sql = "UPDATE reviews SET score = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $score, $reviewId);
        return $stmt->execute();
    }

    // Check if user has already reviewed an agent
    public function hasReviewedAgent($authorId, $agentId) {
        $sql = "SELECT COUNT(*) as count FROM reviews WHERE authorId = ? AND agentId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $authorId, $agentId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    // Get reviews by user ID (can be buyer or seller)
    public function getReviewsByUserId($userId) {
        $sql = "SELECT r.*, u.username as agentName 
                FROM reviews r
                LEFT JOIN users u ON r.agentId = u.id
                WHERE r.authorId = ?
                ORDER BY r.timestamp DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Get reviews by agent ID
    public function getReviewsByAgentId($agentId) {
        $sql = "SELECT r.*, u.username as authorName 
                FROM reviews r
                LEFT JOIN users u ON r.authorId = u.id
                WHERE r.agentId = ?
                ORDER BY r.timestamp DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $agentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
        
        return $reviews;
    }

    // Get agent statistics
    public function getAgentStats($agentId) {
        $sql = "SELECT 
                    AVG(score) as averageRating,
                    COUNT(*) as totalReviews
                FROM reviews 
                WHERE agentId = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $agentId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        return [
            'averageRating' => $result['averageRating'] ? round($result['averageRating'], 2) : 0,
            'totalReviews' => (int)$result['totalReviews']
        ];
    }
}
?>
