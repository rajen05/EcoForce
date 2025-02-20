<?php
// Include the session manager
require_once 'session_manager.php';

// Start the session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Log the logout event
if (isset($_SESSION['username'])) {
    error_log("User logout: " . $_SESSION['username']);
}

// Call the logout function
// If the request comes from a page in the pages directory
if (isset($_GET['from']) && $_GET['from'] === 'pages') {
    logoutUser('login.php');
} else {
    // If the request comes from the root directory
    logoutUser('../pages/login.php');
}
?>
Update on 2024-11-29 04:41:51
Update on 2024-12-02 04:39:35
Update on 2025-02-02 12:51:21
Update on 2025-02-20 09:25:05
