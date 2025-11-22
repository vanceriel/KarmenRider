<?php
require_once '../entity/Role.php'; // Include the Role entity

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['roleId'], $_POST['roleName'])) {
        $roleId = $_POST['roleId'];
        $roleName = $_POST['roleName'];

        // Update the role using the Role entity method
        if (Role::updateRoleName($roleId, $roleName)) {
            // If successful, display a JavaScript alert and redirect
            echo "<script>
                    alert('Role updated');
                    window.location.href = '../boundary/manageRoles.php';
                  </script>";
        } else {
            // If there's an error, display an alert for the error
            echo "<script>
                    alert('Error updating role');
                    window.history.back();
                  </script>";
        }
    } else {
        // Handle missing POST parameters
        echo "<script>
                alert('Role ID or Role Name is missing!');
                window.history.back();
              </script>";
    }
} else {
    // Handle invalid request method
    echo "<script>
            alert('Invalid request method');
            window.history.back();
          </script>";
}
?>
