<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Start error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode([
        'status' => 'error',
        'message' => 'User is not logged in',
        'is_admin' => false
    ]);
    exit;
}

// Get user information
$user_id = getCurrentUserId();
$user_data = getCurrentUserData();

// Check if user is an admin
$is_admin = isAdmin();

// Return the result
echo json_encode([
    'status' => 'success',
    'user_id' => $user_id,
    'username' => $user_data['username'],
    'role' => isset($user_data['role']) ? $user_data['role'] : 'unknown',
    'is_admin' => $is_admin
]);
?>
Update on 2024-11-08 16:59:33
Update on 2024-11-08 16:56:12
Update on 2024-11-17 10:28:49
Update on 2024-12-02 22:52:39
Update on 2024-12-03 15:17:32
Update on 2024-12-04 04:06:20
