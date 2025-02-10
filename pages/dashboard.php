<?php
// Include necessary files
require_once 'connection.php'; // Make sure this is the correct path to your database connection file
require_once 'session_manager.php'; // Include the session manager

// Start error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in using the function from session_manager.php
if (!isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Get user information from session manager functions
$username = getCurrentUsername();
$user_id = getCurrentUserId();
$eco_xp = getCurrentUserEcoXP();

// Get user information
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM user_profile WHERE user_id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user_data = $user_result->fetch_assoc();

// Function to check if profile picture exists and return appropriate path
function getProfilePicturePath($path) {
    if (empty($path)) {
        return false;
    }
    
    // Check if the path already has "../" at the beginning
    $display_path = (strpos($path, "../") === 0) ? $path : "../" . $path;
    
    // Check if file exists
    if (file_exists($display_path)) {
        return $display_path;
    }
    
    return false;
}

// Debug profile picture path
if (isset($user_data['profile_pic_path'])) {
    $profile_pic_path = $user_data['profile_pic_path'];
    $display_path = getProfilePicturePath($profile_pic_path);
    $file_exists = $display_path ? "File exists" : "File does not exist";
    echo "<script>console.log('Profile pic path: " . $profile_pic_path . ", Display path: " . ($display_path ?: "Not found") . ", " . $file_exists . "')</script>";
}

// Process profile picture upload
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    // Create upload directory if it doesn't exist
    $upload_dir = "../medias/profile_pic/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Get file information
    $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
    
    // Validate file extension
    if (in_array(strtolower($file_extension), $allowed_extensions)) {
        // Check file size (limit to 5MB)
        if ($_FILES['profile_picture']['size'] <= 5242880) {
            // Create unique filename
            $new_filename = $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            $db_path = "medias/profile_pic/" . $new_filename; // Store relative path in database without "../"
            
            // Debug upload information
            echo "<script>console.log('Upload attempt: " . $upload_path . "')</script>";
            
            // Move uploaded file
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                // Delete old profile picture if it exists
                if (!empty($user_data['profile_pic_path'])) {
                    $old_pic_path = "../" . $user_data['profile_pic_path'];
                    if (file_exists($old_pic_path)) {
                        unlink($old_pic_path);
                        echo "<script>console.log('Deleted old profile picture: " . $old_pic_path . "')</script>";
                    }
                }
                
                // Update database with new profile picture path
                $update_pic_query = "UPDATE user_profile SET profile_pic_path = ? WHERE user_id = ?";
                $stmt = $conn->prepare($update_pic_query);
                $stmt->bind_param("si", $db_path, $user_id);
                
                if ($stmt->execute()) {
                    // Update the user data array with the new path
                    $user_data['profile_pic_path'] = $db_path;
                    
                    // Update session with new profile picture
                    refreshUserSession();
                    
                    // Set success message
                    $_SESSION['profile_success'] = "Profile picture updated successfully!";
                    
                    // Redirect to refresh the page
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $_SESSION['profile_error'] = "Error updating profile picture in database: " . $stmt->error;
                }
            } else {
                $_SESSION['profile_error'] = "Error uploading file. Please try again.";
            }
        } else {
            $_SESSION['profile_error'] = "File is too large. Maximum size is 5MB.";
        }
    } else {
        $_SESSION['profile_error'] = "Invalid file type. Please upload a JPG, JPEG, PNG, or GIF file.";
    }
}

// Process profile update
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $update_profile_query = "UPDATE user_profile SET username = ?, email = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_profile_query);
    $stmt->bind_param("ssi", $name, $email, $user_id);
    $stmt->execute();

    // Refresh user data
    $stmt = $conn->prepare($user_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user_data = $user_result->fetch_assoc();
}

