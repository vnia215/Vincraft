<?php
ob_start();
session_start();
require "Database/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add"])) {
    $categoryName = trim($_POST["category"]);

    if ($categoryName === "") {
        $error = "Category name must be filled";
    } elseif (strlen($categoryName) < 3 || strlen($categoryName) > 30) {
        $error = "Category name must be between 3 - 30 characters";
    } else {
        $stmt = $conn->prepare(
            "SELECT CategoryID FROM Category WHERE LOWER(CategoryName) = LOWER(?)"
        );
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Category already exists";
        }
        $stmt->close();
    }

    if ($error === "") {
        $res = $conn->query("SELECT MAX(CategoryID) AS maxID FROM Category");
        $row = $res->fetch_assoc();

        if ($row["maxID"] === null) {
            $newID = "C001";
        } else {
            $num = (int) substr($row["maxID"], 1);
            $newID = "C" . str_pad($num + 1, 3, "0", STR_PAD_LEFT);
        }

        $stmt = $conn->prepare(
            "INSERT INTO Category (CategoryID, CategoryName) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $newID, $categoryName);
        $stmt->execute();
        $stmt->close();

        header("Location: ManageCategories.php");
        exit;
    }
}

if (isset($_GET["delete"])) {
    $categoryID = $_GET["delete"];

    $stmt = $conn->prepare(
        "SELECT PostID FROM Post WHERE CategoryID = ? LIMIT 1"
    );
    $stmt->bind_param("s", $categoryID);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Cannot delete category because it still has posts";
    } else {
        $stmt->close();

        $stmt = $conn->prepare(
            "DELETE FROM Category WHERE CategoryID = ?"
        );
        $stmt->bind_param("s", $categoryID);
        $stmt->execute();
        $stmt->close();

        header("Location: ManageCategories.php");
        exit;
    }
}

$sql = "
    SELECT 
        c.CategoryID,
        c.CategoryName,
        COUNT(p.PostID) AS TotalPost
    FROM Category c
    LEFT JOIN Post p ON c.CategoryID = p.CategoryID
    GROUP BY c.CategoryID, c.CategoryName
    ORDER BY c.CategoryName
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="ManageCategories.css">
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeAdmin.html">Home</a></li>
        <li><a href="BrowseAdmin.html">Browse Posts</a></li>
        <li><a href="ManageUsers.php">Manage Users</a></li>
        <li><a href="ManageCategories.php">Manage Categories</a></li>
        <li><a href="ManageReport.php">Manage Reports</a></li>
        <li><a href="HomeGuest.html">Logout</a></li>
        <li class="username">Welcome <span>Admin</span></li>
    </ul>
</nav>

<main class="manage-categories-section">
    <h2 class="manage-title">MANAGE CATEGORIES</h2>

    <?php if ($error): ?>
        <p style="color:red;text-align:center"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="add-bar"
          style="max-width:1100px;margin:18px auto 22px;display:flex;gap:12px;align-items:center;padding:12px 14px;">
        <input type="text" name="category" placeholder="New category name" required
               style="flex:1;padding:12px 14px;border-radius:8px;border:1px solid #e6e6e6;">
        <button type="submit" name="add" class="add-btn"
                style="background:#28a745;color:#fff;border:none;padding:10px 16px;border-radius:8px;font-weight:700;cursor:pointer">
            Add Category
        </button>
    </form>

    <div class="table-wrap">
        <table class="manage-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th style="text-align:center"># of Posts</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c["CategoryName"]) ?></td>
                    <td style="text-align:center"><?= $c["TotalPost"] ?></td>
                    <td style="text-align:center">
                        <a href="?delete=<?= $c["CategoryID"] ?>"
                           onclick="return confirm('Confirm delete category?')"
                           class="delete-btn">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
