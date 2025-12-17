<?php
include 'database.php';

$query = "
    SELECT 
        p.PostID,
        p.Title,
        p.ImagePath,
        p.UploadDate,
        u.UserName AS Author,
        c.CategoryName AS Category
    FROM Post p
    JOIN users u ON p.UserID = u.UserID
    JOIN Category c ON p.CategoryID = c.CategoryID
    ORDER BY p.UploadDate DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Guest</title>
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
    <link rel="stylesheet" href="BrowseGuest.css">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeGuest.php">Home</a></li>
        <li><a href="BrowseGuest.php">Browse Posts</a></li>
        <li><a href="Login.php">Login</a></li>
        <li><a href="Register.php">Register</a></li>
    </ul>
</nav>

<section class="browse-header">
    <h2 class="browse-title">BROWSE POSTS</h2>
    <div class="browse-controls">
        <input class="search-input" type="text" placeholder="Search by title..." disabled>
        <select class="category-select" disabled>
            <option>All Categories</option>
            <option>Builds</option>
            <option>Tutorial</option>
            <option>News</option>
            <option>Mods</option>
            <option>Redstone</option>
            <option>Showcase</option>
        </select>
        <button class="filter-btn" disabled>Filter</button>
    </div>
</section>

<div class="posts-container">
<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($post = mysqli_fetch_assoc($result)): ?>
        <div class="post-card">
            <img src="asset/<?= htmlspecialchars($post['ImagePath']) ?>" alt="Post thumbnail">

            <h3><?= htmlspecialchars($post['Title']) ?></h3>

            <p class="post-meta">
                By <?= htmlspecialchars($post['Author']) ?>
            </p>

            <p class="post-date">
                <?= date("M d, Y", strtotime($post['UploadDate'])) ?>
            </p>

            <div class="card-footer">
                <span class="tag"><?= htmlspecialchars($post['Category']) ?></span>

                <div class="card-actions">
                    <button class="category-btn">
                        Category: <?= htmlspecialchars($post['Category']) ?>
                    </button>

                    <a href="Login.php">
                        <button class="view-btn">LOGIN TO VIEW</button>
                    </a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; width:100%;">No posts available.</p>
<?php endif; ?>
</div>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
