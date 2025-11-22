<?php
// Include the User entity
require_once '../entity/Role.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $roleId = intval($_POST['id']);
    
    // Create an instance of the User class
    $role = new Role();

    // Check the current status and toggle it
    $currentStatus = $role->getRoleStatusSus($roleId);

    if ($currentStatus === 'active') {
        $role->suspendRole($roleId); // Change status to 'suspended'
    } else {
        $role->unsuspendRole($roleId); // Change status to 'active'
    }

    // Redirect back to the view users page
    header("Location: ../boundary/manageRoles.php");
    exit();
} else {
    echo "Invalid request.";
}
