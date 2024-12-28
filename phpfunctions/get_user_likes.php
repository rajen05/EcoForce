<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode([]);
    exit();
}

// Get the current user ID
$user_id = $_SESSION['user_id'];

// Check if user_post_likes table exists
$check_table = $conn->query("SHOW TABLES LIKE 'user_post_likes'");

if ($check_table->num_rows == 0) {
    // Table doesn't exist yet, return empty array
    echo json_encode([]);
    exit();
}

// Get all post IDs that the user has liked
$stmt = $conn->prepare("SELECT post_id FROM user_post_likes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$liked_posts = [];
while ($row = $result->fetch_assoc()) {
    $liked_posts[] = $row['post_id'];
}

// Return the array of post IDs
echo json_encode($liked_posts);

// Close connection
$conn->close();
?>
Update on 2024-11-13 04:05:45
Update on 2024-12-29 03:50:40