// Process reward code entry
if (isset($_POST['submit_code'])) {
    $reward_code = $_POST['reward_code'];

    // Check if the code exists in green_programs
    $code_query = "SELECT * FROM green_programs WHERE program_reward_code = ?";
    $stmt = $conn->prepare($code_query);
    $stmt->bind_param("s", $reward_code);
    $stmt->execute();
    $code_result = $stmt->get_result();

    if ($code_result->num_rows > 0) {
        $program_data = $code_result->fetch_assoc();
        $program_id = $program_data['program_id'];
        $program_xp = $program_data['program_xp'];

        // Check if user has already used this code
        $check_participation = "SELECT * FROM user_program_participation WHERE user_id = ? AND program_id = ?";
        $stmt = $conn->prepare($check_participation);
        $stmt->bind_param("ii", $user_id, $program_id);
        $stmt->execute();
        $participation_result = $stmt->get_result();

        if ($participation_result->num_rows == 0) {
            // Add participation record
            $add_participation = "INSERT INTO user_program_participation (user_id, program_id) VALUES (?, ?)";
            $stmt = $conn->prepare($add_participation);
            $stmt->bind_param("ii", $user_id, $program_id);
            $stmt->execute();

            // Add XP to user profile
            $update_xp = "UPDATE user_profile SET eco_xp = eco_xp + ? WHERE user_id = ?";
            $stmt = $conn->prepare($update_xp);
            $stmt->bind_param("ii", $program_xp, $user_id);
            $stmt->execute();

            $success_message = "Code redeemed successfully! You earned " . $program_xp . " Eco Points.";

            // Refresh user data
            $stmt = $conn->prepare($user_query);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user_result = $stmt->get_result();
            $user_data = $user_result->fetch_assoc();
        } else {
            $error_message = "You have already used this code.";
        }
    } else {
        $error_message = "Invalid reward code.";
    }
}

// Get user orders
$orders_query = "SELECT o.*, SUM(p.price) as total FROM orders o 
                JOIN cart_items ci ON o.cart_id = ci.cart_id
                JOIN product p ON ci.product_id = p.product_id
                WHERE o.user_id = ?
                GROUP BY o.order_id
                ORDER BY o.order_date DESC";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();

// Get user activities (program participations and purchases)
$activities_query = "
    SELECT 'program' AS type, 
       gp.program_name AS name, 
       gp.program_datetime AS date, 
       gp.program_xp AS points
FROM user_program_participation upp
JOIN green_programs gp ON upp.program_id = gp.program_id
WHERE upp.user_id = ?

UNION

SELECT 
    'order' AS type, 
    o.order_id AS name, 
    o.order_date AS date, 
    o.total_price AS points
FROM orders o
WHERE o.user_id = ?

