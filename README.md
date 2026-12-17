# 🛡️ PhishGuard: Interactive Phishing-Awareness Web Application

**PhishGuard** is a web-based cybersecurity training application designed to help everyday internet users, students, and small business staff recognize and avoid online fraud. Through realistic simulations of mobile money (e.g., M-Pesa), banking SMS scams, and deceptive emails, users can safely practice spotting digital red flags before falling victim to credential theft or financial loss.

---

## ✨ Key Features

* **Welcome & Overview (`index.php`):** Introduces users to the platform's purpose and guides them into the interactive training module.
* **Interactive Scam Detection Quiz (`quiz.php`):** Dynamically loads realistic SMS and email scenarios from a MySQL database, challenging users to classify each message as **Legitimate (Safe)** or **Phishing (Scam)**.
* **Instant Red-Flag Feedback:** Immediately explains *why* a message is safe or fraudulent (highlighting suspicious domains, fake sender IDs, false urgency, and PIN requests) right after each guess.
* **Live Top 5 Leaderboard:** Saves player names and scores to the database (`INSERT`) and ranks top performers in real time (`SELECT ... ORDER BY`).
* **Quick-Reference Safety Checklist:** Provides actionable security tips on the results screen for everyday reference.
* **Full CRUD Scenario Manager (`admin.php`):** Allows administrators or instructors to **Create**, **Read**, **Update**, and **Delete** quiz questions directly through the browser.

---

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, Vanilla JavaScript
* **Backend:** PHP (MySQLi)
* **Database:** MySQL
* **Local Server Environment:** XAMPP (Apache & MySQL)

---

## 📁 Project Structure

```text
PhishGuard/
├── index.php       # Landing / welcome page
├── quiz.php        # Main quiz interface, score submission, leaderboard & checklist
├── admin.php       # Admin dashboard for full CRUD operations on quiz scenarios
├── db_conn.php     # MySQL database connection script
├── script.js       # Client-side quiz state, answer validation & DOM manipulation
├── style.css       # Responsive styling across all pages
└── README.md       # Project documentation
```

---

## 🗄️ Database Setup (XAMPP / phpMyAdmin)

1. Start **Apache** and **MySQL** in the **XAMPP Control Panel**.
2. Open your browser and navigate to `http://localhost/phpmyadmin`.
3. Open the **SQL** tab and run the following script to create the `phishguard` database and its two tables (`questions` and `results`):

```sql
CREATE DATABASE IF NOT EXISTS phishguard;
USE phishguard;

-- Table 1: Stores SMS and Email quiz scenarios
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    msg_type VARCHAR(20) NOT NULL,
    sender VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    is_phishing TINYINT(1) NOT NULL,
    explanation TEXT NOT NULL
);

-- Table 2: Stores player attempts and leaderboard scores
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    date_taken TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🚀 Installation & Running Locally

1. Copy the **`PhishGuard`** project folder into your XAMPP `htdocs` directory:
   ```text
   C:\xampp\htdocs\PhishGuard\
   ```
2. Verify that `db_conn.php` matches your local MySQL credentials (default XAMPP settings):
   ```php
   \$host = "localhost";
   \$user = "root";
   \$pass = "";
   \$dbname = "phishguard";
   ```
3. Open your browser and visit:
   * **Welcome Page:** `http://localhost/PhishGuard/`
   * **Quiz Interface:** `http://localhost/PhishGuard/quiz.php`
   * **Admin CRUD Panel:** `http://localhost/PhishGuard/admin.php`

---

## 🤖 AI Usage Declaration

In accordance with academic integrity guidelines, AI tools were used strictly to generate realistic sample phishing and legitimate message scenarios for the quiz database and to assist with code debugging.
