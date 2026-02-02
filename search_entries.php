<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get Filter Parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$mood_filter = isset($_GET['mood']) ? trim($_GET['mood']) : '';
$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';

// Build Query
$sql = "SELECT id, title, content, mood, created_at, updated_at FROM journals WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR content LIKE ?)";
    $search_param = "%" . $search . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if (!empty($mood_filter)) {
    $sql .= " AND mood = ?";
    $params[] = $mood_filter;
    $types .= "s";
}

if (!empty($date_from)) {
    $sql .= " AND DATE(created_at) >= ?";
    $params[] = $date_from;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (count($params) > 1) {
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param($types, ...$params);
}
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
    <title>Search Entries - Digital Diary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="search-container">
        <header class="search-header-bar">
            <a href="home.php" class="btn btn-secondary-back">← Back to Home</a>
        </header>
        
        <div class="search-content">
            <!-- Filter Section -->
            <section class="filter-section">
                <h2>Search & Filter Your Entries</h2>
                <form method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Search by Keyword</label>
                        <input type="text" id="search" name="search" placeholder="Search title or content..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="mood">Filter by Mood</label>
                            <select id="mood" name="mood">
                                <option value="">All moods</option>
                                <option value="happy" <?php echo $mood_filter == 'happy' ? 'selected' : ''; ?>>😊 Happy</option>
                                <option value="sad" <?php echo $mood_filter == 'sad' ? 'selected' : ''; ?>>😢 Sad</option>
                                <option value="angry" <?php echo $mood_filter == 'angry' ? 'selected' : ''; ?>>😡 Angry</option>
                                <option value="excited" <?php echo $mood_filter == 'excited' ? 'selected' : ''; ?>>🤩 Excited</option>
                                <option value="neutral" <?php echo $mood_filter == 'neutral' ? 'selected' : ''; ?>>😐 Neutral</option>
                                <option value="tired" <?php echo $mood_filter == 'tired' ? 'selected' : ''; ?>>😴 Tired</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="date_from">From Date</label>
                            <input type="date" id="date_from" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="search_entries.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </section>
            
            <!-- Results Section -->
            <section class="results-section">
                <div class="section-header">
                    <h2>Results (<?php echo count($entries); ?>)</h2>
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
                        <div class="empty-icon">🔍</div>
                        <p>No entries found matching your search criteria.</p>
                        <a href="search_entries.php" class="btn btn-primary">Clear Filters</a>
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
            <p>&copy; 2025 Digital Diary. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
