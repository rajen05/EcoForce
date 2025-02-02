<?php
// Start the session at the beginning
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    // Make sure session is started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Function to get current user ID
function getCurrentUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

// Function to get current username
function getCurrentUsername() {
    return isLoggedIn() ? $_SESSION['username'] : null;
}

// Function to get user email
function getCurrentUserEmail() {
    return isLoggedIn() ? $_SESSION['email'] : null;
}

// Function to get user eco_xp
function getCurrentUserEcoXP() {
    return isLoggedIn() ? $_SESSION['eco_xp'] : null;
}

// Function to get full user data from database
function getCurrentUserData() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $conn; // Assuming you have a global connection variable
    
    // If $conn is not available, create a new connection
    if (!isset($conn)) {
        require_once 'connection.php';
    }
    
    $userId = $_SESSION['user_id'];
    $query = "SELECT * FROM user_profile WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Function to update session with latest user data
function refreshUserSession() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $userData = getCurrentUserData();
    if ($userData) {
        $_SESSION['username'] = $userData['username'];
        $_SESSION['email'] = $userData['email'];
        $_SESSION['eco_xp'] = $userData['eco_xp'];
        $_SESSION['profile_pic_path'] = $userData['profile_pic_path'];
        return true;
    }
    
    return false;
}

// Function to log out user
function logoutUser($redirect = 'login.php') {
    // Unset all session variables
    $_SESSION = array();
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect after logout
    header("Location: $redirect");
    exit();
}

// Function to require login for specific pages
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to get user's profile picture path
function getCurrentUserProfilePic() {
    if (!isLoggedIn()) {
        return false; // No profile picture for non-logged in users
    }
    
    $userData = getCurrentUserData();
    if ($userData && !empty($userData['profile_pic_path'])) {
        // Get the document root path
        $doc_root = $_SERVER['DOCUMENT_ROOT'];
        
        // Normalize the path for the current environment
        $profile_pic_path = $userData['profile_pic_path'];
        
        // For pages in the root directory
        if (strpos($_SERVER['PHP_SELF'], '/index.php') !== false) {
            $display_path = $profile_pic_path;
        } 
        // For pages in subdirectories
        else {
            $display_path = (strpos($profile_pic_path, "../") === 0) ? 
                            $profile_pic_path : 
                            "../" . $profile_pic_path;
        }
        
        // Check if file exists in the filesystem
        $absolute_path = $doc_root . '/EcoForce/' . $profile_pic_path;
        if (file_exists($absolute_path)) {
            // Debug information
            error_log("Profile picture found: " . $absolute_path);
            return $display_path;
        } else {
            // Debug information
            error_log("Profile picture not found: " . $absolute_path);
        }
    }
    
    return false; // Return false if no valid profile picture
}

// Function to get user's text avatar (first letter of username)
function getUserTextAvatar() {
    if (!isLoggedIn()) {
        return "?"; // Default for non-logged in users
    }
    
    $userData = getCurrentUserData();
    if ($userData && !empty($userData['username'])) {
        return strtoupper(substr($userData['username'], 0, 1));
    }
    
    return "?"; // Default fallback
}

// Optional: Add a CSRF token for form security
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Check if token is valid
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && $token === $_SESSION['csrf_token'];
}

// Function to check if user is an admin
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to require admin privileges for specific pages
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

// Function to validate password strength
function validatePassword($password) {
    $errors = [];
    
    // Check length - at least 8 characters
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }
    
    // Check for special characters
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errors[] = "Password must contain at least one special character";
    }
    
    return $errors; // Empty array means no errors (valid password)
}
?>Update on 2024-11-03 04:12:52
Update on 2024-12-09 01:21:35
Update on 2024-12-12 22:50:05
Update on 2024-12-13 18:41:52
Update on 2025-02-02 14:58:17
