<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_entry'])) {
    $entry_id = intval($_POST['entry_id']);
    
    // Verify ownership
    $verify_sql = "SELECT user_id FROM journals WHERE id = ?";
    $verify_stmt = $conn->prepare($verify_sql);
    $verify_stmt->bind_param("i", $entry_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result->num_rows > 0) {
        $entry = $verify_result->fetch_assoc();
        if ($entry['user_id'] == $user_id) {
            $delete_sql = "DELETE FROM journals WHERE id = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("i", $entry_id);
            
            if ($delete_stmt->execute()) {
                header("Location: home.php?success=Entry deleted successfully");
                exit;
            }
            $delete_stmt->close();
        }
    }
    $verify_stmt->close();
}

header("Location: home.php");
exit;
?>
