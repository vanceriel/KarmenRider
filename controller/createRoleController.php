<?php
// Include the necessary files
require_once '../dbConnect.php'; // Database connection
require_once '../entity/Role.php'; // Role entity class

// Create an instance of the database connection
$db = new DBconn();
$conn = $db->getConn();

// Handle form submission for creating a new role
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roleName'])) {
    $roleName = $_POST['roleName'];

    // Check if the role name is not empty
    if (!empty($roleName)) {
        // Check if the role already exists
        if (Role::roleExists($conn, $roleName)) {
            echo "<p>Error: Role '$roleName' already exists!</p>";
        } else {
            // Create the new role using the Role entity class
            if (Role::createRole($conn, $roleName)) {
                // Redirect to manageRoles.php after successful creation
                header("Location: manageRoles.php");
                exit(); // Ensure no further code is executed after the redirect
            } else {
                echo "<p>Error creating role.</p>";
            }
        }
    } else {
        echo "<p>Please enter a role name.</p>";
    }
}

// Fetch all roles for displaying in the table
$roles = Role::fetchAllRoles($conn);
?>
