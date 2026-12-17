<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to PhishGuard | Phishing Awareness Training</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-title {
            font-size: 1.5rem;
            color: #0f172a;
            margin-bottom: 12px;
        }
        .hero-desc {
            color: #475569;
            line-height: 1.6;
            font-size: 0.98rem;
            margin-bottom: 20px;
        }
        .feature-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
        }
        .feature-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #3b82f6;
            padding: 12px 15px;
            border-radius: 6px;
        }
        .feature-item strong {
            color: #0f172a;
            display: block;
            margin-bottom: 3px;
        }
        .feature-item span {
            color: #64748b;
            font-size: 0.9rem;
        }
        .start-btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            font-size: 1.05rem;
        }
    </style>
</head>
<body>

    <div class="quiz-container">
        <!-- Header -->
        <header class="quiz-header">
            <div class="logo">🛡️ PhishGuard</div>
            <a href="admin.php" style="color: #93c5fd; font-size: 0.85rem; text-decoration: none;">⚙️ Manage Quiz</a>
        </header>

        <!-- Welcome Body -->
        <main class="quiz-body">
            <h1 class="hero-title">Spot the Scam Before It's Too Late</h1>
            <p class="hero-desc">
                <strong>PhishGuard</strong> is an interactive cybersecurity awareness tool designed to help everyday internet users, students, and small business staff recognize deceptive emails and fake mobile money or banking SMS scams.
            </p>

            <!-- How It Works -->
            <div class="feature-grid">
                <div class="feature-item">
                    <strong>🔍 Practice With Real-World Scenarios</strong>
                    <span>Inspect realistic SMS and email messages to decide whether they are legitimate or phishing attempts.</span>
                </div>
                <div class="feature-item">
                    <strong>💡 Get Instant Red-Flag Feedback</strong>
                    <span>Learn the exact warning signs—like suspicious links, fake sender IDs, and false urgency—after every answer.</span>
                </div>
                <div class="feature-item">
                    <strong>🏆 Rank on the Leaderboard</strong>
                    <span>Test your digital safety skills, review a quick-reference checklist, and save your score to the Top 5 board.</span>
                </div>
            </div>

            <!-- Action Button -->
            <a href="quiz.php" class="btn btn-safe start-btn">🚀 Start Interactive Quiz &rarr;</a>
        </main>
    </div>

</body>
</html>
