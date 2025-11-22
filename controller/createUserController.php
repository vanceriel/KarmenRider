<?php
// Include the User class (which is the entity)
include '../entity/User.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $email = $_POST['email'];

    // Validate form data (basic validation for empty fields)
    if (empty($username) || empty($password) || empty($role) || empty($email)) {
        echo "All fields are required!";
        exit;
    }

    // Create an instance of the User entity
    $user = new User();

    // Create the user
    if ($user->createUser($username, $password, $role, $email)) {
        // Redirect to the view users page after successful creation
        echo "<script>alert('User created successfully!'); window.location='viewUsers.php';</script>";
    } else {
        echo "Error creating user.";
    }
}
?>
