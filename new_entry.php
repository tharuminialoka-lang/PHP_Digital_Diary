<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle Add Entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_entry'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $mood = trim($_POST['mood']);
    
    if (empty($title) || empty($content)) {
        $error = "Title and content are required!";
    } else {
        $sql = "INSERT INTO journals (user_id, title, content, mood) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $user_id, $title, $content, $mood);
        
        if ($stmt->execute()) {
            $success = "Entry created successfully! Redirecting...";
            header("refresh:2;url=home.php");
        } else {
            $error = "Error adding entry: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Entry - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="new-entry-container">
        <header class="entry-header-bar">
            <a href="home.php" class="btn btn-secondary-back">← Back to Home</a>
        </header>
        
        <div class="new-entry-content">
            <div class="entry-form-wrapper">
                <h2>Create New Entry</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" class="entry-form">
                    <div class="form-group">
                        <label for="title">Entry Title *</label>
                        <input type="text" id="title" name="title" placeholder="Give your entry a title..." required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Your Thoughts *</label>
                        <textarea id="content" name="content" rows="10" placeholder="Write your thoughts, feelings, and experiences..." required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="mood">How are you feeling?</label>
                            <select id="mood" name="mood">
                                <option value="">Select a mood...</option>
                                <option value="happy">😊 Happy</option>
                                <option value="sad">😢 Sad</option>
                                <option value="angry">😡 Angry</option>
                                <option value="excited">🤩 Excited</option>
                                <option value="neutral">😐 Neutral</option>
                                <option value="tired">😴 Tired</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" name="add_entry" class="btn btn-primary">Save Entry</button>
                        <a href="home.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>📔 Digital Diary</h3>
                <p>Your personal space to capture and cherish your daily moments.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="new_entry.php">New Entry</a></li>
                    <li><a href="search_entries.php">Search</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Account</h4>
                <ul>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Digital Diary. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
