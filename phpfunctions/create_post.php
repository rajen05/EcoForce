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
    $title = isset($_POST['post_title']) ? trim($_POST['post_title']) : '';
    $content = isset($_POST['post_content']) ? trim($_POST['post_content']) : '';
    
    // Validate data
    if (empty($content)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Post content cannot be empty']);
        exit();
    }
    
    if (empty($title)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Post title cannot be empty']);
        exit();
    }
    
    // Insert post
    $stmt = $conn->prepare("INSERT INTO forum_post (user_id, title, content, time_stamp) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $user_id, $title, $content);
    
    if ($stmt->execute()) {
        $post_id = $stmt->insert_id;
        
        // Get post with username for response
        $post_query = "SELECT fp.*, up.username 
                      FROM forum_post fp
                      JOIN user_profile up ON fp.user_id = up.user_id
                      WHERE fp.post_id = ?";
        
        $post_stmt = $conn->prepare($post_query);
        $post_stmt->bind_param("i", $post_id);
        $post_stmt->execute();
        $post_result = $post_stmt->get_result();
        
        if ($post_result->num_rows > 0) {
            $post = $post_result->fetch_assoc();
            
            // Format timestamp for display
            $post['time_formatted'] = date('F j, Y \a\t g:i A', strtotime($post['time_stamp']));
            
            // Convert content for display
            $post['content'] = nl2br(htmlspecialchars($post['content']));
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'post' => $post]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'post_id' => $post_id, 'message' => 'Post created but could not retrieve details']);
        }
        
        $post_stmt->close();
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
Update on 2024-12-13 10:58:04
Update on 2024-12-24 00:03:09
Update on 2025-02-01 09:36:32
