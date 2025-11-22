<?php
require_once '../dbConnect.php';

class Profile {
    private $conn;
    private $userId;
    private $firstName;
    private $lastName;
    private $email;
    private $phoneNumber;
    private $address;

    // Constructor that accepts optional user profile data
    public function __construct($userId = null, $firstName = null, $lastName = null, $email = null, $phoneNumber = null, $address = null) {
        $db = new DBconn();
        $this->conn = $db->getConn();

        $this->userId = $userId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
        $this->address = $address;
    }

    public function getUserProfileById($userId) {
        $stmt = $this->conn->prepare("SELECT userId, firstName, lastName, email, phoneNumber, address FROM userProfiles WHERE userId = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateUserProfile($userId, $firstName, $lastName, $email, $phoneNumber, $address) {
        $stmt = $this->conn->prepare("UPDATE userProfiles SET firstName = ?, lastName = ?, email = ?, phoneNumber = ?, address = ? WHERE userId = ?");
        $stmt->bind_param("sssssi", $firstName, $lastName, $email, $phoneNumber, $address, $userId);
        return $stmt->execute();
    }

    // Getter methods
    public function getUserId() {
        return $this->userId;
    }

    public function getFirstName() {
        return $this->firstName;
    }

    public function getLastName() {
        return $this->lastName;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getPhoneNumber() {
        return $this->phoneNumber;
    }

    public function getAddress() {
        return $this->address;
    }
    
}
