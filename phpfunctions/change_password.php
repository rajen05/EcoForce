<?php

// Include necessary files
require_once '../pages/connection.php'; // Make sure this is the correct path to your database connection file
require_once '../pages/session_manager.php'; // Include the session manager

// Start error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in using the function from session_manager.php
if (!isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: ../pages/login.php");
    exit();
}

// Get user information from session manager functions
$username = getCurrentUsername();
$user_id = getCurrentUserId();
$eco_xp = getCurrentUserEcoXP();


// Process password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // We already included connection.php at the top, so no need to include it again
    // The database connection is available as $conn
    
    $user_id = $_SESSION['user_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate form data
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $_SESSION['password_error'] = "All fields are required.";
        header("Location: ../pages/dashboard.php?error=fields_required");
        exit();
    }
    
    if ($new_password !== $confirm_password) {
        $_SESSION['password_error'] = "New passwords do not match.";
        header("Location: ../pages/dashboard.php?error=passwords_mismatch");
        exit();
    }
    
    // Validate password strength
    $password_errors = validatePassword($new_password);
    if (!empty($password_errors)) {
        $_SESSION['password_error'] = implode(". ", $password_errors);
        $_SESSION['show_password_modal'] = true;
        header("Location: ../pages/dashboard.php?error=weak_password");
        exit();
    }
    
    // Get user's current password
    $user_query = "SELECT password FROM user_profile WHERE user_id = ?";
    $stmt = $conn->prepare($user_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify current password with direct comparison
        if ($current_password === $user['password']) {
            // Update with new plain text password
            $update_query = "UPDATE user_profile SET password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $new_password, $user_id);
            $result = $stmt->execute();
            
            if ($result) {
                $_SESSION['password_success'] = "Password updated successfully.";
                
                // Set success message and redirect
                $_SESSION['show_password_modal'] = true;
                header("Location: ../pages/dashboard.php?success=password_updated");
                exit();
            } else {
                $_SESSION['password_error'] = "Failed to update password. Please try again.";
                $_SESSION['show_password_modal'] = true;
                header("Location: ../pages/dashboard.php?error=update_failed");
                exit();
            }
        } else {
            $_SESSION['password_error'] = "Wrong current password. Password cannot be changed.";
            $_SESSION['show_password_modal'] = true;
            header("Location: ../pages/dashboard.php?error=wrong_password");
            exit();
        }
    } else {
        $_SESSION['password_error'] = "User not found.";
        $_SESSION['show_password_modal'] = true;
        header("Location: ../pages/dashboard.php?error=user_not_found");
        exit();
    }
}
?>
Update on 2024-11-22 22:22:21
Update on 2024-11-29 21:16:27
Update on 2024-12-22 11:34:28
Update on 2025-01-20 17:50:55
Update on 2025-01-30 05:02:57
Update on 2025-02-01 08:10:14
Update on 2025-02-04 23:09:53
Update on 2025-02-13 02:16:34
Update on 2025-02-13 23:36:32
