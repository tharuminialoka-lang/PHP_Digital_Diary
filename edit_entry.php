<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$entry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get entry
$sql = "SELECT id, title, content, mood FROM journals WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $entry_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit;
}

$entry = $result->fetch_assoc();
$stmt->close();

$error = '';
$success = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_entry'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $mood = trim($_POST['mood']);
    
    if (empty($title) || empty($content)) {
        $error = "Title and content are required!";
    } else {
        $update_sql = "UPDATE journals SET title = ?, content = ?, mood = ? WHERE id = ? AND user_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssii", $title, $content, $mood, $entry_id, $user_id);
        
        if ($update_stmt->execute()) {
            $success = "Entry updated successfully!";
            $entry['title'] = $title;
            $entry['content'] = $content;
            $entry['mood'] = $mood;
        } else {
            $error = "Error updating entry!";
        }
        $update_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Entry - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="edit-entry-container">
        <header class="entry-edit-header">
            <a href="view_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-secondary-back">← Back to Entry</a>
        </header>
        
        <div class="entry-edit-content">
            <div class="entry-edit-header-info">
                <h2>Edit Entry</h2>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="entry-form">
                <div class="form-group">
                    <label for="title">Entry Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($entry['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Entry Content</label>
                    <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($entry['content']); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="mood">How are you feeling?</label>
                        <select id="mood" name="mood">
                            <option value="">Select mood...</option>
                            <option value="happy" <?php echo $entry['mood'] == 'happy' ? 'selected' : ''; ?>>😊 Happy</option>
                            <option value="sad" <?php echo $entry['mood'] == 'sad' ? 'selected' : ''; ?>>😢 Sad</option>
                            <option value="angry" <?php echo $entry['mood'] == 'angry' ? 'selected' : ''; ?>>😡 Angry</option>
                            <option value="excited" <?php echo $entry['mood'] == 'excited' ? 'selected' : ''; ?>>🤩 Excited</option>
                            <option value="neutral" <?php echo $entry['mood'] == 'neutral' ? 'selected' : ''; ?>>😐 Neutral</option>
                            <option value="tired" <?php echo $entry['mood'] == 'tired' ? 'selected' : ''; ?>>😴 Tired</option>
                        </select>
                    </div>
                </div>
                
                <div class="entry-actions-section">
                    <button type="submit" name="update_entry" class="btn btn-primary">Save Changes</button>
                    <a href="view_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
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
