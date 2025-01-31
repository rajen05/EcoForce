<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // Return error if not logged in
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Get user information
$user_id = getCurrentUserId();

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_id'])) {
    $post_id = intval($_POST['post_id']);
    
    // Check if post exists
    $check_stmt = $conn->prepare("SELECT post_id, likes FROM forum_post WHERE post_id = ?");
    $check_stmt->bind_param("i", $post_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows === 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        $check_stmt->close();
        $conn->close();
        exit();
    }
    
    $post = $result->fetch_assoc();
    $current_likes = $post['likes'];
    $new_likes = $current_likes + 1;
    
    // Update likes count
    $update_stmt = $conn->prepare("UPDATE forum_post SET likes = ? WHERE post_id = ?");
    $update_stmt->bind_param("ii", $new_likes, $post_id);
    
    if ($update_stmt->execute()) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'likes' => $new_likes]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    
    $update_stmt->close();
    $check_stmt->close();
} else {
    // If not a POST request or missing post_id, return error
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

$conn->close();
?>
Update on 2024-12-15 23:10:09
Update on 2024-12-17 16:34:50
Update on 2025-02-01 02:38:17
