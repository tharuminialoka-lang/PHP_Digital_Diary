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
$sql = "SELECT id, title, content, mood, created_at, updated_at FROM journals WHERE id = ? AND user_id = ?";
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

// Mood emojis
$mood_emojis = [
    'happy' => '😊',
    'sad' => '😢',
    'angry' => '😡',
    'excited' => '🤩',
    'neutral' => '😐',
    'tired' => '😴'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($entry['title']); ?> - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="view-entry-container">
        <header class="entry-view-header">
            <a href="dashboard.php" class="btn btn-secondary-back">← Back to Dashboard</a>
        </header>
        
        <div class="entry-view-content">
            <div class="entry-view-header-info">
                <div class="entry-title-section">
                    <h1><?php echo htmlspecialchars($entry['title']); ?></h1>
                    <?php if (!empty($entry['mood']) && isset($mood_emojis[$entry['mood']])): ?>
                        <span class="mood-display"><?php echo $mood_emojis[$entry['mood']]; ?> <?php echo ucfirst($entry['mood']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="entry-meta">
                    <p><strong>Created:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($entry['created_at'])); ?></p>
                    <?php if ($entry['updated_at'] != $entry['created_at']): ?>
                        <p><strong>Updated:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($entry['updated_at'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="entry-body">
                <?php echo nl2br(htmlspecialchars($entry['content'])); ?>
            </div>
            
            <div class="entry-actions-section">
                <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-primary">Edit Entry</a>
                <button type="button" class="btn btn-secondary" onclick="confirmDelete(<?php echo $entry['id']; ?>)">Delete Entry</button>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete this entry? This action cannot be undone.</p>
            <form method="POST" class="modal-buttons">
                <input type="hidden" id="deleteId" name="entry_id" value="<?php echo $entry['id']; ?>">
                <button type="submit" name="delete_entry" class="btn btn-secondary">Delete</button>
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
    function confirmDelete(entryId) {
        document.getElementById('deleteModal').style.display = 'flex';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
    </script>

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

<?php
// Handle Delete from this page
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_entry'])) {
    $del_entry_id = intval($_POST['entry_id']);
    
    // Verify ownership
    $verify_sql = "SELECT user_id FROM journals WHERE id = ?";
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("i", $del_entry_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows > 0) {
        $verify_entry = $verify_result->fetch_assoc();
        if ($verify_entry['user_id'] == $user_id) {
            $delete_sql = "DELETE FROM journals WHERE id = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("i", $del_entry_id);
            
            if ($delete_stmt->execute()) {
                header("Location: dashboard.php?success=Entry deleted successfully");
                exit;
            }
            $delete_stmt->close();
        }
    }
    $verify_stmt->close();
}
?>
