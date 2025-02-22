<?php
// Include database connection
require_once '../pages/connection.php';

// Add role and account_status columns to user_profile table if they don't exist
$check_role_column = "SHOW COLUMNS FROM user_profile LIKE 'role'";
$role_result = $conn->query($check_role_column);

if ($role_result->num_rows == 0) {
    // Column doesn't exist, add it
    $add_role_column = "ALTER TABLE user_profile ADD COLUMN role ENUM('admin', 'user') DEFAULT 'user'";
    if ($conn->query($add_role_column) === TRUE) {
        echo "Added role column to user_profile table<br>";
    } else {
        echo "Error adding role column: " . $conn->error . "<br>";
    }
}

$check_status_column = "SHOW COLUMNS FROM user_profile LIKE 'account_status'";
$status_result = $conn->query($check_status_column);

if ($status_result->num_rows == 0) {
    // Column doesn't exist, add it
    $add_status_column = "ALTER TABLE user_profile ADD COLUMN account_status ENUM('active', 'banned') DEFAULT 'active'";
    if ($conn->query($add_status_column) === TRUE) {
        echo "Added account_status column to user_profile table<br>";
    } else {
        echo "Error adding account_status column: " . $conn->error . "<br>";
    }
}

// Set the first user as admin (if there are users)
$check_users = "SELECT user_id FROM user_profile ORDER BY user_id ASC LIMIT 1";
$users_result = $conn->query($check_users);

if ($users_result->num_rows > 0) {
    $first_user = $users_result->fetch_assoc();
    $first_user_id = $first_user['user_id'];
    
    $set_admin = "UPDATE user_profile SET role = 'admin' WHERE user_id = ?";
    $stmt = $conn->prepare($set_admin);
    $stmt->bind_param("i", $first_user_id);
    
    if ($stmt->execute()) {
        echo "Set user ID " . $first_user_id . " as admin<br>";
    } else {
        echo "Error setting admin: " . $stmt->error . "<br>";
    }
    $stmt->close();
}

echo "<p>User table update complete! <a href='../pages/login.php'>Go to Login</a></p>";
?>
Update on 2024-12-06 15:49:38
Update on 2024-12-22 01:56:29
Update on 2025-01-26 12:08:02
Update on 2025-02-23 00:45:40
