<?php
require_once '../entity/Role.php'; // Ensure Role entity is included for fetching

// Check if the role ID is provided in the query string
if (isset($_GET['id'])) {
    $roleId = $_GET['id'];
    $role = Role::getRoleById($roleId);

    if ($role === null) {
        echo "Role not found!";
        exit();
    }
} else {
    echo "No role ID provided!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Role</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h1 {
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Role</h1>
        <form action="../Controller/updateRoleController.php" method="post">
            <input type="hidden" name="roleId" value="<?php echo htmlspecialchars($role->getId()); ?>">

            <label for="roleName">Role Name:</label>
            <input type="text" name="roleName" id="roleName" value="<?php echo htmlspecialchars($role->getRoleName()); ?>" required>

            <button type="submit">Update Role</button>
        </form>
    </div>
</body>
</html>
