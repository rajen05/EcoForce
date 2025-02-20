<?php
// Include necessary files
require_once 'connection.php';
require_once 'session_manager.php';

// Start error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is an admin, redirect if not
requireAdmin();

// Initialize messages
$success_message = '';
$error_message = '';

// Process user management actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Edit user
    if (isset($_POST['edit_user'])) {
        $user_id = $_POST['user_id'];
        $username = $_POST['username'];
        $account_status = $_POST['account_status'];
        $eco_xp = $_POST['eco_xp'];
        
        // Initialize update query
        $update_query = "UPDATE user_profile SET username = ?, account_status = ?, eco_xp = ? WHERE user_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssii", $username, $account_status, $eco_xp, $user_id);
        
        if ($stmt->execute()) {
            $success_message = "User updated successfully!";
        } else {
            $error_message = "Error updating user: " . $stmt->error;
        }
    }
    
    // Reset profile picture
    if (isset($_POST['reset_profile_pic'])) {
        $user_id = $_POST['user_id'];
        
        $update_query = "UPDATE user_profile SET profile_pic_path = NULL WHERE user_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute()) {
            $success_message = "Profile picture reset successfully!";
        } else {
            $error_message = "Error resetting profile picture: " . $stmt->error;
        }
    }
    
    // Reset password
    if (isset($_POST['reset_password'])) {
        $user_id = $_POST['user_id'];
        $username = $_POST['username'];
        
        // Set password to username + 123
        $new_password = $username . "123";
        
        $update_query = "UPDATE user_profile SET password = ? WHERE user_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $new_password, $user_id);
        
        if ($stmt->execute()) {
            $success_message = "Password reset successfully to '{$username}123'!";
        } else {
            $error_message = "Error resetting password: " . $stmt->error;
        }
    }
    
    // Delete user
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        
        // Don't allow deleting the admin account
        $check_admin = "SELECT role FROM user_profile WHERE user_id = ?";
        $stmt = $conn->prepare($check_admin);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user['role'] === 'admin') {
            $error_message = "Cannot delete admin account!";
        } else {
            $delete_query = "DELETE FROM user_profile WHERE user_id = ?";
            $stmt = $conn->prepare($delete_query);
            $stmt->bind_param("i", $user_id);
            
            if ($stmt->execute()) {
                $success_message = "User deleted successfully!";
            } else {
                $error_message = "Error deleting user: " . $stmt->error;
            }
        }
    }
    
    // Ban/Unban user
    if (isset($_POST['toggle_ban'])) {
        $user_id = $_POST['user_id'];
        $current_status = $_POST['current_status'];
        $new_status = ($current_status === 'active') ? 'banned' : 'active';
        
        // Don't allow banning the admin account
        $check_admin = "SELECT role FROM user_profile WHERE user_id = ?";
        $stmt = $conn->prepare($check_admin);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user['role'] === 'admin') {
            $error_message = "Cannot ban admin account!";
        } else {
            $update_query = "UPDATE user_profile SET account_status = ? WHERE user_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $new_status, $user_id);
            
            if ($stmt->execute()) {
                $action = ($new_status === 'banned') ? 'banned' : 'unbanned';
                $success_message = "User $action successfully!";
            } else {
                $error_message = "Error updating user status: " . $stmt->error;
            }
        }
    }
    
    // Delete listing from EcoMart
    if (isset($_POST['delete_product'])) {
        $product_id = $_POST['product_id'];
        
        $delete_query = "DELETE FROM product WHERE product_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $product_id);
        
        if ($stmt->execute()) {
            $success_message = "Product deleted successfully!";
        } else {
            $error_message = "Error deleting product: " . $stmt->error;
        }
    }
    
    // Delete forum post
    if (isset($_POST['delete_post'])) {
        $post_id = $_POST['post_id'];
        
        $delete_query = "DELETE FROM forum_post WHERE post_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $post_id);
        
        if ($stmt->execute()) {
            $success_message = "Forum post deleted successfully!";
        } else {
            $error_message = "Error deleting forum post: " . $stmt->error;
        }
    }
    
    // Delete program
    if (isset($_POST['delete_program'])) {
        $program_id = $_POST['program_id'];
        
        $delete_query = "DELETE FROM green_programs WHERE program_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $program_id);
        
        if ($stmt->execute()) {
            $success_message = "Program deleted successfully!";
        } else {
            $error_message = "Error deleting program: " . $stmt->error;
        }
    }
    
    // Delete pickup
    if (isset($_POST['delete_pickup'])) {
        $pickup_id = $_POST['pickup_id'];
        
        $delete_query = "DELETE FROM ecopickup WHERE pickup_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $pickup_id);
        
        if ($stmt->execute()) {
            $success_message = "Pickup request deleted successfully!";
        } else {
            $error_message = "Error deleting pickup request: " . $stmt->error;
        }
    }
    
    // Add program
    if (isset($_POST['add_program'])) {
        $program_name = $_POST['program_name'];
        $program_info = $_POST['program_info'];
        $program_xp = $_POST['program_xp'];
        $program_datetime = $_POST['program_datetime'];
        $program_location = $_POST['program_location'];
        $program_reward_code = $_POST['program_reward_code'];
        
        // Handle file upload for program media
        $program_media_path = '';
        if (isset($_FILES['program_media']) && $_FILES['program_media']['error'] == 0) {
            $upload_dir = '../medias/greenprogram/';
            
            $file_name = time() . '_' . basename($_FILES['program_media']['name']);
            $target_file = $upload_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Check file type and size
            $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
            if (in_array($file_type, $allowed_types)) {
                // Check file size (limit to 10MB)
                if ($_FILES['program_media']['size'] < 10000000) {
                    // Move uploaded file to target directory
                    if (move_uploaded_file($_FILES['program_media']['tmp_name'], $target_file)) {
                        $program_media_path = '../medias/greenprogram/' . $file_name;
                    } else {
                        $error_message = "Error uploading file.";
                    }
                } else {
                    $error_message = "The file is too large. Maximum size is 10MB.";
                }
            } else {
                $error_message = "Only JPG, JPEG, PNG & GIF files are allowed.";
            }
        }
        
        // Insert program into database
        $insert_query = "INSERT INTO green_programs (program_name, program_media_path, program_info, program_xp, program_datetime, program_location, program_reward_code) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("sssssss", $program_name, $program_media_path, $program_info, $program_xp, $program_datetime, $program_location, $program_reward_code);
        
        if ($stmt->execute()) {
            $success_message = "Program added successfully!";
        } else {
            $error_message = "Error adding program: " . $stmt->error;
        }
    }
    
    // Add user
    if (isset($_POST['add_user'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];
        
        // Insert user into database
        $insert_query = "INSERT INTO user_profile (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("ssss", $username, $email, $password, $role);
        
        if ($stmt->execute()) {
            $success_message = "User added successfully!";
        } else {
            $error_message = "Error adding user: " . $stmt->error;
        }
    }
    
    // Add post
    if (isset($_POST['add_post'])) {
        $post_title = $_POST['post_title'];
        $post_content = $_POST['post_content'];
        $post_category = $_POST['post_category'];
        
        // Insert post into database
        $insert_query = "INSERT INTO forum_post (title, content, category) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("sss", $post_title, $post_content, $post_category);
        
        if ($stmt->execute()) {
            $success_message = "Post added successfully!";
        } else {
            $error_message = "Error adding post: " . $stmt->error;
        }
    }
    
    // Add pickup
    if (isset($_POST['add_pickup'])) {
        $pickup_location = $_POST['pickup_location'];
        $pickup_date = $_POST['pickup_date'];
        $pickup_time = $_POST['pickup_time'];
        
        // Insert pickup into database
        $insert_query = "INSERT INTO ecopickup (pickup_location, pickup_date, pickup_time) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("sss", $pickup_location, $pickup_date, $pickup_time);
        
        if ($stmt->execute()) {
            $success_message = "Pickup request added successfully!";
        } else {
            $error_message = "Error adding pickup request: " . $stmt->error;
        }
    }
}

