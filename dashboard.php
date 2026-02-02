<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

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
            $success = "Entry added successfully!";
            $_POST = array(); // Clear form
        } else {
            $error = "Error adding entry: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Delete Entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_entry'])) {
    $entry_id = intval($_POST['entry_id']);
    
    // Verify ownership
    $verify_sql = "SELECT user_id FROM journals WHERE id = ?";
    $stmt = $conn->prepare($verify_sql);
    $stmt->bind_param("i", $entry_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $entry = $result->fetch_assoc();
        if ($entry['user_id'] == $user_id) {
            $delete_sql = "DELETE FROM journals WHERE id = ?";
            $del_stmt = $conn->prepare($delete_sql);
            $del_stmt->bind_param("i", $entry_id);
            
            if ($del_stmt->execute()) {
                $success = "Entry deleted successfully!";
            } else {
                $error = "Error deleting entry!";
            }
            $del_stmt->close();
        }
    }
    $stmt->close();
}

// Get Filter Parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$mood_filter = isset($_GET['mood']) ? trim($_GET['mood']) : '';
$date_from = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';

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

if (!empty($date_to)) {
    $sql .= " AND DATE(created_at) <= ?";
    $params[] = $date_to;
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
    <title>Dashboard - Digital Diary</title>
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
            <!-- New Entry Section -->
            <section class="new-entry-section">
                <h2>Write New Entry</h2>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" class="entry-form">
                    <div class="form-group">
                        <label for="title">Entry Title</label>
                        <input type="text" id="title" name="title" placeholder="What's on your mind?" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Entry Content</label>
                        <textarea id="content" name="content" rows="6" placeholder="Write your thoughts here..." required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="mood">How are you feeling?</label>
                            <select id="mood" name="mood">
                                <option value="">Select mood...</option>
                                <option value="happy">😊 Happy</option>
                                <option value="sad">😢 Sad</option>
                                <option value="angry">😡 Angry</option>
                                <option value="excited">🤩 Excited</option>
                                <option value="neutral">😐 Neutral</option>
                                <option value="tired">😴 Tired</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" name="add_entry" class="btn btn-primary">Save Entry</button>
                </form>
            </section>
            
            <!-- Filter Section -->
            <section class="filter-section">
                <h2>Search & Filter</h2>
                <form method="GET" class="filter-form">
                    <div class="form-group">
                        <label for="search">Search (Title/Content)</label>
                        <input type="text" id="search" name="search" placeholder="Search entries..." value="<?php echo htmlspecialchars($search); ?>">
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
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="dashboard.php" class="btn btn-secondary">Clear Filters</a>
                    </div>
                </form>
            </section>
            
            <!-- Entries List -->
            <section class="entries-section">
                <h2>Your Entries (<?php echo count($entries); ?>)</h2>
                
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
                        <p>No entries found. Start writing your first journal entry!</p>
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
            <form method="POST" class="modal-buttons">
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
</body>
</html>
