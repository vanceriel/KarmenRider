<?php
class Car {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

     // Add car to favorites
     public function addToFavorites($buyerId, $carId) {
        // First check if already in favorites
        if ($this->isInFavorites($buyerId, $carId)) {
            return false;
        }

        $sql = "INSERT INTO favoriteCarLists (buyerId, carListingId) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        return $stmt->execute();
    }

    // Remove car from favorites
    public function removeFromFavorites($buyerId, $carId) {
        $sql = "DELETE FROM favoriteCarLists WHERE buyerId = ? AND carListingId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        return $stmt->execute();
    }

    // Check if car is in user's favorites
    public function isInFavorites($buyerId, $carId) {
        $sql = "SELECT COUNT(*) as count FROM favoriteCarLists 
                WHERE buyerId = ? AND carListingId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $buyerId, $carId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    // Get user's favorite cars
    public function getFavoriteCars($buyerId) {
        $sql = "SELECT c.*, u.username as agentName, f.addedAt as favoriteDate
                FROM favoriteCarLists f
                JOIN cars c ON f.carListingId = c.id
                LEFT JOIN users u ON c.agentId = u.id
                WHERE f.buyerId = ?
                ORDER BY f.addedAt DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $buyerId);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Search within user's favorite cars
    public function searchFavoriteCars($buyerId, $searchTerm) {
        $sql = "SELECT c.*, u.username as agentName, f.addedAt as favoriteDate
                FROM favoriteCarLists f
                JOIN cars c ON f.carListingId = c.id
                LEFT JOIN users u ON c.agentId = u.id
                WHERE f.buyerId = ? AND 
                      (c.title LIKE ? OR 
                       c.make LIKE ? OR 
                       c.model LIKE ? OR 
                       c.description LIKE ?)
                ORDER BY f.addedAt DESC";
        
        $stmt = $this->conn->prepare($sql);
        $searchTerm = "%$searchTerm%";
        $stmt->bind_param("issss", $buyerId, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        return $stmt->get_result();
    }

   
    // Get favorite cars by user ID, Method to retrieve all favorited cars for a user, old
    /*public function getFavoriteCars($userId) {
        $sql = "SELECT c.id, c.model, c.make, c.year, c.price 
                FROM cars c //favoriteCarLists fcl
                INNER JOIN favoriteCarLists fcl ON c.id = fcl.carListingId //INNER JOIN cars c ON fcl.carListingId = c.id
                WHERE fcl.userId = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }*/

    // Method to retrieve all favorited cars for a user, new
    /*public function getFavoriteCars($buyerId) {
        $sql = "SELECT c.id, c.model, c.make, c.year, c.price 
                FROM cars c
                INNER JOIN favoriteCarLists fcl ON c.id = fcl.carListingId
                WHERE fcl.buyerId = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $buyerId);
        $stmt->execute();
        return $stmt->get_result();
    }*/

    // Retrieve all cars
    public function getAllCars() {
        $sql = "SELECT id, model, make, year, price FROM cars";
        return $this->conn->query($sql);
    }
    
    // Search cars based on a search term
    public function searchCars($searchTerm) {
        $sql = "SELECT id, model, make, year, price FROM cars WHERE model LIKE ? OR make LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $search = "%" . $searchTerm . "%";
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        return $stmt->get_result();
    }
        // Add new method to get cars by seller ID
        public function getCarsBySellerId($sellerId) {
            $sql = "SELECT c.*, u.username as agentName 
                    FROM cars c 
                    LEFT JOIN users u ON c.agentId = u.id 
                    WHERE c.sellerId = ?
                    ORDER BY c.createdAt DESC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $sellerId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $cars = [];
            while ($row = $result->fetch_assoc()) {
                $cars[] = $row;
            }
            
            return $cars;
        }

        // New method to get shortlist count for a specific car
        public function getShortlistCount($carId) {
            $sql = "SELECT COUNT(*) as count 
                    FROM favoriteCarLists 
                    WHERE carListingId = ?";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $carId);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['count'];
        }
    
        // New method to get view count for a specific car
        public function getViewCount($carId) {
            $sql = "SELECT viewCount 
                    FROM cars 
                    WHERE id = ?";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $carId);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['viewCount'];
        }
        public function incrementViewCount($carId) {
            $sql = "UPDATE cars 
                    SET viewCount = viewCount + 1 
                    WHERE id = ?";
                    
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $carId);
            
            try {
                $stmt->execute();
                return true;
            } catch (Exception $e) {
                return false;
            }
        }

    // Add method to delete a car listing
    public function deleteCar($carId, $sellerId) {
        $sql = "DELETE FROM cars WHERE id = ? AND sellerId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $carId, $sellerId);
        return $stmt->execute();
    }

    // For ViewListingsController - Get listings by agent ID
    public function getListingsByAgentId($agentId) {
        $sql = "SELECT c.*, u.username as sellerName 
                FROM cars c 
                LEFT JOIN users u ON c.sellerId = u.id 
                WHERE c.agentId = ?
                ORDER BY c.createdAt DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $agentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $cars = [];
        while ($row = $result->fetch_assoc()) {
            $cars[] = $row;
        }
        
        $stmt->close();
        return $cars;
    }
    // For CreateListingController - Create new listing
    public function createListing($data) {
        $sql = "INSERT INTO cars (
                    agentId, 
                    sellerId, 
                    title, 
                    description, 
                    make, 
                    model, 
                    year, 
                    price, 
                    mileage, 
                    color, 
                    vehicleType,
                    image
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisssssidsss", 
            $data['agentId'],
            $data['sellerId'],
            $data['title'],
            $data['description'],
            $data['make'],
            $data['model'],
            $data['year'],
            $data['price'],
            $data['mileage'],
            $data['color'],
            $data['vehicleType'],
            $data['image']
        );
        
        return $stmt->execute();
    }

