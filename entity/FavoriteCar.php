<?php
require_once '../dbConnect.php';

class FavoriteCar {

    private $conn;

    public function __construct() {
        $db = new DBconn();
        $this->conn = $db->getConn();
    }

    public function addToFavorites($buyerId, $carId) {
        if ($this->isInFavorites($buyerId, $carId)) {
            return false;
        }

        $sql = "INSERT INTO favoriteCarLists (buyerId, carListingId) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        return $stmt->execute();
    }

    public function removeFromFavorites($buyerId, $carId) {
        $sql = "DELETE FROM favoriteCarLists WHERE buyerId = ? AND carListingId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        return $stmt->execute();
    }

    public function isInFavorites($buyerId, $carId) {
        $sql = "SELECT COUNT(*) AS count FROM favoriteCarLists WHERE buyerId = ? AND carListingId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function getFavoriteCars($buyerId, $searchTerm = '') {
        $sql = "SELECT c.*, u.username AS agentName, f.addedAt AS favoriteDate
                FROM favoriteCarLists f
                JOIN cars c ON f.carListingId = c.id
                LEFT JOIN users u ON c.agentId = u.id
                WHERE f.buyerId = ?";

        if ($searchTerm) {
            $sql .= " AND (c.make LIKE ? OR c.model LIKE ? OR c.title LIKE ?)";
        }

        $sql .= " ORDER BY f.addedAt DESC";
        $stmt = $this->conn->prepare($sql);

        if ($searchTerm) {
            $searchTerm = '%' . $searchTerm . '%';
            $stmt->bind_param("isss", $buyerId, $searchTerm, $searchTerm, $searchTerm);
        } else {
            $stmt->bind_param("i", $buyerId);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
