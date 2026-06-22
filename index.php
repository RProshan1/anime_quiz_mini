<?php
if (isset($_GET['signup'])) {
    if ($_GET['signup'] === 'success') {
        echo "<p style='color:green;'>Signup successful! Please log in.</p>";
    } elseif ($_GET['signup'] === 'exists') {
        echo "<p style='color:red;'>This email is already registered. Please log in.</p>";
    }
}
?>


<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            // ✅ Verify hashed password
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email']   = $row['email'];
                header("Location: lobby.php");
                exit();
            } else {
                echo "Invalid login!";
            }
        } else {
            echo "Invalid login!";
        }
    }
}
?>



<!DOCTYPE html>
<html>
<head>
  <title>Anime Quiz Login</title>
  <link rel="stylesheet" href="assets/css/naruto-login.css">
  <link href="https://fonts.googleapis.com/css2?family=Bangers&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body style="background:url('assets/images/naruto-bg.jpg') no-repeat center center fixed; background-size:cover;">
  <div class="container">
    <div class=" login-box">
      <h1 class="title">ANIME QUIZ</h1>
      <p class="subtitle">Login to continue</p>

      <?php if(isset($_GET['error'])): ?>
        <div class="error">Invalid login!</div>
      <?php endif; ?>
        <form method="POST" autocomplete="off">
  <input type="email" name="email" placeholder="Email" value="">
  <input type="password" name="password" placeholder="Password" value="">
  <button type="submit">Login</button>
</form>


  <p class="register">Not registered? <a href="register.php">Sign up here</a></p>
    </div>
  </div>
</body>
</html>
