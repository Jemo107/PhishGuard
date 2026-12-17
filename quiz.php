<?php
require 'db_conn.php';

// 1. SAVE SCORE WHEN FORM IS SUBMITTED
$score_saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['player_name'])) {
    $player_name = trim($_POST['player_name']);
    $score = (int)$_POST['score'];
    $total_questions = (int)$_POST['total_questions'];

    if (!empty($player_name)) {
        $stmt = $conn->prepare("INSERT INTO results (player_name, score, total_questions) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $player_name, $score, $total_questions);
        $stmt->execute();
        $stmt->close();
        $score_saved = true;
    }
}

// 2. FETCH QUESTIONS FROM DATABASE
$questions = [];
$q_result = $conn->query("SELECT msg_type, sender, body, is_phishing, explanation FROM questions");
while ($row = $q_result->fetch_assoc()) {
    $questions[] = [
        "type" => $row['msg_type'],
        "sender" => $row['sender'],
        "body" => $row['body'],
        "isPhishing" => (bool)$row['is_phishing'], // Convert 1/0 to true/false for JS
        "explanation" => $row['explanation']
    ];
}

// 3. FETCH TOP 5 LEADERBOARD
$leaderboard = [];
$lb_result = $conn->query("SELECT player_name, score, total_questions, date_taken FROM results ORDER BY score DESC, date_taken ASC LIMIT 5");
while ($row = $lb_result->fetch_assoc()) {
    $leaderboard[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhishGuard | Interactive Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="quiz-container">
        <!-- Header & Progress -->
        <header class="quiz-header">
    <a href="index.php" class="logo" style="color: white; text-decoration: none;">🛡️ PhishGuard</a>
    <div>
        <a href="admin.php" style="color: #93c5fd; font-size: 0.85rem; margin-right: 12px; text-decoration: none;">⚙️ Manage Quiz</a>
        <span class="progress-badge" id="progress-text">Question 1 of <?php echo count($questions); ?></span>
    </div>
</header>

        <!-- Quiz Section -->
        <main class="quiz-body" id="quiz-section" <?php if ($score_saved) echo 'style="display:none;"'; ?>>
            <p class="instruction">Inspect the message below. Is it safe or a scam?</p>
            
            <div class="message-box">
                <div class="message-meta">
                    <span class="msg-type" id="msg-type">SMS</span>
                    <span class="sender">From: <strong id="msg-sender">Loading...</strong></span>
                </div>
                <p class="message-text" id="msg-body">Loading message...</p>
            </div>

            <!-- Answer Buttons -->
            <div class="button-group" id="choice-buttons">
                <button type="button" class="btn btn-safe" onclick="checkAnswer(false)">✅ Legitimate (Safe)</button>
                <button type="button" class="btn btn-phish" onclick="checkAnswer(true)">🚨 Phishing (Scam)</button>
            </div>

            <!-- Instant Feedback Box -->
            <div class="feedback-box" id="feedback-box">
                <h3 id="feedback-title"></h3>
                <p id="feedback-text"></p>
                <button type="button" class="btn btn-next" onclick="nextQuestion()">Next Question &rarr;</button>
            </div>
        </main>

        <!-- Final Score, Leaderboard & Safety Checklist Section -->
        <section class="quiz-body" id="result-section" <?php if (!$score_saved) echo 'style="display:none;"'; ?>>
            <?php if ($score_saved): ?>
                <div class="feedback-box correct" style="display:block; margin-bottom: 18px;">
                    <h3>🎉 Score Saved to Leaderboard!</h3>
                </div>
            <?php else: ?>
                <h2>Quiz Complete!</h2>
                <p class="score-display">You scored <strong id="final-score">0</strong> out of <strong id="total-questions">0</strong></p>

                <!-- Save Score Form -->
                <form method="POST" action="quiz.php" class="save-form">
                    <input type="text" name="player_name" placeholder="Enter your name to rank..." required maxlength="50">
                    <input type="hidden" name="score" id="hidden-score" value="0">
                    <input type="hidden" name="total_questions" id="hidden-total" value="0">
                    <button type="submit" class="btn btn-safe">Save Score</button>
                </form>
            <?php endif; ?>

            <!-- Top 5 Leaderboard -->
            <div class="checklist-box">
                <h3>🏆 Top 5 Leaderboard</h3>
                <?php if (count($leaderboard) > 0): ?>
                    <table class="leaderboard-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Player</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leaderboard as $index => $entry): ?>
                                <tr>
                                    <td>#<?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($entry['player_name']); ?></td>
                                    <td><strong><?php echo $entry['score'] . "/" . $entry['total_questions']; ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="font-size: 0.9rem; color: #64748b;">No scores yet. Be the first on the board!</p>
                <?php endif; ?>
            </div>

            <!-- Quick-Reference Safety Checklist -->
            <div class="checklist-box">
                <h3>📋 Quick-Reference Safety Checklist</h3>
                <ul>
                    <li><strong>Check the Sender:</strong> Official mobile money (e.g., MPESA) and banks use verified sender IDs, not random mobile numbers.</li>
                    <li><strong>Inspect Links:</strong> Never click shortened or strange links (like <code>.xyz</code> or misspelled domains) to "claim" money.</li>
                    <li><strong>Beware of Urgency:</strong> Scammers use panic ("Account suspended in 2 hours") to rush your judgment.</li>
                    <li><strong>Protect Your PIN:</strong> Legitimate customer support will never ask for your PIN, OTP, or password.</li>
                </ul>
            </div>

            <button type="button" class="btn btn-next" onclick="window.location.href='quiz.php'">🔄 Play Again</button>
        </section>
    </div>

    <!-- Pass PHP Database Questions to JavaScript -->
    <script>
        const questions = <?php echo json_encode($questions); ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>
