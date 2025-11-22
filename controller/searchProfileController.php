<?php
require_once '../entity/Role.php'; // Adjust path as needed

class SearchProfileController {
    private $role;

    public function __construct() {
        $this->role = new Role(); // Instantiate the Role class
    }

    public function searchRoles($searchTerm = '') {
        return $this->role->getRoles($searchTerm); // Call the method to search roles
    }
}
?>
