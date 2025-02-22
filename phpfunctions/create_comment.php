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
    $reply_to = isset($_POST['reply_to']) ? intval($_POST['reply_to']) : null;
    
    // Validate data
    if (empty($content)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Comment content cannot be empty']);
        exit();
    }
    
    if ($post_id <= 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid post ID']);
        exit();
    }
    
    // Check if post exists
    $post_check = $conn->prepare("SELECT post_id FROM forum_post WHERE post_id = ?");
    $post_check->bind_param("i", $post_id);
    $post_check->execute();
    $post_result = $post_check->get_result();
    
    if ($post_result->num_rows === 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        exit();
    }
    
    $post_check->close();
    
    // Check if reply_to comment exists if provided
    if ($reply_to !== null) {
        $reply_check = $conn->prepare("SELECT comment_id FROM forum_comment WHERE comment_id = ? AND post_id = ?");
        $reply_check->bind_param("ii", $reply_to, $post_id);
        $reply_check->execute();
        $reply_result = $reply_check->get_result();
        
        if ($reply_result->num_rows === 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Reply comment not found']);
            exit();
        }
        
        $reply_check->close();
    }
    
    // Insert comment
    $stmt = $conn->prepare("INSERT INTO forum_comment (user_id, post_id, content, time_stamp, comment_reply) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("iisi", $user_id, $post_id, $content, $reply_to);
    
    if ($stmt->execute()) {
        $comment_id = $stmt->insert_id;
        
        // Get comment with username for response
        $comment_query = "SELECT fc.*, up.username,
                        (SELECT up2.username 
                            FROM forum_comment fc2
                        JOIN user_profile up2 ON fc2.user_id = up2.user_id 
                            WHERE fc2.comment_id = fc.comment_reply) AS reply_to_username
                        FROM forum_comment fc
                            JOIN user_profile up ON fc.user_id = up.user_id
                        WHERE fc.comment_id = ?";
        
        $comment_stmt = $conn->prepare($comment_query);
        $comment_stmt->bind_param("i", $comment_id);
        $comment_stmt->execute();
        $comment_result = $comment_stmt->get_result();
        
        if ($comment_result->num_rows > 0) {
            $comment = $comment_result->fetch_assoc();
            
            // Format timestamp for display
            $comment['time_formatted'] = date('F j, Y \a\t g:i A', strtotime($comment['time_stamp']));
            
            // Convert content for display
            $comment['content'] = nl2br(htmlspecialchars($comment['content']));
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'comment' => $comment]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'comment_id' => $comment_id, 'message' => 'Comment created but could not retrieve details']);
        }
        
        $comment_stmt->close();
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
Update on 2024-11-16 22:12:46
Update on 2024-11-23 08:38:13
Update on 2024-12-05 20:35:54
Update on 2025-01-15 20:58:35
Update on 2025-01-19 13:02:45
Update on 2025-01-26 03:33:21
Update on 2025-02-23 01:38:40
