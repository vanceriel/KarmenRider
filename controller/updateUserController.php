<?php
require_once '../entity/Profile.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = intval($_POST['userId']);
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phoneNumber'];
    $address = $_POST['address'];

    $profile = new Profile();
    $result = $profile->updateUserProfile($userId, $firstName, $lastName, $email, $phoneNumber, $address);

    if ($result) {
        echo "<script type='text/javascript'>alert('Update successful!'); window.location.href = '../boundary/viewUsers.php?update=success';</script>";
    } else {
        echo "Failed to update user profile.";
    }
    exit();
} else {
    echo "Invalid request.";
    exit();
}
?>