    // For UpdateListingController - Update existing listing
    public function updateListing($listingId, $agentId, $data) {
        $sql = "UPDATE cars 
                SET title = ?, 
                    description = ?, 
                    make = ?, 
                    model = ?, 
                    year = ?, 
                    price = ?, 
                    mileage = ?, 
                    color = ?, 
                    vehicleType = ?,
                    image = ?
                WHERE id = ? AND agentId = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssidssssii",
            $data['title'],
            $data['description'],
            $data['make'],
            $data['model'],
            $data['year'],
            $data['price'],
            $data['mileage'],
            $data['color'],
            $data['vehicleType'],
            $data['image'],
            $listingId,
            $agentId
        );
        
        return $stmt->execute();
    }

    // For SuspendListingController - Suspend listing
    public function suspendListing($listingId, $agentId) {
        $sql = "UPDATE cars SET sold = 1 WHERE id = ? AND agentId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $listingId, $agentId);
        return $stmt->execute();
    }

    // For SuspendListingController - Reactivate listing
    public function reactivateListing($listingId, $agentId) {
        $sql = "UPDATE cars SET sold = 0 WHERE id = ? AND agentId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $listingId, $agentId);
        return $stmt->execute();
    }
    // For SearchListingsController - Search listings
    public function searchListings($agentId, $searchTerm) {
        $sql = "SELECT c.*, u.username as sellerName 
                FROM cars c 
                LEFT JOIN users u ON c.sellerId = u.id 
                WHERE c.agentId = ? AND 
                    (c.title LIKE ? OR c.make LIKE ? OR c.model LIKE ?)
                ORDER BY c.createdAt DESC";
        
        $stmt = $this->conn->prepare($sql);
        $searchTerm = "%$searchTerm%";
        $stmt->bind_param("isss", $agentId, $searchTerm, $searchTerm, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $listings = [];
        while ($row = $result->fetch_assoc()) {
            $listings[] = $row;
        }
        
        $stmt->close();
        return $listings;
    }
    // Utility method to get single listing
    public function getListingById($listingId, $agentId) {
        $sql = "SELECT c.*, u.username as sellerName 
                FROM cars c 
                LEFT JOIN users u ON c.sellerId = u.id 
                WHERE c.id = ? AND c.agentId = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $listingId, $agentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


}
?>
