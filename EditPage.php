<?php
session_start();
require "Database/database.php";

$reportID = $_GET["report"] ?? null;
if (!$reportID) {
    header("Location: ManageReport.php");
    exit;
}

$sql = "
    SELECT
        r.ReportID,
        r.Reason,
        r.ReportDate,
        p.PostID,
        p.Title,
        p.Description,
        u.UserName AS Reporter
    FROM Report r
    JOIN Post p ON r.PostID = p.PostID
    JOIN User u ON r.UserID = u.UserID
    WHERE r.ReportID = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $reportID);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: ManageReport.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {
    $title = trim($_POST["title"]);
    $desc  = trim($_POST["description"]);

    if ($title === "") {
        $message = "Post title cannot be empty.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE Post SET Title = ?, Description = ? WHERE PostID = ?"
        );
        $stmt->bind_param("sss", $title, $desc, $data["PostID"]);
        $stmt->execute();

        $message = "Post updated successfully.";
        $data["Title"] = $title;
        $data["Description"] = $desc;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {

    $postID = $data["PostID"];

    $conn->query("DELETE FROM Comment WHERE PostID = '$postID'");
    $conn->query("DELETE FROM `Like` WHERE PostID = '$postID'");
    $conn->query("DELETE FROM Report WHERE PostID = '$postID'");
    $conn->query("DELETE FROM Post WHERE PostID = '$postID'");

    header("Location: ManageReport.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Review Reported Post</title>
    <link rel="stylesheet" href="EditPage.css">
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

<main class="manage-report-section">
    <h2 class="manage-title">REVIEW REPORTED POST</h2>

    <?php if ($message): ?>
        <p style="color:green;text-align:center">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <div class="report-card">

        <div class="report-info">
            <p><strong>Reporter:</strong> <?= htmlspecialchars($data["Reporter"]) ?></p>
            <p><strong>Reported At:</strong> <?= htmlspecialchars($data["ReportDate"]) ?></p>
        </div>

        <div class="reason-box">
            <h3>Report Reason</h3>
            <p><?= htmlspecialchars($data["Reason"]) ?></p>
        </div>

        <form method="POST" class="edit-form">
            <label>Post Title</label>
            <input type="text" name="title"
                   value="<?= htmlspecialchars($data["Title"]) ?>" required>

            <label>Description</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($data["Description"]) ?></textarea>

            <div class="btn-group">
                <button type="submit" name="edit" class="edit-btn">
                    Save Changes
                </button>

                <button type="submit" name="delete"
                        onclick="return confirm('Are you sure you want to delete this post?')"
                        class="delete-btn">
                    Delete Post
                </button>

                <a href="ManageReport.php" class="back-btn">
                    Back
                </a>
            </div>
        </form>

    </div>
</main>

<footer>
    © 2025 VinCraft Community. All rights reserved.
</footer>

</body>
</html>
