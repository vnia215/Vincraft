<?php
session_start();
require "Database/database.php";

if (!isset($_SESSION["UserRole"]) || $_SESSION["UserRole"] !== "Admin") {
    header("Location: Login.php");
    exit;
}

$postID = $_GET["post"] ?? "";
if ($postID === "") {
    header("Location: BrowseAdmin.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST["delete"])) {
    $stmt = $conn->prepare("DELETE FROM Post WHERE PostID = ?");
    $stmt->bind_param("s", $postID);
    $stmt->execute();

    header("Location: BrowseAdmin.php");
    exit;
}

if (isset($_POST["update"])) {
    $title      = trim($_POST["title"]);
    $content    = trim($_POST["content"]);
    $categoryID = $_POST["category"];

    if ($title === "" || $content === "" || $categoryID === "") {
        $error = "All fields must be filled";
    } else {
        $stmt = $conn->prepare("
            UPDATE Post
            SET Title = ?, Description = ?, CategoryID = ?
            WHERE PostID = ?
        ");
        $stmt->bind_param("ssss", $title, $content, $categoryID, $postID);

        if ($stmt->execute()) {
            header("Location: BrowseAdmin.php");
            exit;
        } else {
            $error = "Failed to update post";
        }
    }
};

$stmt = $conn->prepare("
    SELECT p.PostID, p.Title, p.Description, p.CategoryID, u.UserName
    FROM Post p
    JOIN User u ON p.UserID = u.UserID
    WHERE p.PostID = ?
");
$stmt->bind_param("s", $postID);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found");
}

$categories = $conn->query(
    "SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Post</title>
    <link rel="stylesheet" href="ManagePost.css">
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeAdmin.php">Home</a></li>
        <li><a href="BrowseAdmin.php">Browse Posts</a></li>
        <li><a href="ManageUsers.php">Manage Users</a></li>
        <li><a href="ManageCategories.php">Manage Categories</a></li>
        <li><a href="ManageReport.php">Manage Reports</a></li>
        <li><a href="Logout.php">Logout</a></li>
        <li class="username">
            Welcome <span><?= htmlspecialchars($_SESSION["UserName"]) ?></span>
        </li>
    </ul>
</nav>

<main class="manage-post-container">
    <h2>Manage Post</h2>

    <?php if ($error): ?>
        <p style="color:red;text-align:center;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green;text-align:center;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="manage-post-form">

        <label>Author</label>
        <input type="text"
               value="<?= htmlspecialchars($post["UserName"]) ?>" disabled>

        <label>Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($post["Title"] ?? "") ?>">

        <label>Content</label>
        <textarea name="content" rows="8"><?= htmlspecialchars($post["Description"] ?? "") ?></textarea>

        <label>Category</label>
        <select name="category">
            <?php while ($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c["CategoryID"] ?>"
                    <?= ($c["CategoryID"] === $post["CategoryID"]) ? "selected" : "" ?>>
                    <?= htmlspecialchars($c["CategoryName"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <div class="form-actions">
            <button type="submit" name="update" class="save-btn">
                Save Changes
            </button>

            <button type="submit" name="delete"
                    class="delete-btn"
                    onclick="return confirm('Delete this post permanently?')">
                Delete Post
            </button>
        </div>
    </form>
</main>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
