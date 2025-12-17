<?php
session_start();
require "Database/database.php";

$sql = "
    SELECT
        r.ReportID,
        u.UserName AS Reporter,
        p.Title AS PostTitle,
        r.Reason,
        r.ReportDate,
        p.PostID
    FROM Report r
    JOIN User u ON r.UserID = u.UserID
    JOIN Post p ON r.PostID = p.PostID
    ORDER BY r.ReportDate DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Reports</title>
    <link rel="stylesheet" href="ManageReport.css">
</head>
<body>

<h2 style="text-align:center">MANAGE REPORTS</h2>

<?php if ($result->num_rows === 0): ?>
    <p style="text-align:center;color:gray">No reports found.</p>
<?php else: ?>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>Reporter</th>
        <th>Post Title</th>
        <th>Reported At</th>
        <th>Actions</th>
    </tr>

    <?php while ($r = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($r["Reporter"]) ?></td>
        <td><?= htmlspecialchars($r["PostTitle"]) ?></td>
        <td><?= $r["ReportDate"] ?></td>
        <td>
            <a href="#" onclick="alert('<?= addslashes($r['Reason']) ?>')">
                Reason
            </a>
            |
            <a href="EditPage.php?report=<?= $r["ReportID"] ?>">
                Manage Post
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php endif; ?>

</body>
</html>
