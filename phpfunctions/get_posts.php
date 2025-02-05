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

// Get parameters
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'recent';
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$post_id = isset($_GET['post_id']) ? intval($_GET['post_id']) : 0;

// Build the query
$query = "SELECT fp.*, up.username, 
          (SELECT COUNT(*) FROM forum_comment WHERE post_id = fp.post_id) AS comment_count
          FROM forum_post fp
          JOIN user_profile up ON fp.user_id = up.user_id";

// Add conditions
$conditions = [];

if (!empty($search_term)) {
    $search_term = '%' . $search_term . '%';
    $conditions[] = "(fp.title LIKE ? OR fp.content LIKE ?)";
}

if ($post_id > 0) {
    $conditions[] = "fp.post_id = ?";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

// Add sorting
switch ($sort_by) {
    case 'popular':
        $query .= " ORDER BY fp.likes DESC, fp.time_stamp DESC";
        break;
    case 'comments':
        $query .= " ORDER BY comment_count DESC";
        break;
    case 'recent':
    default:
        $query .= " ORDER BY fp.time_stamp DESC";
        break;
}

// Prepare and execute the query
$stmt = $conn->prepare($query);

if (!$stmt) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query preparation failed: ' . $conn->error]);
    exit();
}

// Bind parameters if needed
if (!empty($search_term) && $post_id > 0) {
    $stmt->bind_param("ssi", $search_term, $search_term, $post_id);
} else if (!empty($search_term)) {
    $stmt->bind_param("ss", $search_term, $search_term);
} else if ($post_id > 0) {
    $stmt->bind_param("i", $post_id);
}

// Execute the query
if (!$stmt->execute()) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Query execution failed: ' . $stmt->error]);
    exit();
}

$result = $stmt->get_result();

$posts = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format timestamp for display
        $row['time_formatted'] = date('F j, Y \a\t g:i A', strtotime($row['time_stamp']));
        
        // Convert content for display
        $row['content'] = nl2br(htmlspecialchars($row['content']));
        
        $posts[] = $row;
    }
}

// Return posts as JSON
header('Content-Type: application/json');
echo json_encode($posts);

$stmt->close();
$conn->close();
?>
Update on 2024-11-12 12:07:01
Update on 2024-12-04 16:50:22
Update on 2024-12-05 21:46:10
Update on 2025-01-31 13:45:47
Update on 2025-02-05 13:12:34
