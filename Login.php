<?php
session_start();
require "Database/database.php";

$errors = [
    "username" => "",
    "password" => "",
    "general" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username === "") {
        $errors["username"] = "Username is required";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    }

    if (!array_filter($errors)) {
        // Check if the user exists
        $stmt = $conn->prepare("SELECT UserID, UserName, UserPassword, UserRole FROM User WHERE UserName = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($userID, $storedUsername, $storedPassword, $userRole);
            $stmt->fetch();

            // Verify password
            if (password_verify($password, $storedPassword)) {
                $_SESSION["UserID"] = $userID;
                $_SESSION["UserName"] = $storedUsername;
                $_SESSION["UserRole"] = $userRole;

                // Redirect based on role
                if ($userRole === "Crafter") {
                    header("Location: HomeCrafter.html");
                } else if ($userRole === "Admin") {
                    header("Location: HomeAdmin.php");
                }
                exit();
            } else {
                $errors["general"] = "Incorrect password";
            }
        } else {
            $errors["general"] = "Username does not exist";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="RegLog.css">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeGuest.html">Home</a></li>
        <li><a href="BrowseGuest.html">Browse Posts</a></li>
        <li><a href="Login.php" class="active">Login</a></li>
        <li><a href="Register.php">Register</a></li>
    </ul>
</nav>

<div class="Container">
    <div class="Card">
        <h2>Login</h2>

        <?php if ($errors["general"]): ?>
            <p style="color:red;text-align:center;">
                <?= htmlspecialchars($errors["general"]) ?>
            </p>
        <?php endif; ?>

        <form method="POST" novalidate>

            <label>Username</label>
            <input type="text" name="username">
            <small style="color:red"><?= $errors["username"] ?></small>

            <label>Password</label>
            <input type="password" name="password">
            <small style="color:red"><?= $errors["password"] ?></small>

            <button type="submit">Login</button>

            <p>Don't have an account? <a href="Register.php">Register Here</a></p>
        </form>
    </div>
</div>

</body>
</html>
