<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get recent entries (limit to 10)
$sql = "SELECT id, title, content, mood, created_at, updated_at FROM journals WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$recent_entries = [];
while ($row = $result->fetch_assoc()) {
    $recent_entries[] = $row;
}
$stmt->close();

// Get total entries count
$count_sql = "SELECT COUNT(*) as total FROM journals WHERE user_id = ?";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$count_data = $count_result->fetch_assoc();
$total_entries = $count_data['total'];
$count_stmt->close();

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
    <title>Home - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <h1>Digital Diary</h1>
                <p>Welcome, <strong><?php echo htmlspecialchars($username); ?></strong></p>
            </div>
            <div class="header-right">
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </header>
        
        <div class="dashboard-content">
            <!-- Quick Action Buttons -->
            <section class="quick-actions">
                <a href="new_entry.php" class="action-btn action-btn-primary">
                    <span class="btn-icon">✏️</span>
                    <span class="btn-text">New Entry</span>
                </a>
                <a href="search_entries.php" class="action-btn action-btn-secondary">
                    <span class="btn-icon">🔍</span>
                    <span class="btn-text">Search</span>
                </a>
            </section>
            
            <!-- Recent Entries Section -->
            <section class="recent-entries-section">
                <div class="section-header">
                    <h2>Recent Entries</h2>
                    <span class="entry-count"><?php echo $total_entries; ?> total</span>
                </div>
                
                <?php if (count($recent_entries) > 0): ?>
                    <div class="entries-list">
                        <?php foreach ($recent_entries as $entry): ?>
                            <div class="entry-card">
                                <div class="entry-header">
                                    <div class="entry-title-mood">
                                        <h3><?php echo htmlspecialchars($entry['title']); ?></h3>
                                        <?php if (!empty($entry['mood']) && isset($mood_emojis[$entry['mood']])): ?>
                                            <span class="mood-badge"><?php echo $mood_emojis[$entry['mood']]; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="entry-actions">
                                        <a href="view_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-small btn-info">View</a>
                                        <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-small btn-warning">Edit</a>
                                        <button type="button" class="btn btn-small btn-danger" onclick="confirmDelete(<?php echo $entry['id']; ?>)">Delete</button>
                                    </div>
                                </div>
                                <div class="entry-content">
                                    <p><?php echo substr(htmlspecialchars($entry['content']), 0, 150) . (strlen($entry['content']) > 150 ? '...' : ''); ?></p>
                                </div>
                                <div class="entry-footer">
                                    <span class="entry-date"><?php echo date('F j, Y \a\t g:i A', strtotime($entry['created_at'])); ?></span>
                                    <?php if ($entry['updated_at'] != $entry['created_at']): ?>
                                        <span class="entry-updated">(Updated: <?php echo date('M j, Y', strtotime($entry['updated_at'])); ?>)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if ($total_entries > 10): ?>
                        <div class="view-all-section">
                            <a href="all_entries.php" class="btn btn-primary">View All Entries (<?php echo $total_entries; ?>)</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📝</div>
                        <p>No entries yet. Start writing your first journal entry!</p>
                        <a href="new_entry.php" class="btn btn-primary">Create First Entry</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete this entry? This action cannot be undone.</p>
            <form method="POST" action="delete_entry.php" class="modal-buttons">
                <input type="hidden" id="deleteId" name="entry_id" value="">
                <button type="submit" name="delete_entry" class="btn btn-secondary">Delete</button>
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
    function confirmDelete(entryId) {
        document.getElementById('deleteId').value = entryId;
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
