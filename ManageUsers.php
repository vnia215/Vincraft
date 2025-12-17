<?php
session_start();
require "Database/database.php";

$sql = "
    SELECT u.UserID, u.UserName, u.UserEmail, u.UserRole,
           (SELECT COUNT(*) FROM Post p WHERE p.UserID = u.UserID) AS TotalPosts 
    FROM User u
    WHERE u.UserRole = 'Crafter'"; 
    // tidak ada totalLikes dalam ERD
$result = $conn->query($sql);

if (isset($_GET["delete"])) {
    $userID = $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM Post WHERE UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM User WHERE UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();

    header("Location: ManageUsers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="ManageUsers.css">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeAdmin.php">Home</a></li>
        <li><a href="BrowseAdmin.php">Browse Posts</a></li>
        <li><a href="ManageUsers.php" class="active">Manage Users</a></li>
        <li><a href="ManageCategories.php">Manage Categories</a></li>
        <li><a href="ManageReport.php">Manage Reports</a></li>
        <li><a href="HomeGuest.html">Logout</a></li>
        <li class="username">Welcome <span>Admin</span></li>
    </ul>
</nav>

<main class="manage-users-section">
    <h2 class="manage-title">Manage Crafter Users</h2>

    <table class="manage-table">
        <thead>
            <tr>
                <th>UserName</th>
                <th>Email</th>
                <th>Total Posts</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Display Crafter users and their total posts
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["UserName"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["UserEmail"]) . "</td>";
                    echo "<td>" . ($row["TotalPosts"] ? $row["TotalPosts"] : 0) . "</td>"; // Display total posts, or 0 if none
                    echo "<td class='actions-cell'>
                            <a href='?delete=" . $row["UserID"] . "' onclick='return confirm(\"Are you sure you want to delete this user and all their posts?\")' class='delete-btn'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No Crafter users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</main>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
