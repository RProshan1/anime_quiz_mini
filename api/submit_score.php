<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include(__DIR__ . "/../db.php");

if (!isset($_SESSION['user_id'])) {
    die("Not logged in!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $quizId = $_POST['quiz_id'];   // must exist in quizzes table
    $points = $_POST['points'];
    //$points = 0;

    $query = "INSERT INTO scores (user_id, quiz_id, points, timestamp)
              VALUES ('$userId', '$quizId', '$points', NOW())";
    if (!mysqli_query($conn, $query)) {
        die("Error saving score: " . mysqli_error($conn));
    }

   header("Location: ../leaderboard.php"); 
   exit();

}
?>
