<?php
// Include necessary files
require_once '../pages/connection.php';
require_once '../pages/session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Check if the title column exists in forum_post table
$check_title = $conn->query("SHOW COLUMNS FROM forum_post LIKE 'title'");

if ($check_title->num_rows == 0) {
    // Add title column if it doesn't exist
    if ($conn->query("ALTER TABLE forum_post ADD COLUMN title VARCHAR(255) DEFAULT NULL AFTER user_id")) {
        echo "Successfully added 'title' column to forum_post table.<br>";
    } else {
        echo "Error adding 'title' column: " . $conn->error . "<br>";
    }
} else {
    echo "'title' column already exists in forum_post table.<br>";
}

// Check if the likes column exists in forum_post table
$check_likes = $conn->query("SHOW COLUMNS FROM forum_post LIKE 'likes'");

if ($check_likes->num_rows == 0) {
    // Add likes column if it doesn't exist
    if ($conn->query("ALTER TABLE forum_post ADD COLUMN likes INT(11) DEFAULT 0 AFTER content")) {
        echo "Successfully added 'likes' column to forum_post table.<br>";
    } else {
        echo "Error adding 'likes' column: " . $conn->error . "<br>";
    }
} else {
    echo "'likes' column already exists in forum_post table.<br>";
}

echo "Redirecting to forum page in 3 seconds...";
header("refresh:3;url=ecoforum.php");

// Close connection
$conn->close();
?>
Update on 2024-11-15 06:39:40
Update on 2024-12-06 12:33:24
Update on 2025-01-12 15:02:19
Update on 2025-02-10 19:48:02
Update on 2025-02-20 10:58:38
Update on 2025-02-20 19:59:03
