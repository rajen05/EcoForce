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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from POST request
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
    $content = isset($_POST['comment_content']) ? trim($_POST['comment_content']) : '';
    
    // Validate data
    if ($post_id <= 0 || empty($content)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
        exit();
    }
    
    // Check if post exists
    $post_check = $conn->prepare("SELECT post_id FROM forum_post WHERE post_id = ?");
    $post_check->bind_param("i", $post_id);
    $post_check->execute();
    $post_result = $post_check->get_result();
    
    if ($post_result->num_rows == 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        exit();
    }
    
    // Insert comment
    $stmt = $conn->prepare("INSERT INTO forum_comment (user_id, post_id, content, time_stamp) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $user_id, $post_id, $content);
    
    if ($stmt->execute()) {
        $comment_id = $stmt->insert_id;
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'comment_id' => $comment_id]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    
    $stmt->close();
} else {
    // If not a POST request, return error
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
Update on 2024-11-12 10:56:18
Update on 2024-12-19 15:11:24
