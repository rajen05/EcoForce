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
    $comment_id = isset($_POST['comment_id']) ? intval($_POST['comment_id']) : 0;
    $content = isset($_POST['reply_content']) ? trim($_POST['reply_content']) : '';
    
    // Validate data
    if ($post_id <= 0 || $comment_id <= 0 || empty($content)) {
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
    
    // Check if parent comment exists
    $comment_check = $conn->prepare("SELECT comment_id FROM forum_comment WHERE comment_id = ? AND post_id = ?");
    $comment_check->bind_param("ii", $comment_id, $post_id);
    $comment_check->execute();
    $comment_result = $comment_check->get_result();
    
    if ($comment_result->num_rows == 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Parent comment not found']);
        exit();
    }
    
    // Insert reply
    $stmt = $conn->prepare("INSERT INTO forum_comment (user_id, post_id, content, time_stamp, comment_reply) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("iisi", $user_id, $post_id, $content, $comment_id);
    
    if ($stmt->execute()) {
        $reply_id = $stmt->insert_id;
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'reply_id' => $reply_id]);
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
Update on 2024-11-06 17:37:30
Update on 2024-11-16 00:56:46
Update on 2024-11-20 10:36:37
Update on 2024-12-09 03:39:43
Update on 2024-12-09 18:26:21
Update on 2025-02-05 22:08:23
Update on 2025-02-09 18:10:29
Update on 2025-02-21 03:30:33
