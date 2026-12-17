function showResults() {
    document.getElementById("quiz-section").style.display = "none";
    document.getElementById("result-section").style.display = "block";
    progressText.textContent = "Completed";

    document.getElementById("final-score").textContent = score;
    document.getElementById("total-questions").textContent = questions.length;
    
    // Populate hidden form fields for PHP submission
    document.getElementById("hidden-score").value = score;
    document.getElementById("hidden-total").value = questions.length;
}

let currentQuestionIndex = 0;
let score = 0;

// Grab HTML elements
const progressText = document.getElementById("progress-text");
const msgType = document.getElementById("msg-type");
const msgSender = document.getElementById("msg-sender");
const msgBody = document.getElementById("msg-body");
const feedbackBox = document.getElementById("feedback-box");
const feedbackTitle = document.getElementById("feedback-title");
const feedbackText = document.getElementById("feedback-text");
const choiceButtons = document.querySelectorAll("#choice-buttons button");

// Load the current question onto the screen
function loadQuestion() {
    const q = questions[currentQuestionIndex];
    progressText.textContent = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
    msgType.textContent = q.type;
    msgSender.textContent = q.sender;
    msgBody.textContent = q.body;

    // Reset feedback box and re-enable choice buttons
    feedbackBox.style.display = "none";
    feedbackBox.className = "feedback-box";
    choiceButtons.forEach(btn => btn.disabled = false);
}

// Check the user's answer
function checkAnswer(userGuessedPhishing) {
    const q = questions[currentQuestionIndex];
    const isCorrect = (userGuessedPhishing === q.isPhishing);

    // Disable buttons so user can't change answer
    choiceButtons.forEach(btn => btn.disabled = true);

    if (isCorrect) {
        score++;
        feedbackBox.classList.add("correct");
        feedbackTitle.textContent = "✅ Spot on! Great catch.";
    } else {
        feedbackBox.classList.add("wrong");
        feedbackTitle.textContent = "❌ Oops! Look closer at the clues.";
    }

    feedbackText.textContent = q.explanation;
    feedbackBox.style.display = "block";
}

// Move to the next question or show final results
function nextQuestion() {
    currentQuestionIndex++;

    if (currentQuestionIndex < questions.length) {
        loadQuestion();
    } else {
        showResults();
    }
}

// Restart the quiz
function restartQuiz() {
    currentQuestionIndex = 0;
    score = 0;
    document.getElementById("result-section").style.display = "none";
    document.getElementById("quiz-section").style.display = "block";
    loadQuestion();
}

// Start the quiz when the page loads
loadQuestion();
