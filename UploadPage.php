<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $category = $_POST["category"];
    $description = trim($_POST["description"]);

    if ($title === "" || $category === "" || $description === "") {
        $error = "All required fields must be filled";
    }
    elseif (strlen($title) < 5 || strlen($title) > 75) {
        $error = "Title must be between 5–75 characters";
    }
    elseif (strlen($description) < 15 || strlen($description) > 250) {
        $error = "Description must be between 15–250 characters";
    }
    elseif (!isset($_FILES["thumbnail"]) || $_FILES["thumbnail"]["error"] !== 0) {
        $error = "Thumbnail is required";
    }
    else {

        $allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
        $fileType = $_FILES["thumbnail"]["type"];
        $fileSize = $_FILES["thumbnail"]["size"];

        if (!in_array($fileType, $allowedTypes)) {
            $error = "Thumbnail must be JPG, PNG, GIF, or WEBP";
        }
        elseif ($fileSize > 150 * 1024 * 1024) {
            $error = "Thumbnail must be smaller than 150MB";
        }
        else {
            echo "<script>alert('Post uploaded successfully!'); window.location='MyPost.html';</script>";
            exit;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Post</title>
    <link rel="stylesheet" href="uploadpage.css">
    <link href="https://fonts.googleapis.com/css?family=League Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeCrafter.html">Home</a></li>
        <li><a href="Browse.html">Browse Posts</a></li>
        <li><a href="UploadPage.php">Upload Post</a></li>
        <li><a href="MyPost.html">My Post</a></li>
        <li><a href="HomeGuest.html">Logout</a></li>
        <li class="username">Welcome <span>Crafter</span></li>
    </ul>
</nav>

<div class="content-wrapper">
    <div class="form-container">
        <h2>Upload Post</h2>

        <?php if ($error): ?>
            <p style="color:red;text-align:center"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title"
                   value="<?= isset($title) ? htmlspecialchars($title) : '' ?>">

            <label>Category</label>
            <select name="category">
                <option value="">-- Select Category --</option>
                <option value="builds">Build Showcase</option>
                <option value="tutorials">Tutorial</option>
                <option value="news">News & Announcements</option>
                <option value="resourcepack">Resource Packs</option>
                <option value="server">Server Showcase</option>
            </select>

            <label>Description</label>
            <textarea name="description"><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>

            <label>Video Link (Optional)</label>
            <input type="url" name="video">

            <label>Thumbnail</label>
            <input type="file" name="thumbnail" accept=".jpg,.png,.gif,.webp">

            <button type="submit">Publish</button>
        </form>
    </div>
</div>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
