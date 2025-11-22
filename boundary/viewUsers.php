<?php 
include '../controller/viewUsersController.php';
include '../controller/searchUserController.php';

// Initialize the controller
$controller = new SearchUserController();

$searchTerm = '';
$users = [];

// Check if a search term is provided via GET
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
}

// Call the controller to get the users
$users = $controller->searchUsers($searchTerm);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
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
    <h1>User Management</h1>
</header>

<nav>
    <a href="adminLanding.php">Home</a>
    <a href="viewUsers.php">View Users</a>
    <a href="manageRoles.php">Manage Roles</a>
    <a href="../logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Search Users</h2>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by username" value="<?php echo htmlspecialchars($searchTerm); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="create-btn">
        <a href="createUser.php">Create User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($users->num_rows > 0) {
                while ($row = $users->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                    echo "<td><a href='viewProfile.php?userId=" . htmlspecialchars($row["id"]) . "'>" . htmlspecialchars($row["username"]) . "</a></td>";
                    echo "<td>" . htmlspecialchars($row["role"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["status"]) . "</td>";
                    echo "<td class='actions'>";
                    echo "<a href='updateUser.php?id=" . $row["id"] . "'>Update</a> ";
                    echo "<form method='post' action='../controller/suspendUserController.php' style='display:inline;'>";
                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($row["id"]) . "'>";
                    echo "<button type='submit'>" . ($row["status"] === 'active' ? 'Suspend' : 'Unsuspend') . "</button>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No users found.</td></tr>";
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
