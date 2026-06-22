<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// --- Top 10 players by latest score ---
$query = "
SELECT u.first_name, u.last_name, s.points, s.timestamp
FROM scores s
JOIN users u ON s.user_id = u.id
WHERE s.id IN (
    SELECT MAX(id) FROM scores GROUP BY user_id
)
ORDER BY s.points DESC
LIMIT 10
";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Leaderboard query failed: " . mysqli_error($conn));
}

// --- Current user's latest score ---
$userId = $_SESSION['user_id'];

// Get user details
$userQuery = "SELECT first_name, last_name FROM users WHERE id='$userId'";
$userResult = mysqli_query($conn, $userQuery);
$user = $userResult && mysqli_num_rows($userResult) > 0 ? mysqli_fetch_assoc($userResult) : null;

$latestQuery = "SELECT points, timestamp 
                FROM scores 
                WHERE user_id='$userId' 
                ORDER BY timestamp DESC 
                LIMIT 1";
$latestResult = mysqli_query($conn, $latestQuery);
$latestRow = $latestResult && mysqli_num_rows($latestResult) > 0 ? mysqli_fetch_assoc($latestResult) : null;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Leaderboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/naruto-leaderboard.css">
</head>
<body>
  <div class="container text-center">
    <h2>🏆 Top Players Leaderboard</h2>
    <table class="leaderboard-table">
      <tr>
        <th>Rank</th>
        <th>Name</th>
        <th>Score</th>
        <th>Played At</th>
      </tr>
      <?php
      $rank = 1;
      while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$rank}</td>
                  <td>{$row['first_name']} {$row['last_name']}</td>
                  <td>{$row['points']}</td>
                  <td>{$row['timestamp']}</td>
                </tr>";
          $rank++;
      }
      ?>
    </table>

    <hr>
    <h3>Your Latest Score</h3>
    <?php
    if ($latestRow && $user) {
        echo "<p>{$user['first_name']} {$user['last_name']} — {$latestRow['points']} points (played at {$latestRow['timestamp']})</p>";
    } else {
        echo "<p>You haven’t played yet!</p>";
    }
    ?>
    <a href="lobby.php" class="btn">Play Again</a>
  </div>
</body>
</html>
