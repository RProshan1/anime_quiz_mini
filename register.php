<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $age = $_POST['age'] ?? null;
    $birthdate = $_POST['birthdate'] ?? null;

    if (!empty($email) && !empty($password)) {
        // Check if email already exists
        $checkQuery = "SELECT id FROM users WHERE email='$email'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            // Email already registered
            header("Location: index.php?signup=exists");
            exit();
        }

        // Hash password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $query = "INSERT INTO users (email, password, first_name, last_name, age, birthdate) 
                  VALUES ('$email', '$hashedPassword', '$first_name', '$last_name', '$age', '$birthdate')";

        if (mysqli_query($conn, $query)) {
            header("Location: index.php?signup=success");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Email and password are required!";
    }
}
?>

<html>
    <head>
        <link rel="stylesheet" href="assets/css/style.css">
        <link rel="stylesheet" href="assets/css/naruto-login.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    </head>
    <body>
<!-- Registration Form -->
<form method="POST">
    <input type="text" name="first_name" placeholder="First Name"><br><br>
    <input type="text" name="last_name" placeholder="Last Name"><br><br>
    <input type="number" name="age" placeholder="Age"><br><br>
    <input type="date" name="birthdate"><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Sign Up</button>
</form>
</body>
</html>
