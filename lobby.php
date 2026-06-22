<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Anime Quiz Lobby</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/naruto-lobby.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container">
    <div class="text-center lobby-container">
      <h1 class="lobby-title">
      <img src="assets/icons/shuriken.png" class="title-icon"> 
      Anime Quiz Lobby 
      <img src="assets/icons/kunai.png" class="title-icon">
    </h1>

  <p>Hello, <?php echo $_SESSION['email']; ?>! Choose your quiz mode:</p>

  <div class="container text-center">
  <h2>Choose Category</h2>
  <div class="categories">
    <button class="category-btn" onclick="selectCategory('Naruto')">Naruto</button>
    <button class="category-btn" onclick="selectCategory('One Piece')">One Piece</button>
    <button class="category-btn" onclick="selectCategory('Dragon Ball')">Dragon Ball</button>
    <button class="category-btn" onclick="selectCategory('Attack on Titan')">Attack on Titan</button>
  </div>

  <h2>Select Mode</h2>
  <div class="modes">
    <button class="mode-btn" onclick="selectMode('Singleplayer')">Singleplayer</button>
    <button class="mode-btn" onclick="selectMode('Multiplayer')">Multiplayer</button>
  </div>

  <div class="start-section">
    <button id="start-btn" onclick="startQuiz()" disabled>Start Quiz</button>
  </div>
</div>

<script>
  let chosenCategory = null;
  let chosenMode = null;

  function selectCategory(cat) {
    chosenCategory = cat;
    checkReady();
  }

  function selectMode(mode) {
    chosenMode = mode;
    checkReady();
  }

  function checkReady() {
    if (chosenCategory && chosenMode) {
      document.getElementById("start-btn").disabled = false;
    }
  }

  function startQuiz() {
    // Redirect with both category and mode
    window.location.href = "quiz.php?category=" + encodeURIComponent(chosenCategory) + "&mode=" + encodeURIComponent(chosenMode);
  }
</script>


  <div class="nav-links">
    <a href="leaderboard.php">View Leaderboard</a> <br>
    <a href="index.php">Back</a>
</div>
    </div>
  </div>
</body>
</html>

<!--<script>
  function startQuiz(category) {
    // Redirect to quiz.php with category parameter
    window.location.href = "quiz.php?category=" + encodeURIComponent(category);
  }
</script>-->
