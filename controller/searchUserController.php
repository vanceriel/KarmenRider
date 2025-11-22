<?php
require_once '../entity/User.php'; // Include the User entity class

class SearchUserController {
    private $user;

    public function __construct() {
        $this->user = new User(); // Instantiate the User class
    }

    public function searchUsers($searchTerm = '') {
        return $this->user->getUsers($searchTerm); // Use the method from User to search users
    }
}
?>
