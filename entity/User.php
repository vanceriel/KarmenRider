<?php
require_once __DIR__ . '/../dbConnect.php'; // Include the database connection class
//Use __DIR__ to Dynamically Set the Path

class User {
    private $conn; // Database connection property

    public function __construct() {
        // Initialize the connection from dbConnect
        $db = new DBconn(); // Create an instance of DBconn
        $this->conn = $db->getConn(); // Get the connection
    }

    // for login
    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); // Return the user data as an associative array
    }
    

    // method to search user by username
    public function getUsers($searchTerm = '') {
        $sql = "SELECT id, username, role, status FROM users";
        if ($searchTerm) {
            $sql .= " WHERE username LIKE ?";
        }
        
        $stmt = $this->conn->prepare($sql);
        
        if ($searchTerm) {
            $likeTerm = "%$searchTerm%";
            $stmt->bind_param("s", $likeTerm);
        }
        
        $stmt->execute();
        return $stmt->get_result();
    }

    // FOR CREATE USER
    // Method to create a new user
    public function createUser($username, $password, $role) {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT); // Hash the password
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $passwordHash, $role);
        return $stmt->execute(); // Return true on success or false on failure
    }

    // FOR SUSPENDING USER
    // Method to fetch user status
    public function getUserStatus($userId) {
        $stmt = $this->conn->prepare("SELECT status FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['status'];
    }

    // Method to suspend a user
    public function suspendUser($userId) {
        $stmt = $this->conn->prepare("UPDATE users SET status = 'suspended' WHERE id = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }

    // Method to unsuspend a user
    public function unsuspendUser($userId) {
        $stmt = $this->conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }

    // Optional: Method to get all users
    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC); // Return all users as an associative array
    }
    
    // FOR UPDATING USER
    // Method to get user details by ID
    public function getUserById($userId) {
        $stmt = $this->conn->prepare("SELECT id, username, role, status FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Method to update user details
    public function updateUser($userId, $username, $role) {
        $stmt = $this->conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
        $stmt->bind_param("ssi", $username, $role, $userId);
        return $stmt->execute();
    }

    // for fetching of user's role
    private function fetchUserRole() {
        $query = "SELECT role FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->username);
        $stmt->execute();
        $stmt->bind_result($this->role);
        $stmt->fetch();
        $stmt->close();
    }

    public function getRole() {
        return $this->role;
    }
    
    // Destructor to close the database connection
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close(); // Ensure the connection is closed
        }
    }
}
