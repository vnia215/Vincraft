<?php
include 'database.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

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
    WHERE 1
";

$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND p.Title LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

if (!empty($category) && $category !== "All") {
    $query .= " AND c.CategoryName = ?";
    $params[] = $category;
    $types .= "s";
}

$query .= " ORDER BY p.UploadDate DESC";

$stmt = mysqli_prepare($conn, $query);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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

    <form class="browse-controls" method="GET">
        <input 
            class="search-input" 
            type="text" 
            name="search"
            placeholder="Search by title..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select class="category-select" name="category">
            <option value="All">All Categories</option>
            <?php
            $catRes = mysqli_query($conn, "SELECT CategoryName FROM Category");
            while ($cat = mysqli_fetch_assoc($catRes)):
            ?>
                <option 
                    value="<?= $cat['CategoryName'] ?>"
                    <?= $category === $cat['CategoryName'] ? 'selected' : '' ?>
                >
                    <?= $cat['CategoryName'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="filter-btn" type="submit">Filter</button>
    </form>
</section>

<div class="posts-container">
<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($post = mysqli_fetch_assoc($result)): ?>
        <div class="post-card">
            <img src="asset/<?= htmlspecialchars($post['ImagePath']) ?>">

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
    <p style="text-align:center; width:100%;">No posts found.</p>
<?php endif; ?>
</div>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
