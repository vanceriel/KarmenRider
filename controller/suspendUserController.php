<?php
// Include the User entity
require_once '../entity/User.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $userId = intval($_POST['id']);
    
    // Create an instance of the User class
    $user = new User();

    // Check the current status and toggle it
    $currentStatus = $user->getUserStatus($userId);

    if ($currentStatus === 'active') {
        $user->suspendUser($userId); // Change status to 'suspended'
    } else {
        $user->unsuspendUser($userId); // Change status to 'active'
    }

    // Redirect back to the view users page
    header("Location: ../boundary/viewUsers.php");
    exit();
} else {
    echo "Invalid request.";
}
