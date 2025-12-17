<?php
session_start();
require "Database/database.php";

$errors = [
    "username" => "",
    "email" => "",
    "password" => "",
    "confirm" => "",
    "general" => ""
];

$username = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm  = $_POST["confirmPassword"];

    // Validation for username, email, password, and confirm password
    if ($username === "") {
        $errors["username"] = "Username is required";
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $errors["username"] = "Username must be 3–30 characters";
    }

    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 5 || strlen($password) > 90) {
        $errors["password"] = "Password must be 5–90 characters";
    }

    if ($confirm === "") {
        $errors["confirm"] = "Confirm password is required";
    } elseif ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match";
    }

    if (!array_filter($errors)) {

        // Check if the username or email already exists
        $check = $conn->prepare(
            "SELECT UserID FROM User WHERE UserName = ? OR UserEmail = ?"
        );
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors["general"] = "Username or email already exists";
        } else {

            // Generate a unique user ID
            do {
                $randomNum = random_int(0, 99999);
                $newUserID = "U" . str_pad($randomNum, 5, "0", STR_PAD_LEFT);

                // Check if the user ID is unique
                $checkID = $conn->prepare(
                    "SELECT UserID FROM User WHERE UserID = ?"
                );
                $checkID->bind_param("s", $newUserID);
                $checkID->execute();
                $checkID->store_result();

            } while ($checkID->num_rows > 0);

            // Determine the user role based on the email domain
            $role = str_ends_with($email, ".vin") ? "Admin" : "Crafter";

            // Hash the password before storing it
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $insert = $conn->prepare(
                "INSERT INTO User (UserID, UserName, UserEmail, UserPassword, UserRole)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "sssss",
                $newUserID,
                $username,
                $email,
                $hashedPassword,
                $role
            );

            if ($insert->execute()) {
                echo "<script>
                    alert('Registration successful!');
                    setTimeout(() => {
                        window.location.href = 'Login.php';  // Redirect to Login after successful registration
                    }, 2000);
                </script>";
                exit;
            } else {
                $errors["general"] = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="RegLog.css">
    <link href="https://fonts.googleapis.com/css?family=League+Spartan" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <h1>VinCraft Community</h1>
    <ul>
        <li><a href="HomeGuest.html">Home</a></li>
        <li><a href="BrowseGuest.html">Browse Posts</a></li>
        <li><a href="Login.php">Login</a></li>
        <li><a href="Register.php">Register</a></li>
    </ul>
</nav>

<div class="Container">
    <div class="Card">
        <h2>Create Account</h2>

        <?php if ($errors["general"]): ?>
            <p style="color:red;text-align:center;">
                <?= htmlspecialchars($errors["general"]) ?>
            </p>
        <?php endif; ?>

        <form method="POST" novalidate>

            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
            <small style="color:red"><?= $errors["username"] ?></small>

            <label>Email</label>
            <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
            <small style="color:red"><?= $errors["email"] ?></small>

            <label>Password</label>
            <input type="password" name="password">
            <small style="color:red"><?= $errors["password"] ?></small>

            <label>Confirm Password</label>
            <input type="password" name="confirmPassword">
            <small style="color:red"><?= $errors["confirm"] ?></small>

            <button type="submit">Register</button>

            <p>Already have an account? <a href="Login.php">Login Here</a></p>
        </form>
    </div>
</div>

</body>
</html>
