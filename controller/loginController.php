<?php
require_once 'entity/User.php'; // Include the User entity
require_once 'entity/Role.php';

class LoginController {
    private $userModel;
    private $roleModel;

    public function __construct() {
        $this->userModel = new User();
        $this->roleModel = new Role();
    }

    // Authenticate user method
    public function auth($username, $password, $inputRole) {
        // Retrieve the user by username
        $user = $this->userModel->getUserByUsername($username);
        $role = $this->roleModel->getRoleStatusName($inputRole);

        // Check if the user exists
        if ($user) {
            // Check if the user's status is suspended
            if ($user['status'] === 'suspended') {
                return [
                    'success' => false,
                    'error' => 'Your account is suspended. Please contact the administrator for more information.'
                ];
            }

            // Verify the password
            if (password_verify($password, $user['password'])) {
                // Check if the role matches the role stored in the database
                if ($inputRole !== $user['role']) {
                    return [
                        'success' => false,
                        'error' => 'Role mismatch. Please log in with the correct role.'
                    ];
                }else if($role==='suspended'){
                    return [
                        'success' => false,
                        'error' => 'Role suspended. Please contact admin.'
                    ];
                }
                

                // Store session data if login is successful
                $_SESSION['logged'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                return ['success' => true];
            }
        }

        // If authentication fails
        return [
            'success' => false,
            'error' => 'Invalid username or password.'
        ];
    }
}
?>
