<?php 
include '../controller/manageRolesController.php';
include '../controller/searchProfileController.php';

// Initialize the controller
$controller = new SearchProfileController();

$searchTerm = '';
$role = [];

// Check if a search term is provided via GET
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
}

// Call the controller to get the users
$roles = $controller->searchRoles($searchTerm);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: #35424a;
            color: #ffffff;
            padding: 10px 0;
            text-align: center;
        }
        nav {
            margin: 20px 0;
            ;
        }
        nav a {
            margin: 0 15px;
            color: #35424a;
            text-decoration: none;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            flex: 1;
            margin-bottom: 20px;
            text-align: center;
        }
        h1 {
            color: #ffffff;
        }
        form {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        input[type="text"] {
            padding: 8px;
            font-size: 16px;
            width: 60%;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button, .create-btn a {
            padding: 8px 16px;
            font-size: 16px;
            background-color: #35424a/*#4CAF50*/; /*button color*/
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        button:hover, .create-btn a:hover {
            background-color: #2a3740;
        }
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
        footer {
            text-align: center;
            padding: 10px 0;
            background: #35424a;
            color: white;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>

<body>
<header>
    <h1>Role Management</h1>
</header>

<nav>
    <a href="AdminLanding.php">Home</a>
    <a href="viewUsers.php">View Users</a>
    <a href="manageRoles.php">Manage Roles</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Search Roles</h2>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by role name" value="<?php echo htmlspecialchars($searchTerm); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="create-btn">
        <a href="createRole.php">Create Role</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Role ID</th>
                <th>Role Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Ensure $roles is an array of Role objects
            if (count($roles) > 0) {
                foreach ($roles as $role) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($role->getId()) . "</td>";
                    echo "<td>" . htmlspecialchars($role->getRoleName()) . "</td>";
                    echo "<td>" . htmlspecialchars($role->getRoleStatus()) . "</td>";
                    echo "<td class='actions'>";
                    echo "<a href='updateRole.php?id=" . $role->getId() . "'>Update</a>";
                    echo "<form method='post' action='../controller/suspendRoleController.php' style='display:inline;'>";
                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($role->getId()) . "'>";
                    echo "<button type='submit'>" . ($role->getRoleStatus() === 'active' ? 'Suspend' : 'Unsuspend') . "</button>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No roles found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Used Car Dealer. All rights reserved.</p>
</footer>

</body>
</html>
