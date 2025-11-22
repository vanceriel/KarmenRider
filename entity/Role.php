<?php
// Ensure your DB connection class is included
require_once __DIR__ . '/../dbConnect.php';
//Use __DIR__ to Dynamically Set the Path

class Role {
    private $conn; // Database connection property
    private $id; // Role ID property
    private $roleName; // Role Name property
    private $roleStatus;

    // Constructor that initializes the database connection and sets the role properties
    public function __construct($id = null, $roleName = null,$roleStatus = null) {
        // Initialize the connection
        $db = new DBconn(); 
        $this->conn = $db->getConn(); // Get the connection
        
        // If $id and $roleName are provided, set the role properties
        if ($id !== null && $roleName !== null && $roleStatus!= null) {
            $this->id = $id;
            $this->roleName = $roleName;
            $this->roleStatus = $roleStatus;
        }
    }

    // Getter method for the database connection
    public function getConn() {
        return $this->conn;
    }

    // Method to fetch all roles from the database
    public static function fetchAllRoles($conn) {
        $query = "SELECT * FROM roles";
        $result = $conn->query($query);
        
        $roles = [];
        while ($row = $result->fetch_assoc()) {
            // Create Role objects and pass the id and roleName from the database row
            $roles[] = new Role($row['roleId'], $row['roleName'], $row['status']);
        }
        
        return $roles;
    }

    // Function to check if a role already exists
    public static function roleExists($conn, $roleName) {
        $query = "SELECT COUNT(*) FROM roles WHERE roleName = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $roleName);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();

        return $count > 0; // Return true if role exists, false otherwise
    }

    // function for creating new role
    public static function createRole($conn, $roleName) {
        // Insert the new role into the database
        $query = "INSERT INTO roles (roleName) VALUES (?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $roleName,); // Bind the role name to the query
        $stmt->execute();
        
        return $stmt->affected_rows > 0; // Return true if insertion was successful
    }


    // Getters for role properties
    public function getId() {
        return $this->id;
    }

    public function getRoleName() {
        return $this->roleName;
    }

    // FOR SUSPENDING ROLE
    // Method to fetch user status
    public function getRoleStatus() {
        return $this->roleStatus;
    }

    public function getRoleStatusSus($roleId) {
        $stmt = $this->conn->prepare("SELECT status FROM roles WHERE roleId = ?");
        $stmt->bind_param("i", $roleId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['status'];
    }

    public function getRoleStatusName($roleName) {
        $stmt = $this->conn->prepare("SELECT status FROM roles WHERE roleName = ?");
        $stmt->bind_param("s", $roleName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['status'];
    }

    // Method to suspend a user
    public function suspendRole($roleId) {
        $stmt = $this->conn->prepare("UPDATE roles SET status = 'suspended' WHERE roleId = ?");
        $stmt->bind_param("i", $roleId);
        return $stmt->execute();
    }

    // Method to unsuspend a user
    public function unsuspendRole($roleId) {
        $stmt = $this->conn->prepare("UPDATE roles SET status = 'active' WHERE roleId = ?");
        $stmt->bind_param("i", $roleId);
        return $stmt->execute();
    }

    // method for updating role
    public static function updateRoleName($id, $roleName) {
        $db = new DBconn();
        $conn = $db->getConn();
        $query = "UPDATE roles SET roleName = ? WHERE roleId = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $roleName, $id);

        return $stmt->execute();
    }

    public static function getRoleById($id) {
        $db = new DBconn();
        $conn = $db->getConn();
        $query = "SELECT * FROM roles WHERE roleId = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return new Role($row['roleId'], $row['roleName'], $row['status']);
        } else {
            return null;
        }
    }

    // method to search roles by username
    public function getRoles($searchTerm = '') {
        $query = "SELECT * FROM roles";
        if (!empty($searchTerm)) {
            $query .= " WHERE roleName LIKE ?";
        }

        $stmt = $this->conn->prepare($query);

        if (!empty($searchTerm)) {
            $likeTerm = "%" . $searchTerm . "%";
            $stmt->bind_param("s", $likeTerm);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $roles = [];
        while ($row = $result->fetch_assoc()) {
            $roles[] = new Role($row['roleId'], $row['roleName'], $row['status']);
        }

        $stmt->close();
        return $roles;
    }

}
?>