ORDER BY date DESC;
";
$stmt = $conn->prepare($activities_query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$activities_result = $stmt->get_result();

// Determine user rank based on eco_xp
$eco_xp = $user_data['eco_xp'];
$rank = '';
$next_rank = '';
$progress = 0;

if ($eco_xp < 101) {
    $rank = 'Eco Rookie';
    $next_rank = 'Eco Guardian';
    $progress = ($eco_xp / 100) * 100;
} elseif ($eco_xp < 301) {
    $rank = 'Eco Guardian';
    $next_rank = 'Eco Warrior';
    $progress = (($eco_xp - 100) / 200) * 100;
} elseif ($eco_xp < 601) {
    $rank = 'Eco Warrior';
    $next_rank = 'Eco Master';
    $progress = (($eco_xp - 300) / 300) * 100;
} elseif ($eco_xp < 1001) {
    $rank = 'Eco Master';
    $next_rank = 'Eco Legend';
    $progress = (($eco_xp - 600) / 400) * 100;
} else {
    $rank = 'Eco Legend';
    $next_rank = 'Max Rank';
    $progress = 100;
}

// Set rank badge image
$rank_badge = '../medias/rank/rookie-badge.png';
if ($rank === 'Eco Guardian') {
    $rank_badge = '../medias/rank/guardian-badge.png';
} elseif ($rank === 'Eco Warrior') {
    $rank_badge = '../medias/rank/warrior-badge.png';
} elseif ($rank === 'Eco Master') {
    $rank_badge = '../medias/rank/master-badge.png';
} elseif ($rank === 'Eco Legend') {
    $rank_badge = '../medias/rank/legend-badge.png';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces | Dashboard</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/dashboard.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <style>
        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: relative;
        }
        .alert-danger {
            background-color: #3a1515;
            color: #ff6b6b;
            border-left: 4px solid #d32f2f;
        }
        .alert-success {
            background-color: #1a2e1c;
            color: #4CAF50;
            border-left: 4px solid #2e7d32;
        }

        /* Edit profile image button */
        .edit-image-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #14ff72;
            color: #000;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .edit-image-btn:hover {
            background: #0ce665;
            transform: scale(1.1);
        }
        
        .profile-form {
            margin-top: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #ccc;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #444;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            background-color: #333;
            color: #fff;
        }
        
        .form-group input:focus {
            border-color: #14ff72;
            outline: none;
        }
        
        .edit-profile-btn, .save-profile-btn, .cancel-edit-btn, .change-password-btn {
            background: #14ff72;
            color: #000;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .edit-profile-btn i, .save-profile-btn i, .cancel-edit-btn i, .change-password-btn i {
            margin-right: 5px;
        }
        
        .edit-profile-btn:hover, .save-profile-btn:hover, .change-password-btn:hover {
            background: #0ce665;
        }
        
        .cancel-edit-btn {
            background: #ff4444;
            margin-left: 10px;
        }
        
        .cancel-edit-btn:hover {
            background: #d32f2f;
        }
        
        .change-password-btn {
            margin-top: 10px;
            width: 100%;
        }

        /* Program Reward Points Section */
        .reward-points-section {
            background: #222;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            margin-top: 20px;
        }
        
        .reward-points-section h2 {
            color: #fff;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #14ff72;
            padding-bottom: 8px;
        }
        .reward-form {
            margin-top: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .reward-form input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 14px;
            background-color: #333;
            color: #fff;
        }
        .reward-form button {
            background: #14ff72;
            color: #000;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: auto;
            margin-top: 10px;
        }
        .reward-form button:hover {
            background: #0ce665;
        }
        .reward-success {
            background-color: #1a2e1c;
            color: #4CAF50;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 14px;
            border-left: 3px solid #2e7d32;
        }
        
        /* Orders Section */
        .orders-section {
            background: #222;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        .orders-section h2 {
            color: #fff;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #14ff72;
            padding-bottom: 8px;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .orders-table th {
            text-align: left;
            padding: 10px;
            border-bottom: 2px solid #444;
            color: #ccc;
            font-weight: 600;
        }
        .orders-table td {
            padding: 10px;
            border-bottom: 1px solid #333;
            color: #ddd;
        }
        .order-id {
            font-weight: 600;
            color: #fff;
        }
        .order-date {
            color: #aaa;
        }
        .order-total {
            font-weight: 600;
            color: #14ff72;
        }
        .order-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending {
            background-color: #3a2e15;
            color: #ffa726;
        }
        .status-completed {
            background-color: #1a2e1c;
            color: #4CAF50;
        }
        .status-shipped {
            background-color: #162a47;
            color: #64b5f6;
        }

        /* Enhanced Modal Styling */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: 1000;
            overflow: auto;
        }
        .modal-content {
            background: #222;
            width: 90%;
            max-width: 400px;
            margin: 15% auto;
            padding: 20px;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.4);
        }
        
        /* Mobile responsiveness for modal */
        @media screen and (max-width: 480px) {
            .modal-content {
                width: 95%;
                max-width: none;
                margin: 10% auto;
                padding: 15px 10px;
                border-radius: 8px;
            }
            .form-group input {
                padding: 10px 8px;
                font-size: 14px;
            }
            .form-group label {
                font-size: 14px;
            }
            .password-requirements small {
                font-size: 12px;
            }
            .submit-btn {
                padding: 10px;
                font-size: 14px;
            }
            .modal-content h2 {
                font-size: 18px;
                margin-bottom: 15px;
                padding-bottom: 8px;
            }
            .close {
                right: 15px;
                top: 10px;
            }
        }
        
        /* Extra small devices */
        @media screen and (max-width: 360px) {
            .modal-content {
                width: 98%;
                padding: 10px 8px;
                margin: 5% auto;
            }
            .form-group {
                margin-bottom: 15px;
            }
            .form-group input {
                padding: 8px 6px;
            }
            .password-requirements small {
                font-size: 11px;
            }
            .modal-content h2 {
                font-size: 16px;
                margin-bottom: 10px;
            }
        }
        
        .modal-content h2 {
            color: #fff;
            margin-bottom: 20px;
            font-size: 20px;
            text-align: center;
            border-bottom: 2px solid #14ff72;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ccc;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            background-color: #333;
            color: #fff;
        }
        .form-group input:focus {
            border-color: #14ff72;
            outline: none;
            box-shadow: 0 0 0 2px rgba(20, 255, 114, 0.2);
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #14ff72;
            color: #000;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        .submit-btn:hover {
            background: #0ce665;
        }
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
            transition: color 0.3s;
        }
        .close:hover {
            color: #333;
        }

        /* Collapsible Sections */
        .collapsible-section {
            background: #333;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .section-header {
            background: #444;
            padding: 15px 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #555;
            transition: background-color 0.3s;
        }
        
        .section-header:hover {
            background: #555;
        }
        
        .section-header h2 {
            margin: 0;
            color: #fff;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        
        .section-header h2 i {
            margin-right: 10px;
            color: #14ff72;
        }
        
        .section-header .toggle-icon {
            font-size: 16px;
            color: #666;
            transition: transform 0.3s;
        }
        
        .section-content {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out, padding 0.3s ease-out;
        }
        
        .section-expanded .section-content {
            max-height: 1000px;
            padding: 20px;
            transition: max-height 0.5s ease-in, padding 0.3s ease-in;
        }
        
        .section-expanded .toggle-icon {
            transform: rotate(180deg);
        }

        /* Activity Log Styling */
        .activity-log {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .activity-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #333;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            background: #1a2e1c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .activity-icon i {
            color: #14ff72;
            font-size: 16px;
        }
        
        .activity-details {
            flex: 1;
        }
        
        .activity-details p {
            margin: 0 0 5px 0;
            font-weight: 500;
            color: #fff;
        }
        
        .activity-date {
            font-size: 12px;
            color: #777;
            margin-right: 10px;
        }
        
        .activity-points {
            font-size: 12px;
            color: #14ff72;
            font-weight: 600;
        }
        
        .no-activity, .no-orders {
            color: #777;
            text-align: center;
            padding: 20px 0;
        }
        
        .rank-details {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #333;
        }
        
        .rank-info-section {
            margin-bottom: 15px;
        }
        
        .rank-info-section h4 {
            color: #14ff72;
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .rank-info-section ul {
            padding-left: 20px;
        }
        
        .rank-info-section li {
            margin-bottom: 8px;
            color: #ccc;
            font-size: 14px;
        }
        
        .rank-card {
            background: #333;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }

        /* Eco Points Card */
        .eco-points-card {
            background: #222;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .points-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        
        .points-header i {
            color: #14ff72;
            font-size: 24px;
            margin-right: 10px;
        }
        
        .points-header h3 {
            color: #fff;
            margin: 0;
            font-size: 18px;
        }
        
        .info-icon {
            margin-left: 10px;
            color: #14ff72;
            cursor: pointer;
        }
        
        .points-value {
            font-size: 48px;
            font-weight: 700;
            color: #14ff72;
        }
        
        /* Rank Card */
        .rank-card {
            background: #222;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            text-align: center;
        }
        
        .rank-card h3 {
            color: #fff;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 2px solid #14ff72;
            padding-bottom: 10px;
        }
        
        .rank-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .rank-badge img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }
        
        .rank-name {
            font-size: 20px;
            font-weight: 600;
            color: #14ff72;
        }
        
        .progress-container {
            margin-bottom: 20px;
        }
        
        .progress-bar {
            height: 10px;
            background: #333;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 5px;
        }
        
        .progress {
            height: 100%;
            background: #14ff72;
            border-radius: 5px;
        }
        
        .progress-text {
            font-size: 12px;
            color: #ccc;
        }
        
        .no-activity, .no-orders {
            text-align: center;
            padding: 20px;
            color: #aaa;
            font-style: italic;
        }
        
        /* Password Requirements Styling */
        .password-requirements {
            font-size: 12px;
            color: #14ff72;
            margin-bottom: 10px;
        }
        
        .password-requirements small.valid {
            color: #14ff72;
        }
        .password-requirements small.invalid {
            color: #ff3333;
        }
    </style>
</head>

<body>
    <header>
        <nav class="nav-links">
            <div class="logo">🌿 ECO-FORCES</div>
            <div class="hamburger" onclick="toggleMenu()">☰</div>
            <div class="nav-items">
                <a href="../index.php">Home</a>
                <a href="about.php">About</a>
                <div class="dropdown">
                    <a href="#" class="features-menu">Our Initiatives ▼</a>
                    <div class="dropdown-content">
                        <a href="ecomart.php">Ecomart</a>
                        <a href="ecoprogram.php">EcoProgram</a>
                        <a href="ecopickup.php">EcoPickup</a>
                        <a href="ecoforum.php">EcoForum</a>
                    </div>
                </div>
                <a href="cart.php">Cart</a>
                <div class="dropdown user-profile-dropdown">
                    <a href="#" class="user-profile">
                        <?php 
                        // Get profile picture for navigation
                        $nav_profile_pic = getProfilePicturePath($user_data['profile_pic_path']);
                        $use_nav_text_avatar = !$nav_profile_pic;
                        
                        // Get first letter of username for text avatar
                        $nav_first_letter = strtoupper(substr($user_data['username'], 0, 1));
                        ?>
                        
                        <?php if (!$use_nav_text_avatar): ?>
                        <img src="<?php echo $nav_profile_pic; ?>" alt="User Profile" class="profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                        <?php else: ?>
                        <div class="nav-text-avatar profile-img" 
                            style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                            <?php echo $nav_first_letter; ?>
                        </div>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-content profile-dropdown-content">
                        <a href="dashboard.php" class="active">My Profile</a>
                        <a href="logout.php" class="logout-btn">Logout</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div class="container" style="padding-top: 80px;">
        <div class="dashboard-container">
            <!-- Left Column - Profile Section -->
            <div class="profile-section">
                <div class="profile-header">
                    <h2>My Profile</h2>
                    <button class="edit-profile-btn" id="editProfileBtn">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
                <div class="profile-image-container">
                    <?php 
                    // Get profile picture for profile section
                    $profile_pic = getProfilePicturePath($user_data['profile_pic_path']);
                    $use_text_avatar = !$profile_pic;
                    
                    // Get first letter of username for text avatar
                    $first_letter = strtoupper(substr($user_data['username'], 0, 1));
                    
                    // Debug profile image
                    echo "<script>console.log('Profile section image: " . ($profile_pic ?: "Using text avatar") . "')</script>";
                    ?>
                    
                    <?php if (!$use_text_avatar): ?>
                    <img src="<?php echo $profile_pic; ?>" alt="Profile Picture" id="profileImage">
                    <?php else: ?>
                    <div class="text-avatar" id="profileImage">
                        <?php echo $first_letter; ?>
                    </div>
                    <?php endif; ?>
                    
                    <label for="imageUpload" class="edit-image-btn">
                        <i class="fas fa-edit"></i>
                    </label>
                    <form id="uploadForm" method="post" enctype="multipart/form-data" style="display: none;">
                        <input type="file" id="imageUpload" name="profile_picture" accept="image/jpeg,image/png,image/gif"
                            onchange="validateAndSubmitImage()">
                    </form>
                </div>

                <form id="profileForm" class="profile-form" method="post" action="dashboard.php">
                    <div class="form-group">
                        <label for="name">Username</label>
                        <input type="text" id="name" name="name"
                            value="<?php echo htmlspecialchars($user_data['username']); ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo htmlspecialchars($user_data['email']); ?>" readonly>
                    </div>

                    <input type="hidden" name="update_profile" value="1">
                    <button type="submit" class="save-profile-btn" id="saveProfileBtn" style="display: none;">Save
                        Changes</button>
                    <button type="button" class="cancel-edit-btn" id="cancelEditBtn"
                        style="display: none;">Cancel</button>
                    <button type="button" class="change-password-btn" id="changePasswordBtn">Change Password</button>
                </form>

                <!-- Display profile update messages -->
                <?php if (isset($_SESSION['profile_success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['profile_success']; ?>
                    <?php unset($_SESSION['profile_success']); ?>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['profile_error'])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION['profile_error']; ?>
                    <?php unset($_SESSION['profile_error']); ?>
                </div>
                <?php endif; ?>

                <div class="reward-points-section">
                    <h2>Program Reward Points</h2>
                    <form id="rewardCodeForm" method="post" action="dashboard.php" class="reward-form">
                        <input type="text" id="rewardCode" name="reward_code" placeholder="Enter reward code">
                        <button type="submit" name="submit_code" class="submit-btn">Enter</button>
                        <?php if (isset($success_message)): ?>
                            <div class="reward-success"><?php echo $success_message; ?></div>
                        <?php endif; ?>
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Middle Column - Activity Log and Orders -->
            <div class="activity-section">
                <div class="collapsible-section section-expanded">
                    <div class="section-header">
                        <h2><i class="fas fa-history"></i> Activity Log</h2>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="section-content">
                        <?php if ($activities_result->num_rows > 0): ?>
                            <?php while ($activity = $activities_result->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?php if ($activity['type'] == 'program'): ?>
                                            <i class="fas fa-leaf"></i>
                                        <?php else: ?>
                                            <i class="fas fa-shopping-bag"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="activity-details">
                                        <?php if ($activity['type'] == 'program'): ?>
                                            <p>Joined <?php echo htmlspecialchars($activity['name']); ?></p>
                                        <?php else: ?>
                                            <p>Purchased <?php echo htmlspecialchars($activity['name']); ?></p>
                                        <?php endif; ?>
                                        <span
                                            class="activity-date"><?php echo date('F j, Y', strtotime($activity['date'])); ?></span>
                                        <span class="activity-points">+<?php echo $activity['points']; ?> points</span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="no-activity">No recent activity found.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="collapsible-section">
                    <div class="section-header">
                        <h2><i class="fas fa-shopping-cart"></i> My Orders</h2>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="section-content">
                        <?php if ($orders_result->num_rows > 0): ?>
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                                        <tr>
                                            <td class="order-id">#<?php echo $order['order_id']; ?></td>
                                            <td class="order-date"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                            <td class="order-total">$<?php echo number_format($order['total'], 2); ?></td>
                                            <td>
                                                <span class="order-status status-<?php echo strtolower($order['order_status']); ?>">
                                                    <?php echo $order['order_status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="no-orders">No orders found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column - Rank Info -->
            <div class="rank-section">
                <div class="eco-points-card">
                    <div class="points-header">
                        <i class="fas fa-leaf"></i>
                        <h3>Eco Points:</h3>
                        <span class="info-icon" title="Learn more about Eco Points">
                            <i class="fas fa-info-circle"></i>
                        </span>
                    </div>
                    <div class="points-value"><?php echo $user_data['eco_xp']; ?></div>
                </div>

                <div class="rank-card">
                    <h3>Eco Rank</h3>
                    <div class="rank-badge">
                        <img src="<?php echo $rank_badge; ?>" alt="Rank Badge">
                        <span class="rank-name"><?php echo $rank; ?></span>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar">
                            <div class="progress" style="width: <?php echo $progress; ?>%"></div>
                        </div>
                        <span class="progress-text">Progress to next rank</span>
                    </div>
                    
                    <div class="rank-details">
                        <div class="rank-info-section">
                            <h4>How to get points</h4>
                            <ul>
                                <li>Join environmental programs (+100 points)</li>
                                <li>Purchase eco-friendly products (+50 points)</li>
                            </ul>
                        </div>
                        
                        <div class="rank-info-section">
                            <h4>How rank works</h4>
                            <ul>
                                <li>Eco Rookie: 0 - 100 points</li>
                                <li>Eco Guardian: 101 - 300 points</li>
                                <li>Eco Warrior: 301 - 600 points</li>
                                <li>Eco Master: 601 - 1000 points</li>
                                <li>Eco Legend: 1001+ points</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Change Modal -->
    <div id="passwordModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Change Password</h2>
            <?php if (isset($_SESSION['password_error'])): ?>
                <div class="alert alert-danger">
                    <?php echo $_SESSION['password_error']; ?>
                    <?php unset($_SESSION['password_error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['password_success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['password_success']; ?>
                    <?php unset($_SESSION['password_success']); ?>
                </div>
            <?php endif; ?>
            <form id="passwordForm" action="../phpfunctions/change_password.php" method="post">
                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" id="currentPassword" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword" name="new_password" required>
                </div>
                <div class="password-requirements">
                    <small id="length-check">✖ Password must be at least 8 characters long</small><br>
                    <small id="special-check">✖ Password must contain at least one special character</small>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                    <span id="password-match-message" style="color: red; display: none;">Passwords do not match</span>
                </div>
                <button type="submit" class="submit-btn">Update Password</button>
            </form>
        </div>
    </div>

    <script src="../javascripts/script.js"></script>
    <script>
        // Toggle collapsible sections
        document.querySelectorAll('.section-header').forEach(header => {
            header.addEventListener('click', function() {
                const section = this.parentElement;
                section.classList.toggle('section-expanded');
                const icon = this.querySelector('.toggle-icon');
                icon.style.transform = section.classList.contains('section-expanded') ? 'rotate(180deg)' : 'rotate(0)';
            });
        });

        // Edit profile functionality
        const editProfileBtn = document.getElementById('editProfileBtn');
        const saveProfileBtn = document.getElementById('saveProfileBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');

        editProfileBtn.addEventListener('click', function() {
            nameInput.readOnly = false;
            emailInput.readOnly = false;
            nameInput.focus();
            editProfileBtn.style.display = 'none';
            saveProfileBtn.style.display = 'inline-block';
            cancelEditBtn.style.display = 'inline-block';
        });

        cancelEditBtn.addEventListener('click', function() {
            nameInput.readOnly = true;
            emailInput.readOnly = true;
            nameInput.value = '<?php echo htmlspecialchars($user_data['username']); ?>';
            emailInput.value = '<?php echo htmlspecialchars($user_data['email']); ?>';
            editProfileBtn.style.display = 'inline-block';
            saveProfileBtn.style.display = 'none';
            cancelEditBtn.style.display = 'none';
        });

        // Password modal functionality
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('passwordModal');
            const changePasswordBtn = document.getElementById('changePasswordBtn');
            const closeBtn = document.querySelector('.close');
            
            // Password validation
            const newPasswordInput = document.getElementById('newPassword');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const passwordMatchMessage = document.getElementById('password-match-message');
            const passwordForm = document.getElementById('passwordForm');
            const lengthCheck = document.getElementById('length-check');
            const specialCheck = document.getElementById('special-check');
            
            // Add styles for validation indicators
            document.head.insertAdjacentHTML('beforeend', `
                <style>
                    .password-requirements small.valid {
                        color: #14ff72;
                    }
                    .password-requirements small.invalid {
                        color: #ff3333;
                    }
                    .password-requirements {
                        margin-bottom: 15px;
                    }
                </style>
            `);
            
            // Set initial classes
            lengthCheck.classList.add('invalid');
            specialCheck.classList.add('invalid');
            
            // Real-time password validation
            newPasswordInput.addEventListener('input', function() {
                const password = this.value;
                let isValid = true;
                
                // Check length requirement
                if (password.length >= 8) {
                    lengthCheck.innerHTML = '✓ Password must be at least 8 characters long';
                    lengthCheck.classList.remove('invalid');
                    lengthCheck.classList.add('valid');
                } else {
                    lengthCheck.innerHTML = '✖ Password must be at least 8 characters long';
                    lengthCheck.classList.remove('valid');
                    lengthCheck.classList.add('invalid');
                    isValid = false;
                }
                
                // Check special character requirement
                if (/[^a-zA-Z0-9]/.test(password)) {
                    specialCheck.innerHTML = '✓ Password must contain at least one special character';
                    specialCheck.classList.remove('invalid');
                    specialCheck.classList.add('valid');
                } else {
                    specialCheck.innerHTML = '✖ Password must contain at least one special character';
                    specialCheck.classList.remove('valid');
                    specialCheck.classList.add('invalid');
                    isValid = false;
                }
                
                // Also check password match when new password changes
                checkPasswordMatch();
            });
            
            // Check password match on input
            function checkPasswordMatch() {
                if (confirmPasswordInput.value === '') {
                    passwordMatchMessage.style.display = 'none';
                } else if (newPasswordInput.value !== confirmPasswordInput.value) {
                    passwordMatchMessage.style.display = 'block';
                    passwordMatchMessage.style.color = 'red';
                    passwordMatchMessage.textContent = 'Passwords do not match';
                } else {
                    passwordMatchMessage.style.display = 'block';
                    passwordMatchMessage.style.color = 'green';
                    passwordMatchMessage.textContent = 'Passwords match';
                }
            }
            
            // Add event listeners for password validation
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            
            // Form submission validation
            passwordForm.addEventListener('submit', function(event) {
                // Check if password requirements are met
                const password = newPasswordInput.value;
                let isValid = true;
                
                if (password.length < 8) {
                    isValid = false;
                }
                
                if (!/[^a-zA-Z0-9]/.test(password)) {
                    isValid = false;
                }
                
                // Check if passwords match
                if (newPasswordInput.value !== confirmPasswordInput.value) {
                    isValid = false;
                    passwordMatchMessage.style.display = 'block';
                    passwordMatchMessage.style.color = 'red';
                    passwordMatchMessage.textContent = 'Passwords do not match';
                }
                
                if (!isValid) {
                    event.preventDefault();
                }
            });
            
            // Open modal when button is clicked
            changePasswordBtn.addEventListener('click', function() {
                modal.style.display = 'block';
            });
            
            // Close modal when X is clicked
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
            
            <?php if (isset($_SESSION['show_password_modal']) && $_SESSION['show_password_modal']): ?>
            // Show the password modal if the session flag is set
            modal.style.display = 'block';
            <?php unset($_SESSION['show_password_modal']); // Clear the flag after using it ?>
            <?php endif; ?>
            
            <?php if (isset($_GET['error']) && $_GET['error'] == 'wrong_password'): ?>
            // Show the password modal if there's a wrong password error
            modal.style.display = 'block';
            <?php endif; ?>
            
            // Check if we should show the password modal (for backward compatibility)
            if (localStorage.getItem('showPasswordModal') === 'true') {
                modal.style.display = 'block';
                
                // Check if password was changed successfully
                if (localStorage.getItem('passwordChanged') === 'true') {
                    // Create a notification at the top of the page
                    const notification = document.createElement('div');
                    notification.className = 'alert alert-success';
                    notification.style.position = 'fixed';
                    notification.style.top = '80px';
                    notification.style.left = '50%';
                    notification.style.transform = 'translateX(-50%)';
                    notification.style.zIndex = '1000';
                    notification.style.width = '80%';
                    notification.style.maxWidth = '500px';
                    notification.style.textAlign = 'center';
                    notification.innerHTML = 'Password changed successfully!';
                    
                    document.body.appendChild(notification);
                    
                    // Remove the notification after 5 seconds
                    setTimeout(function() {
                        notification.style.opacity = '0';
                        notification.style.transition = 'opacity 1s';
                        
                        // Remove from DOM after fade out
                        setTimeout(function() {
                            document.body.removeChild(notification);
                        }, 1000);
                    }, 5000);
                    
                    // Clear the flag
                    localStorage.removeItem('passwordChanged');
                }
                
                // Clear the flag
                localStorage.removeItem('showPasswordModal');
            }
        });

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
        
        // Function to validate image before upload
        function validateAndSubmitImage() {
            const fileInput = document.getElementById('imageUpload');
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                
                // Check file size
                if (file.size > maxSize) {
                    alert('File is too large. Maximum size is 5MB.');
                    fileInput.value = ''; // Clear the file input
                    return;
                }
                
                // Check file type
                const fileType = file.type;
                if (fileType !== 'image/jpeg' && fileType !== 'image/png' && fileType !== 'image/gif') {
                    alert('Invalid file type. Please upload a JPG, JPEG, PNG, or GIF file.');
                    fileInput.value = ''; // Clear the file input
                    return;
                }
                
                // If validation passes, submit the form
                document.getElementById('uploadForm').submit();
            }
        }
    </script>
</body>

</html>Update on 2024-11-20 06:32:27
Update on 2024-12-11 10:38:08
Update on 2024-12-29 23:25:33
Update on 2025-01-12 14:55:27
Update on 2025-01-15 10:09:21
Update on 2025-02-10 13:22:02