// Get all users
$users_query = "SELECT * FROM user_profile ORDER BY user_id";
$users_result = $conn->query($users_query);
$users = [];
while ($row = $users_result->fetch_assoc()) {
    $users[] = $row;
}

// Get all products
$products_query = "SELECT p.*, u.username FROM product p JOIN user_profile u ON p.user_id = u.user_id ORDER BY p.product_id DESC";
$products_result = $conn->query($products_query);
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}

// Get all forum posts
$posts_query = "SELECT fp.*, u.username FROM forum_post fp JOIN user_profile u ON fp.user_id = u.user_id ORDER BY fp.post_id DESC";
$posts_result = $conn->query($posts_query);
$posts = [];
while ($row = $posts_result->fetch_assoc()) {
    $posts[] = $row;
}

// Get all programs
$programs_query = "SELECT * FROM green_programs ORDER BY program_id DESC";
$programs_result = $conn->query($programs_query);
$programs = [];
while ($row = $programs_result->fetch_assoc()) {
    $programs[] = $row;
}

// Get all pickup requests
$pickups_query = "SELECT * FROM ecopickup ORDER BY pickup_id DESC";
$pickups_result = $conn->query($pickups_query);
$pickups = [];
while ($row = $pickups_result->fetch_assoc()) {
    $pickups[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces | Admin Panel</title>
    <link rel="stylesheet" href="../csstyle/admin.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <script src="../javascripts/script.js"></script>

    <style>
        /* Admin Panel Styles */
        body {
            background-color: #1a1a1a;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: #2a2a2a;
            padding: 15px 20px;
            border-radius: 8px;
        }
        
        .admin-header h1 {
            margin: 0;
            color: #14ff72;
        }
        
        .admin-nav {
            display: flex;
            background-color: #2a2a2a;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .admin-nav button {
            flex: 1;
            background-color: transparent;
            border: none;
            color: #fff;
            padding: 15px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .admin-nav button:hover {
            background-color: #3a3a3a;
        }
        
        .admin-nav button.active {
            background-color: #14ff72;
            color: #000;
        }
        
        .admin-section {
            background-color: #2a2a2a;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            display: none;
        }
        
        .admin-section.active {
            display: block;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .admin-table th, .admin-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #3a3a3a;
        }
        
        .admin-table th {
            background-color: #3a3a3a;
            color: #14ff72;
        }
        
        .admin-table tr:hover {
            background-color: #333;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .btn-edit {
            background-color: #3498db;
            color: #fff;
        }
        
        .btn-delete {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .btn:hover {
            opacity: 0.8;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
        }
        
        .modal-content {
            background-color: #2a2a2a;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 50%;
            max-width: 500px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #fff;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        /* Logout Link */
        .menu li a {
            color: #14ff72;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid transparent;
        }
        
        .menu li a:hover {
            background-color: transparent;
            color: #fff;
            border-color: #14ff72;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        /* Logout Link */
        .menu li a {
            color: #14ff72;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid transparent;
        }
        
        .menu li a:hover {
            background-color: transparent;
            color: #fff;
            border-color: #14ff72;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        /* Logout Link */
        .menu li a {
            color: #14ff72;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid transparent;
        }
        
        .menu li a:hover {
            background-color: transparent;
            color: #fff;
            border-color: #14ff72;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        /* Logout Link */
        .menu li a {
            color: #14ff72;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid transparent;
        }
        
        .menu li a:hover {
            background-color: transparent;
            color: #fff;
            border-color: #14ff72;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        /* Logout Link */
        .menu li a {
            color: #14ff72;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid transparent;
        }
        
        .menu li a:hover {
            background-color: transparent;
            color: #fff;
            border-color: #14ff72;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #14ff72;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="datetime-local"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-submit {
            background-color: #14ff72;
            color: #000;
            border: 2px solid #14ff72;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .form-submit:hover {
            background-color: transparent;
            color: #14ff72;
        }
        
        .form-submit.cancel {
            background-color: transparent;
            border: 2px solid #555;
            color: #fff;
        }
        
        .form-submit.cancel:hover {
            background-color: #555;
            color: #fff;
        }
        
        .admin-form {
            background-color: #222;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-top: 3px solid #14ff72;
        }
        
        .form-title {
            color: #14ff72;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: fadeOut 5s forwards;
            animation-delay: 3s;
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            color: #2ecc71;
        }
        
        .alert-error {
            background-color: rgba(231, 76, 60, 0.2);
            border: 1px solid #e74c3c;
            color: #e74c3c;
        }
        
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0; height: 0; padding: 0; margin: 0; border: 0;}
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-active {
            background-color: #2ecc71;
            color: #fff;
        }
        
        .status-banned {
            background-color: #e74c3c;
            color: #fff;
        }
        
        .status-admin {
            background-color: #9b59b6;
            color: #fff;
        }
        
        .status-user {
            background-color: #3498db;
            color: #fff;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
            }
            
            .modal-content {
                width: 90%;
            }
            
            .admin-table {
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
        
        /* Add Button Styles */
        .add-button {
            background-color: #14ff72;
            color: #000;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.3);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .hidden {
            display: none;
        }
        
        /* Custom File Input */
        .file-upload-container {
            border: 2px dashed #14ff72;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 15px;
            background-color: rgba(20, 255, 114, 0.05);
            transition: all 0.3s ease;
        }
        
        .file-upload-container:hover {
            background-color: rgba(20, 255, 114, 0.1);
            border-color: #0ce665;
        }
        
        .file-upload-container i {
            font-size: 36px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .file-upload-container p {
            margin: 5px 0;
            color: #fff;
        }
        
        .file-upload-container p.small {
            font-size: 12px;
            color: #aaa;
        }
        
        #imagePreview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <nav class="nav-links">
            <div class="logo">🌿 ECO-FORCES ADMIN</div>
            <div class="hamburger" onclick="toggleMenu()">☰</div>
            <ul class="menu">
                <li><a href="javascript:void(0);" onclick="logoutUser()">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Control Panel</h1>
            <p>Welcome, <?php echo getCurrentUsername(); ?></p>
        </div>
        
        <?php if (!empty($success_message)): ?>
        <div class="alert alert-success">
            <?php echo $success_message; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
        <div class="alert alert-error">
            <?php echo $error_message; ?>
        </div>
        <?php endif; ?>
        
        <div class="admin-nav">
            <button class="nav-btn active" data-section="users-section">User Management</button>
            <button class="nav-btn" data-section="products-section">EcoMart Listings</button>
            <button class="nav-btn" data-section="posts-section">Forum Posts</button>
            <button class="nav-btn" data-section="programs-section">Programs</button>
            <button class="nav-btn" data-section="pickups-section">Pickup Requests</button>
            
        </div>
        
        <!-- Users Section -->
        <div id="users-section" class="admin-section active">
            <div class="section-header">
                <h2>User Management</h2>
                <button class="add-button" data-form="user-form" title="Add New User">+</button>
            </div>
            
            <div class="admin-form hidden" id="user-form">
                <div class="form-title">Create a New User</div>
                <form method="post">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_user" class="form-submit">Add User</button>
                        <button type="button" class="form-submit cancel form-cancel-btn" data-form="user-form">Cancel</button>
                    </div>
                </form>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Eco Points</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['eco_xp']; ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $user['account_status']; ?>">
                                <?php echo ucfirst($user['account_status']); ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <button class="btn btn-edit" onclick="openEditUserModal(<?php echo htmlspecialchars(json_encode($user)); ?>)">Edit</button>
                            
                            <?php if ($user['role'] !== 'admin'): ?>
                                <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <button type="submit" name="delete_user" class="btn btn-delete">Delete</button>
                                </form>
                                
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                    <input type="hidden" name="current_status" value="<?php echo $user['account_status']; ?>">
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Products Section -->
        <div id="products-section" class="admin-section">
            <div class="section-header">
                <h2>EcoMart Listings</h2>
            </div>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Seller</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['product_id']; ?></td>
                        <td><?php echo $product['product_name']; ?></td>
                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                        <td><?php echo $product['category']; ?></td>
                        <td><?php echo $product['username']; ?></td>
                        <td class="action-buttons">
                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                <button type="submit" name="delete_product" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Forum Posts Section -->
        <div id="posts-section" class="admin-section">
            <div class="section-header">
                <h2>Forum Posts</h2>
                <button class="add-button" data-form="post-form" title="Add New Post">+</button>
            </div>
            
            <div class="admin-form hidden" id="post-form">
                <div class="form-title">Create a New Forum Post</div>
                <form method="post">
                    <div class="form-group">
                        <label for="post_title">Post Title</label>
                        <input type="text" id="post_title" name="post_title" required>
                    </div>
                    <div class="form-group">
                        <label for="post_content">Post Content</label>
                        <textarea id="post_content" name="post_content" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="post_category">Category</label>
                        <input type="text" id="post_category" name="post_category" required>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_post" class="form-submit">Add Post</button>
                        <button type="button" class="form-submit cancel form-cancel-btn" data-form="post-form">Cancel</button>
                    </div>
                </form>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo $post['post_id']; ?></td>
                        <td><?php echo $post['title']; ?></td>
                        <td><?php echo $post['username']; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($post['time_stamp'])); ?></td>
                        <td class="action-buttons">
                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                <input type="hidden" name="post_id" value="<?php echo $post['post_id']; ?>">
                                <button type="submit" name="delete_post" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Programs Section -->
        <div id="programs-section" class="admin-section">
            <div class="section-header">
                <h2>Programs</h2>
                <button class="add-button" data-form="program-form" title="Add New Program">+</button>
            </div>
            
            <div class="admin-form hidden" id="program-form">
                <div class="form-title">Create a New Program</div>
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="program_name">Program Name</label>
                        <input type="text" id="program_name" name="program_name" required>
                    </div>
                    <div class="form-group">
                        <label for="program_info">Program Info</label>
                        <textarea id="program_info" name="program_info" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="program_xp">Program XP</label>
                        <input type="number" id="program_xp" name="program_xp" required>
                    </div>
                    <div class="form-group">
                        <label for="program_datetime">Program Date and Time</label>
                        <input type="datetime-local" id="program_datetime" name="program_datetime" required>
                    </div>
                    <div class="form-group">
                        <label for="program_location">Program Location</label>
                        <input type="text" id="program_location" name="program_location" required>
                    </div>
                    <div class="form-group">
                        <label for="program_reward_code">Program Reward Code</label>
                        <input type="text" id="program_reward_code" name="program_reward_code" required>
                    </div>
                    <div class="form-group">
                        <label for="program_media">Program Media</label>
                        <div class="file-upload-container" onclick="document.getElementById('program_media').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload image or drag and drop</p>
                            <p class="small">(JPG, JPEG, PNG, GIF files only, max 10MB)</p>
                        </div>
                        <input type="file" id="program_media" name="program_media" style="display: none;" accept="image/*" onchange="previewProgramImage(this)">
                        <img id="programImagePreview" src="#" alt="Program Image Preview" style="display: none; max-width: 100%; max-height: 200px; margin-top: 15px; border-radius: 4px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_program" class="form-submit">Add Program</button>
                        <button type="button" class="form-submit cancel form-cancel-btn" data-form="program-form">Cancel</button>
                    </div>
                </form>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Date and Time</th>
                        <th>XP</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($programs as $program): ?>
                    <tr>
                        <td><?php echo $program['program_id']; ?></td>
                        <td><?php echo $program['program_name']; ?></td>
                        <td><?php echo $program['program_location']; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($program['program_datetime'])); ?></td>
                        <td><?php echo $program['program_xp']; ?></td>
                        <td class="action-buttons">
                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this program?');">
                                <input type="hidden" name="program_id" value="<?php echo $program['program_id']; ?>">
                                <button type="submit" name="delete_program" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pickups Section -->
        <div id="pickups-section" class="admin-section">
            <div class="section-header">
                <h2>Pickup Requests</h2>
                <button class="add-button" data-form="pickup-form" title="Add New Pickup Request">+</button>
            </div>
            
            <div class="admin-form hidden" id="pickup-form">
                <div class="form-title">Create a New Pickup Request</div>
                <form method="post">
                    <div class="form-group">
                        <label for="pickup_location">Location</label>
                        <input type="text" id="pickup_location" name="pickup_location" required>
                    </div>
                    <div class="form-group">
                        <label for="pickup_date">Date</label>
                        <input type="date" id="pickup_date" name="pickup_date" required>
                    </div>
                    <div class="form-group">
                        <label for="pickup_time">Time</label>
                        <input type="time" id="pickup_time" name="pickup_time" required>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="add_pickup" class="form-submit">Add Pickup</button>
                        <button type="button" class="form-submit cancel form-cancel-btn" data-form="pickup-form">Cancel</button>
                    </div>
                </form>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pickups as $pickup): ?>
                    <tr>
                        <td><?php echo $pickup['pickup_id']; ?></td>
                        <td><?php echo $pickup['pickup_location']; ?></td>
                        <td><?php echo date('Y-m-d', strtotime($pickup['pickup_date'])); ?></td>
                        <td><?php echo $pickup['pickup_time']; ?></td>
                        <td class="action-buttons">
                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this pickup request?');">
                                <input type="hidden" name="pickup_id" value="<?php echo $pickup['pickup_id']; ?>">
                                <button type="submit" name="delete_pickup" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Edit User Modal -->
        <div id="editUserModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('editUserModal')">&times;</span>
                <h2>Edit User</h2>
                <form method="post" id="editUserForm">
                    <input type="hidden" id="edit_user_id" name="user_id">
                    
                    <div class="form-group">
                        <label for="edit_username">Username</label>
                        <input type="text" id="edit_username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_eco_xp">Eco Points</label>
                        <input type="number" id="edit_eco_xp" name="eco_xp" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_account_status">Account Status</label>
                        <select id="edit_account_status" name="account_status">
                            <option value="active">Active</option>
                            <option value="banned">Banned</option>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                        <button type="button" id="reset_profile_pic_btn" class="form-submit" onclick="resetProfilePic()">Reset Profile Picture</button>
                        <button type="button" id="reset_password_btn" class="form-submit" onclick="resetPassword()">Reset Password</button>
                    </div>
                    
                    <button type="submit" name="edit_user" class="form-submit">Update User</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Navigation between sections
        document.querySelectorAll('.nav-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons and sections
                document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.admin-section').forEach(section => section.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Show corresponding section
                const sectionId = this.getAttribute('data-section');
                document.getElementById(sectionId).classList.add('active');
            });
        });
        
        // Open edit user modal
        function openEditUserModal(user) {
            document.getElementById('edit_user_id').value = user.user_id;
            document.getElementById('edit_username').value = user.username;
            document.getElementById('edit_eco_xp').value = user.eco_xp;
            document.getElementById('edit_account_status').value = user.account_status;
            
            // Store username in a data attribute for the reset password function
            document.getElementById('reset_password_btn').setAttribute('data-username', user.username);
            
            document.getElementById('editUserModal').style.display = 'block';
        }
        
        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        };
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);
        
        // Show/hide forms
        document.querySelectorAll('.add-button').forEach(button => {
            button.addEventListener('click', function() {
                const formId = this.getAttribute('data-form');
                document.getElementById(formId).classList.toggle('hidden');
            });
        });
        
        document.querySelectorAll('.form-cancel-btn').forEach(button => {
            button.addEventListener('click', function() {
                const formId = this.getAttribute('data-form');
                document.getElementById(formId).classList.add('hidden');
            });
        });
        
        function previewProgramImage(input) {
            const preview = document.getElementById('programImagePreview');
            const file = input.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            
            reader.readAsDataURL(file);
        }
        
        function previewProductImage(input) {
            const preview = document.getElementById('productImagePreview');
            const file = input.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            
            reader.readAsDataURL(file);
        }
        
        // Function to reset profile picture
        function resetProfilePic() {
            if (confirm('Are you sure you want to reset this user\'s profile picture?')) {
                const userId = document.getElementById('edit_user_id').value;
                
                // Create and submit a form to reset profile picture
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;
                
                const resetInput = document.createElement('input');
                resetInput.type = 'hidden';
                resetInput.name = 'reset_profile_pic';
                resetInput.value = '1';
                
                form.appendChild(userIdInput);
                form.appendChild(resetInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Function to reset password
        function resetPassword() {
            const username = document.getElementById('reset_password_btn').getAttribute('data-username');
            if (confirm('Are you sure you want to reset this user\'s password to \'' + username + '123\'?')) {
                const userId = document.getElementById('edit_user_id').value;
                
                // Create and submit a form to reset password
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;
                
                const usernameInput = document.createElement('input');
                usernameInput.type = 'hidden';
                usernameInput.name = 'username';
                usernameInput.value = username;
                
                const resetInput = document.createElement('input');
                resetInput.type = 'hidden';
                resetInput.name = 'reset_password';
                resetInput.value = '1';
                
                form.appendChild(userIdInput);
                form.appendChild(usernameInput);
                form.appendChild(resetInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
Update on 2024-11-10 10:36:18
Update on 2024-11-21 19:58:53
Update on 2025-02-20 09:56:02
