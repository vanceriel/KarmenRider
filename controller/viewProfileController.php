<?php
require_once '../dbConnect.php';
require_once '../entity/Profile.php';

class viewProfileController {
    public function getProfileById($userId) {
        // Create an instance of Profile
        $profileEntity = new Profile();
        $data = $profileEntity->getUserProfileById($userId);

        if ($data) {
            // Populate and return a Profile object with the retrieved data
            return new Profile(
                $data['userId'],
                $data['firstName'],
                $data['lastName'],
                $data['email'],
                $data['phoneNumber'],
                $data['address']
            );
        } else {
            return null; // Return null if no data is found
        }
    }
}
?>