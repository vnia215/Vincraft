<?php
session_start();
require "Database/database.php";

$username = $_SESSION["username"] ?? "Guest";

$search   = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$category = isset($_GET["category"]) ? $_GET["category"] : "all";

$catResult = $conn->query("
    SELECT CategoryID, CategoryName 
    FROM Category 
    ORDER BY CategoryName
");

$sql = "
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
    WHERE 1
";

$params = [];
$types  = "";

if ($search !== "") {
    $sql .= " AND p.Title LIKE ?";
    $params[] = "%" . $search . "%";
    $types   .= "s";
}

if ($category !== "all") {
    $sql .= " AND p.CategoryID = ?";
    $params[] = $category;
    $types   .= "s";
}

$sql .= " ORDER BY p.UploadDate DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$posts = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Posts</title>
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
    <link rel="stylesheet" href="Browse.css">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeCrafter.html">Home</a></li>
        <li><a href="Browse.php">Browse Posts</a></li>
        <li><a href="UploadPage.php">Upload Post</a></li>
        <li><a href="MyPost.html">My Post</a></li>
        <li><a href="HomeGuest.html">Logout</a></li>
        <li class="username">Welcome <span><?= htmlspecialchars($username) ?></span></li>
    </ul>
</nav>

<section class="browse-header">
    <h2 class="browse-title">BROWSE POSTS</h2>

    <form method="GET" class="browse-controls">
        <input
            type="text"
            name="search"
            class="search-input"
            placeholder="Search by title..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="category" class="category-select">
            <option value="all">All Categories</option>
            <?php while ($c = $catResult->fetch_assoc()): ?>
                <option value="<?= $c["CategoryID"] ?>"
                    <?= ($category === $c["CategoryID"]) ? "selected" : "" ?>>
                    <?= htmlspecialchars($c["CategoryName"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="filter-btn">Filter</button>
    </form>
</section>

<div class="posts-container">

<?php if ($posts->num_rows === 0): ?>
    <p style="text-align:center;color:gray;">
        No posts found.
    </p>
<?php endif; ?>

<?php while ($p = $posts->fetch_assoc()): ?>
    <div class="post-card">
        <img
            src="<?= htmlspecialchars($p["ImagePath"] ?: "asset/default.jpg") ?>"
            alt="Post image"
        >

        <h3><?= htmlspecialchars($p["Title"]) ?></h3>

        <p class="post-meta">By <?= htmlspecialchars($p["UserName"]) ?></p>
        <p class="post-date">
            <?= date("M d, Y", strtotime($p["UploadDate"])) ?>
        </p>

        <div class="card-footer">
            <span class="tag"><?= htmlspecialchars($p["CategoryName"]) ?></span>

            <div class="card-actions">
                <button class="category-btn">
                    Category: <?= htmlspecialchars($p["CategoryName"]) ?>
                </button>

                <a href="DetailPage.php?post=<?= $p["PostID"] ?>">
                    <button class="view-btn">View Details</button>
                </a>
            </div>
        </div>
    </div>
<?php endwhile; ?>

</div>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
