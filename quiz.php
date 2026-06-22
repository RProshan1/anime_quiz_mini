<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
$category = isset($_GET['category']) ? $_GET['category'] : "General";
$mode = isset($_GET['mode']) ? $_GET['mode'] : "Singleplayer";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Anime Quiz - <?php echo htmlspecialchars($category); ?> (<?php echo htmlspecialchars($mode); ?>)</title>
  <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/naruto-quiz.css">
</head>
<body>
  <div class="container text-center">
    <h2><?php echo htmlspecialchars($category); ?> Quiz (<?php echo htmlspecialchars($mode); ?>)</h2>
    <div id="quiz-container"></div>
    <div id="timer">Time left: <span id="time">30</span> seconds</div>

    <script>
      const selectedCategory = "<?php echo $category; ?>";
      const selectedMode = "<?php echo $mode; ?>";
    </script>
    <script src="assets/js/quiz.js"></script>
  </div>
</body>
</html>

<?php
// Example: calculate score based on answers
// Replace with your own scoring logic
$calculatedScore = isset($_POST['score']) ? $_POST['score'] : 0;

$quizId = 1; // or dynamic quiz ID if you have multiple quizzes
?>

<form id="quizForm" action="api/submit_score.php" method="POST">
    <input type="hidden" name="quiz_id" value="1">
    <input type="hidden" id="pointsInput" name="points" value="0">
    <button type="submit">Submit Score</button>
</form>

