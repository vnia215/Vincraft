<?php
session_start();
require "Database/database.php";

/* =========================
   VALIDASI ADMIN
========================= */
if (!isset($_SESSION["userRole"]) || $_SESSION["userRole"] !== "Admin") {
    header("Location: Login.php");
    exit;
}

$username = $_SESSION["username"] ?? "Admin";

/* =========================
   AMBIL FILTER
========================= */
$search   = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$category = isset($_GET["category"]) ? $_GET["category"] : "all";

/* =========================
   AMBIL KATEGORI
========================= */
$catResult = $conn->query("
    SELECT CategoryID, CategoryName 
    FROM Category 
    ORDER BY CategoryName
");

/* =========================
   QUERY POST
========================= */
$sql = "
    SELECT
        p.PostID,
        p.Title,
        p.ImagePath,
        p.UploadDate,
        u.UserName,
        c.CategoryName
    FROM Post p
    JOIN `User` u ON p.UserID = u.UserID
    JOIN Category c ON p.CategoryID = c.CategoryID
    WHERE 1
";

$params = [];
$types  = "";

/* FILTER JUDUL (TIDAK PERLU LENGKAP) */
if ($search !== "") {
    $sql .= " AND p.Title LIKE ?";
    $params[] = "%" . $search . "%";
    $types   .= "s";
}

/* FILTER KATEGORI */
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
    <title>Browse Admin</title>
    <link rel="stylesheet" href="BrowseAdmin.css">
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeAdmin.html">Home</a></li>
        <li><a href="BrowseAdmin.php">Browse Posts</a></li>
        <li><a href="ManageUsers.php">Manage Users</a></li>
        <li><a href="ManageCategories.php">Manage Categories</a></li>
        <li><a href="ManageReport.php">Manage Reports</a></li>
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

                <!-- TERHUBUNG KE ManagePost.php -->
                <a href="ManagePost.php?post=<?= $p["PostID"] ?>">
                    <button class="view-btn">Manage Post</button>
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
