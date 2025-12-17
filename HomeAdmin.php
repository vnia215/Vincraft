<?php
session_start();
require "Database/database.php";

if (!isset($_SESSION["UserRole"]) || $_SESSION["UserRole"] !== "Admin") {
    header("Location: Login.php");
    exit;
}

$username = $_SESSION["UserName"];

$stmt = $conn->prepare("
    SELECT
        p.PostID,
        p.Title,
        p.ImagePath,
        p.UploadDate,
        u.UserName,
        c.CategoryName
    FROM Post p
    JOIN User u ON p.UserID = u.UserID
    JOIN Category c ON p.CategoryID = c.CategoryID
    ORDER BY p.UploadDate DESC
    LIMIT 3
");
$stmt->execute();
$posts = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Admin</title>
    <link rel="stylesheet" href="HomeAdmin.css">
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeAdmin.php" class="active">Home</a></li>
        <li><a href="BrowseAdmin.php">Browse Posts</a></li>
        <li><a href="ManageUsers.php">Manage Users</a></li>
        <li><a href="ManageCategories.php">Manage Categories</a></li>
        <li><a href="ManageReport.php">Manage Reports</a></li>
        <li><a href="HomeGuest.html">Logout</a></li>

        <li class="username">
            Welcome <span><?= htmlspecialchars($username) ?></span>
        </li>
    </ul>
</nav>

<header class="container">
    <div class="container-box">
        <h1>Welcome to VinCraft Community</h1>
        <p>Discover amazing content from our community members</p>
    </div>
</header>

<section class="posts-section">
    <h2>RECENT POSTS</h2>

    <div class="posts-container">

        <?php if ($posts->num_rows === 0): ?>
            <p style="text-align:center;color:gray;">
                No posts available.
            </p>
        <?php endif; ?>

        <?php while ($p = $posts->fetch_assoc()): ?>
            <div class="post-card">
                <img src="<?= htmlspecialchars($p["ImagePath"] ?: "asset/default.jpg") ?>" alt="IMG">

                <h3><?= htmlspecialchars($p["Title"]) ?></h3>

                <p class="post-meta">
                    By <?= htmlspecialchars($p["UserName"]) ?>
                </p>

                <p><?= date("M d, Y", strtotime($p["UploadDate"])) ?></p>

                <span class="tag"><?= htmlspecialchars($p["CategoryName"]) ?></span>

                <a href="ManagePost.php?post=<?= $p["PostID"] ?>">
                    <button class="view-btn">Manage Post</button>
                </a>
            </div>
        <?php endwhile; ?>

    </div>

    <div class="browse-redirect">
        <a href="BrowseAdmin.php">
            <button class="browse-btn">Browse All Posts</button>
        </a>
    </div>
</section>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
