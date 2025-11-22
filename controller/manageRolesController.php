<?php
// Include the Role class and DB connection
require_once '../dbConnect.php';
require_once '../entity/Role.php';

// Create an instance of the Role class
$role = new Role();

// Fetch all roles using the fetchAllRoles method
$roles = Role::fetchAllRoles($role->getConn()); // Use the getter method to get the connection

// Check if roles are fetched
if (empty($roles)) {
    die("Error fetching roles: No roles found.");
}

?>
