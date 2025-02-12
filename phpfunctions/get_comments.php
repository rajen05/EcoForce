<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // Return error if not logged in
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

// Check if post_id is provided
if (!isset($_GET['post_id']) || !is_numeric($_GET['post_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid post ID']);
    exit();
}

$post_id = intval($_GET['post_id']);

// Get all comments for the post, including replies
$comments_query = "SELECT fc.*, up.username,
                  (SELECT up2.username 
                   FROM forum_comment fc2 
                   JOIN user_profile up2 ON fc2.user_id = up2.user_id 
                   WHERE fc2.comment_id = fc.comment_reply) AS reply_to_username
                  FROM forum_comment fc
                  JOIN user_profile up ON fc.user_id = up.user_id
                  WHERE fc.post_id = ?
                  ORDER BY 
                    CASE WHEN fc.comment_reply IS NULL THEN fc.time_stamp ELSE 0 END DESC,
                    fc.comment_reply ASC,
                    fc.time_stamp ASC";

$stmt = $conn->prepare($comments_query);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format timestamp for display
        $row['time_formatted'] = date('F j, Y \a\t g:i A', strtotime($row['time_stamp']));
        
        // Convert content for display
        $row['content'] = nl2br(htmlspecialchars($row['content']));
        
        $comments[] = $row;
    }
}

// Return comments as JSON
header('Content-Type: application/json');
echo json_encode($comments);

$stmt->close();
$conn->close();
?>
Update on 2024-11-06 03:18:09
Update on 2024-11-13 22:30:27
Update on 2024-11-16 07:12:45
Update on 2024-12-14 22:32:47
Update on 2024-12-18 01:24:27
Update on 2025-01-26 21:53:13
Update on 2025-02-13 00:26:01
