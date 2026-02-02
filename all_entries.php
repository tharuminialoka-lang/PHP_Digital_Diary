<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get all entries
$sql = "SELECT id, title, content, mood, created_at, updated_at FROM journals WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$entries = [];
while ($row = $result->fetch_assoc()) {
    $entries[] = $row;
}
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
    <title>All Entries - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="all-entries-container">
        <header class="entries-header-bar">
            <a href="home.php" class="btn btn-secondary">← Back to Home</a>
        </header>
        
        <div class="all-entries-content">
            <section class="all-entries-section">
                <div class="section-header">
                    <h2>All Your Entries</h2>
                    <span class="entry-count"><?php echo count($entries); ?> entries</span>
                </div>
                
                <?php if (count($entries) > 0): ?>
                    <div class="entries-list">
                        <?php foreach ($entries as $entry): ?>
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
                <button type="submit" name="delete_entry" class="btn btn-danger">Delete</button>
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
</body>
</html>
