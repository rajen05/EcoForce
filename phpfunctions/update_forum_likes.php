<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // Return error response
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

// Get the current user ID
$user_id = $_SESSION['user_id'];

// Check if post_id is provided
if (!isset($_POST['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID not provided']);
    exit();
}

$post_id = $_POST['post_id'];

// Check if user_post_likes table exists
$check_table = $conn->query("SHOW TABLES LIKE 'user_post_likes'");

if ($check_table->num_rows == 0) {
    // Create the user_post_likes table if it doesn't exist
    $create_table_sql = "CREATE TABLE user_post_likes (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        post_id INT(11) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY user_post_unique (user_id, post_id)
    )";
    
    if (!$conn->query($create_table_sql)) {
        echo json_encode(['success' => false, 'message' => 'Error creating likes table: ' . $conn->error]);
        exit();
    }
}

// Check if user has already liked this post
$check_like = $conn->prepare("SELECT * FROM user_post_likes WHERE user_id = ? AND post_id = ?");
$check_like->bind_param("ii", $user_id, $post_id);
$check_like->execute();
$result = $check_like->get_result();

if ($result->num_rows > 0) {
    // User already liked this post, so remove the like
    $delete_like = $conn->prepare("DELETE FROM user_post_likes WHERE user_id = ? AND post_id = ?");
    $delete_like->bind_param("ii", $user_id, $post_id);
    
    if ($delete_like->execute()) {
        // Decrement the likes count in the forum_post table
        $update_post = $conn->prepare("UPDATE forum_post SET likes = likes - 1 WHERE post_id = ?");
        $update_post->bind_param("i", $post_id);
        $update_post->execute();
        
        // Get the updated like count
        $get_likes = $conn->prepare("SELECT likes FROM forum_post WHERE post_id = ?");
        $get_likes->bind_param("i", $post_id);
        $get_likes->execute();
        $likes_result = $get_likes->get_result();
        $likes_data = $likes_result->fetch_assoc();
        $likes_count = $likes_data['likes'];
        
        echo json_encode(['success' => true, 'liked' => false, 'likes' => $likes_count]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error removing like: ' . $conn->error]);
    }
} else {
    // User hasn't liked this post yet, so add a like
    $add_like = $conn->prepare("INSERT INTO user_post_likes (user_id, post_id) VALUES (?, ?)");
    $add_like->bind_param("ii", $user_id, $post_id);
    
    if ($add_like->execute()) {
        // Increment the likes count in the forum_post table
        $update_post = $conn->prepare("UPDATE forum_post SET likes = likes + 1 WHERE post_id = ?");
        $update_post->bind_param("i", $post_id);
        $update_post->execute();
        
        // Get the updated like count
        $get_likes = $conn->prepare("SELECT likes FROM forum_post WHERE post_id = ?");
        $get_likes->bind_param("i", $post_id);
        $get_likes->execute();
        $likes_result = $get_likes->get_result();
        $likes_data = $likes_result->fetch_assoc();
        $likes_count = $likes_data['likes'];
        
        echo json_encode(['success' => true, 'liked' => true, 'likes' => $likes_count]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding like: ' . $conn->error]);
    }
}

// Close connection
$conn->close();
?>
Update on 2024-11-06 02:40:57
Update on 2024-12-13 10:53:47
Update on 2025-01-12 20:48:34
Update on 2025-01-28 01:12:32
Update on 2025-02-01 16:07:44
