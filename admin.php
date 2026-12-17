<?php
require 'db_conn.php';

$message = "";
$edit_mode = false;
$edit_data = [
    'id' => '',
    'msg_type' => 'SMS',
    'sender' => '',
    'body' => '',
    'is_phishing' => 1,
    'explanation' => ''
];

// 1. DELETE OPERATION
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "🗑️ Question deleted successfully.";
    }
    $stmt->close();
}

// 2. LOAD DATA FOR UPDATE (When "Edit" is clicked)
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $edit_mode = true;
        $edit_data = $row;
    }
    $stmt->close();
}

// 3. CREATE & UPDATE OPERATIONS (When form is submitted)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg_type = trim($_POST['msg_type']);
    $sender = trim($_POST['sender']);
    $body = trim($_POST['body']);
    $is_phishing = (int)$_POST['is_phishing'];
    $explanation = trim($_POST['explanation']);

    if (!empty($_POST['id'])) {
        // UPDATE existing question
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE questions SET msg_type=?, sender=?, body=?, is_phishing=?, explanation=? WHERE id=?");
        $stmt->bind_param("sssisi", $msg_type, $sender, $body, $is_phishing, $explanation, $id);
        if ($stmt->execute()) {
            $message = "✅ Question updated successfully!";
        }
        $stmt->close();
    } else {
        // CREATE new question
        $stmt = $conn->prepare("INSERT INTO questions (msg_type, sender, body, is_phishing, explanation) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $msg_type, $sender, $body, $is_phishing, $explanation);
        if ($stmt->execute()) {
            $message = "✅ New question added to database!";
        }
        $stmt->close();
    }
}

// 4. READ OPERATION (Fetch all questions to display in the table)
$questions = [];
$res = $conn->query("SELECT * FROM questions ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    $questions[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhishGuard | Manage Questions (CRUD)</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Wider container for the admin table */
        .admin-container { max-width: 850px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 0.9rem; color: #334155; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem;
        }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 0.9rem; }
        .admin-table th, .admin-table td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
        .admin-table th { background-color: #f8fafc; color: #475569; }
        .badge-phish { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; }
        .badge-safe { background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; }
        .action-links a { text-decoration: none; font-weight: 600; margin-right: 8px; font-size: 0.85rem; }
        .edit-link { color: #2563eb; }
        .delete-link { color: #dc2626; }
    </style>
</head>
<body>

    <div class="quiz-container admin-container">
        <header class="quiz-header">
            <div class="logo">🛡️ PhishGuard Admin</div>
            <a href="quiz.php" class="progress-badge" style="color: white; text-decoration: none;">&larr; Back to Quiz</a>
        </header>

        <main class="quiz-body">
            <?php if ($message): ?>
                <div class="feedback-box correct" style="display: block; margin-bottom: 20px;">
                    <strong><?php echo $message; ?></strong>
                </div>
            <?php endif; ?>

            <!-- CREATE / UPDATE FORM -->
            <div class="checklist-box">
                <h3><?php echo $edit_mode ? "✏️ Edit Question #" . $edit_data['id'] : "➕ Add New Scenario"; ?></h3>
                <form method="POST" action="admin.php">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit_data['id']); ?>">

                    <div style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Channel Type</label>
                            <select name="msg_type" required>
                                <option value="SMS" <?php if ($edit_data['msg_type'] === 'SMS') echo 'selected'; ?>>SMS</option>
                                <option value="Email" <?php if ($edit_data['msg_type'] === 'Email') echo 'selected'; ?>>Email</option>
                            </select>
                        </div>

                        <div class="form-group" style="flex: 2;">
                            <label>Sender (e.g., MPESA-ALERT or email)</label>
                            <input type="text" name="sender" value="<?php echo htmlspecialchars($edit_data['sender']); ?>" required>
                        </div>

                        <div class="form-group" style="flex: 1;">
                            <label>Classification</label>
                            <select name="is_phishing" required>
                                <option value="1" <?php if ($edit_data['is_phishing'] == 1) echo 'selected'; ?>>🚨 Phishing (Scam)</option>
                                <option value="0" <?php if ($edit_data['is_phishing'] == 0) echo 'selected'; ?>>✅ Legitimate (Safe)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Message Body</label>
                        <textarea name="body" rows="3" required><?php echo htmlspecialchars($edit_data['body']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Feedback Explanation (Red flags or safety cues)</label>
                        <textarea name="explanation" rows="2" required><?php echo htmlspecialchars($edit_data['explanation']); ?></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-safe">
                            <?php echo $edit_mode ? "Update Question" : "Save Question"; ?>
                        </button>
                        <?php if ($edit_mode): ?>
                            <a href="admin.php" class="btn btn-next" style="text-align: center; text-decoration: none;">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- READ TABLE WITH EDIT & DELETE ACTIONS -->
            <h3>📚 Existing Quiz Scenarios (<?php echo count($questions); ?>)</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Sender & Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $q): ?>
                        <tr>
                            <td>#<?php echo $q['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($q['msg_type']); ?></strong></td>
                            <td>
                                <strong>From:</strong> <?php echo htmlspecialchars($q['sender']); ?><br>
                                <span style="color: #475569;"><?php echo htmlspecialchars($q['body']); ?></span>
                            </td>
                            <td>
                                <?php if ($q['is_phishing']): ?>
                                    <span class="badge-phish">Scam</span>
                                <?php else: ?>
                                    <span class="badge-safe">Safe</span>
                                <?php endif; ?>
                            </td>
                            <td class="action-links">
                                <a href="admin.php?edit=<?php echo $q['id']; ?>" class="edit-link">Edit</a>
                                <a href="admin.php?delete=<?php echo $q['id']; ?>" class="delete-link" onclick="return confirm('Delete this question?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>

</body>
</html>
