<?php
include '../controller/createRoleController.php'; // Include the controller to handle logic
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Roles</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Centering the content */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }

        h1 {
            color: #333;
        }

        .container {
            width: 80%;
            max-width: 1000px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .actions a {
            margin: 0 10px;
            color: #007bff;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        /* Create Role button */
        .create-btn {
            margin-bottom: 20px;
        }

        .create-btn a {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .create-btn a:hover {
            background-color: #ee6b6e;
        }

        /* Create Role Form */
        .create-role-form {
            margin-top: 20px;
            text-align: left;
        }

        .create-role-form input[type="text"] {
            padding: 8px;
            width: 250px;
        }

        .create-role-form button {
            padding: 8px 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
        }

        .create-role-form button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Role Management</h1>

        <div class="create-btn">
            <a href="manageRoles.php">Cancel</a>
        </div>

        <!-- Roles Table -->
        <table>
            <thead>
                <tr>
                    <th>Role ID</th>
                    <th>Role Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Display the roles in the table
                if (count($roles) > 0) {
                    foreach ($roles as $role) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($role->getId()) . "</td>";
                        echo "<td>" . htmlspecialchars($role->getRoleName()) . "</td>";
                        echo "<td class='actions'>";
                        echo "<a href='supdateRole.php?id=" . $role->getId() . "'>Update</a> ";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No roles found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Create Role Form -->
        <div class="create-btn">
            <h2>Create a New Role</h2>
            <form class="create-role-form" method="POST" action="createRole.php">
                <label for="roleName">Role Name:</label>
                <input type="text" id="roleName" name="roleName" required>
                <button type="submit">Create Role</button>
            </form>
        </div>
    </div>
</body>
</html>
