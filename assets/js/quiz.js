// Question bank by category
const questionBank = {
  "Naruto": [
    { question: "Who is Naruto's father?", options: ["Minato", "Kakashi", "Sasuke", "Jiraiya"], answer: "Minato" },
    { question: "What is Naruto's dream?", options: ["Become Hokage", "Defeat Sasuke", "Learn all jutsu", "Travel world"], answer: "Become Hokage" }
  ],
  "One Piece": [
    { question: "Who is the captain of the Straw Hat Pirates?", options: ["Zoro", "Luffy", "Sanji", "Nami"], answer: "Luffy" },
    { question: "What is Luffy's Devil Fruit?", options: ["Gum-Gum Fruit", "Ice Fruit", "Fire Fruit", "Sand Fruit"], answer: "Gum-Gum Fruit" }
  ],
  "Dragon Ball": [
    { question: "Who is Goku's brother?", options: ["Raditz", "Vegeta", "Piccolo", "Krillin"], answer: "Raditz" },
    { question: "What is Goku's Saiyan name?", options: ["Kakarot", "Bardock", "Broly", "Goten"], answer: "Kakarot" }
  ],
  "Attack on Titan": [
    { question: "Who is the main protagonist?", options: ["Levi", "Eren", "Mikasa", "Armin"], answer: "Eren" },
    { question: "What is inside the walls?", options: ["Titans", "Humans", "Weapons", "Nothing"], answer: "Titans" }
  ]
};

let questions = [];   // will be filled later
let currentQuestion = 0;
let score = 0;
let timeLeft = 30;

function loadQuestion() {
  if (currentQuestion < questions.length) {
    const q = questions[currentQuestion];
    document.getElementById("quiz-container").innerHTML = `
      <h3>${q.question}</h3>
      ${q.options.map(opt => 
        `<label><input type="radio" name="option" value="${opt}"> ${opt}</label><br>`
      ).join("")}
      <button onclick="submitQuiz(event)">Next</button>
    `;
  } else {
  document.getElementById("quiz-container").innerHTML = `
    <h3>Your Score: ${score}/${questions.length}</h3>
    <form id="quizForm" action="api/submit_score.php" method="POST">
      <input type="hidden" name="quiz_id" value="1">
      <input type="hidden" id="pointsInput" name="points" value="${score}">
      <button type="submit">Save Score</button>
    </form>
    <a href="leaderboard.php">Go to Leaderboard</a>
  `;
}

}

function submitQuiz(event) {
  if (event) event.preventDefault();
  const selected = document.querySelector('input[name="option"]:checked');
  if (selected && selected.value === questions[currentQuestion].answer) {
    score++;
  }
  currentQuestion++;
  if (currentQuestion < questions.length) {
    loadQuestion();
  } else {
    document.getElementById("quiz-container").innerHTML = `
      <h3>Your Score: ${score}/${questions.length}</h3>
      <a href="leaderboard.php">Go to Leaderboard</a>
    `;
  }
}

function startTimer() {
  const timer = setInterval(() => {
    timeLeft--;
    document.getElementById("time").textContent = timeLeft;
    if (timeLeft <= 0) {
      clearInterval(timer);
      submitQuiz();
    }
  }, 1000);
}

fetch("api/submit_score.php", {
  method: "POST",
  headers: { "Content-Type": "application/x-www-form-urlencoded" },
  body: "quiz_id=1&points=" + score
}).then(() => {
  window.location.href = "leaderboard.php";
});

window.onload = () => {
  // selectedCategory comes from quiz.php
  questions = questionBank[selectedCategory] || [];
  loadQuestion();
  startTimer();
};
