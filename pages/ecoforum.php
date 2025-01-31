<?php
// Include necessary files
require_once 'connection.php';
require_once 'session_manager.php';

// Check if user is logged in
if (!isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Get user information 
$username = getCurrentUsername();
$user_id = getCurrentUserId();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Eco-Forces | EcoForum</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/ecoforum.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <!-- Add jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --primary-bg: #121212;
            --secondary-bg: #1e1e1e;
            --card-bg: #252525;
            --text-primary: #e0e0e0;
            --text-secondary: #b0b0b0;
            --accent-color: #14ff72;
            --accent-hover: #0dd863;
            --border-color: #333;
            --input-bg: #2a2a2a;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background-color: var(--secondary-bg);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
        }
        
        .nav-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .forum-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .forum-title {
            color: #2e7d32;
            font-size: 28px;
            margin: 0;
        }
        
        .new-post-btn {
            background-color: #00e676;
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s ease;
            white-space: nowrap;
        }
        
        .new-post-btn:hover {
            background-color: #00c853;
        }
        
        .search-container {
            display: flex;
            margin-bottom: 20px;
            max-width: 500px;
        }
        
        .search-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #444;
            border-radius: 4px 0 0 4px;
            font-size: 14px;
            outline: none;
            background-color: #333;
            color: #fff;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .search-input:focus {
            border-color: #00e676;
            box-shadow: inset 0 1px 3px rgba(0,230,118,0.2);
        }
        
        .search-input::placeholder {
            color: #999;
        }
        
        .search-btn {
            padding: 10px 20px;
            background-color: #00e676;
            color: #000;
            border: none;
            border-radius: 0 4px 4px 0;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }
        
        .search-btn:hover {
            background-color: #00c853;
        }
        
        .posts-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .post-card {
            background-color: #00c853;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #444;
        }
        
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .post-title {
            font-size: 18px;
            margin: 0 0 5px 0;
            color: #00e676;
        }
        
        .post-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #999;
        }
        
        .post-author {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ccc;
        }
        
        .author-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #00e676;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-weight: bold;
        }
        
        .post-content {
            margin-bottom: 15px;
            line-height: 1.6;
            color: #fff; 
        }
        
        .post-actions {
            display: flex;
            gap: 15px;
            border-top: 1px solid #444;
            padding-top: 15px;
        }
        
        .post-actions button {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.2s, color 0.2s;
        }
        
        .post-actions button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .post-actions button.active {
            color: #00e676;
        }
        
        .post-actions button.active i {
            color: #00e676;
        }
        
        .post-action {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #999;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .post-action:hover {
            color: #00e676;
        }
        
        .like-btn.active {
            color: #ff5252 !important;
        }
        
        .like-btn.active i {
            color: #ff5252;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .modal.show {
            display: block;
        }
        
        .modal-content {
            background-color: #333;
            border-radius: 8px;
            max-width: 60%;
            margin: 120px auto;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
            border: 1px solid #444;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #444;
            background-color: #252525;
        }
        
        .modal-title {
            background-color: transparent !important;
            color: #00e676 !important;
            margin: 0;
        }
        
        .close-btn {
            font-size: 24px;
            cursor: pointer;
            color: #999;
            transition: color 0.3s ease;
        }
        
        .close-btn:hover {
            color: #00e676;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #fff;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #222;
            color: #fff;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #00e676;
        }
        
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #777;
        }
        
        .form-hint {
            display: block;
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }
        
        .submit-btn {
            background-color: #00e676;
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        
        .submit-btn:hover {
            background-color: #00c853;
        }
        
        .loading-indicator {
            text-align: center;
            padding: 20px;
            color: #777;
        }
        
        .official-tips {
            margin-bottom: 40px;
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .official-tips h1 {
            color: #00e676;
            margin-bottom: 20px;
        }
        
        .tips-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .tips-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        
        .category-btn {
            background-color: #333;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: 500;
        }
        
        .category-btn:hover {
            background-color: #444;
        }
        
        .category-btn.active {
            background-color: #00e676;
            color: #000;
        }
        
        .tip-card {
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            height: 100%;
            display: flex;
            flex-direction: column;
            color: #fff;
        }
        
        .tip-icon {
            font-size: 24px;
            margin-bottom: 15px;
            color: #00e676;
        }
        
        .tip-title {
            font-size: 18px;
            margin: 0 0 10px 0;
            color: #fff;
        }
        
        .tip-description {
            font-size: 14px;
            line-height: 1.5;
            color: #ccc;
            flex-grow: 1;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            margin-right: 20px;
            color: #00e676;
        }
        
        .nav-items {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-items a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .nav-items a:hover {
            color: #00e676;
        }
        
        .nav-item {
            padding: 10px 20px;
            background-color: #333;
            border-radius: 30px;
            color: #ccc;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #444;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: #00e676;
            color: #000;
        }
        
        .dropdown {
            position: relative;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #333;
            padding: 10px;
            border-radius: 8px;
            top: 100%;
            left: 0;
            z-index: 1;
            box-shadow: 0 8px 16px rgba(0,0,0,0.4);
            border: 1px solid #444;
        }
        
        .dropdown-content a {
            color: #fff !important;
            padding: 10px;
            display: block;
            transition: background-color 0.3s ease;
        }
        
        .dropdown-content a:hover {
            background-color: #444;
            color: #00e676 !important;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .hamburger {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #fff;
        }
        
        @media (max-width: 768px) {
            .nav-items {
                display: none;
            }
            
            .hamburger {
                display: block;
            }
        }
        
        /* Responsive styles */
        @media (max-width: 1200px) {
            .container {
                width: 95%;
            }
        }
        
        @media (max-width: 992px) {
            .tips-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .tips-categories {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .category-btn {
                flex: 1 1 calc(50% - 10px);
                min-width: 150px;
            }
        }
        
        @media (max-width: 768px) {
            .forum-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .post-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .post-meta {
                margin-top: 10px;
            }
            
            .modal-content {
                width: 80%;
                max-width: 500px;
            }
            
            .tips-categories button {
                font-size: 14px;
                padding: 8px 12px;
            }
        }
        
        @media (max-width: 576px) {
            .tips-grid {
                grid-template-columns: 1fr;
            }
            
            .category-btn {
                flex: 1 1 100%;
            }
            
            .post-card {
                padding: 15px;
            }
            
            .post-actions {
                flex-wrap: wrap;
            }
            
            .search-container {
                flex-direction: column;
            }
            
            .search-input {
                border-radius: 4px;
                margin-bottom: 10px;
            }
            
            .search-btn {
                border-radius: 4px;
                width: 100%;
            }
            
            .modal-content {
                width: 85%;
                padding: 15px;
            }
            
            .form-group input, 
            .form-group textarea {
                font-size: 14px;
            }
            
            .comment {
                padding: 10px;
            }
        }
        
        /* Community Forum section styling */
        .user-forum {
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .forum-title {
            color: #00e676;
        }
        
        .search-container {
            background-color: transparent;
        }
        
        .search-input {
            background-color: #333;
            border: 1px solid #444;
        }
        
        .post-card {
            background-color: #333;
        }
        
        .modal-post-header .post-title {
            color: #00e676;
            margin-bottom: 10px;
        }
        
        .modal-post-content {
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .comment {
            padding: 10px;
        }
        
        .new-post-modal .modal-content {
            background-color: #333 !important;
        }
        
        .new-post-modal .modal-header {
            background-color: #252525 !important;
            border-bottom: 1px solid #444 !important;
            color: #fff !important;
        }
        
        .new-post-modal h2 {
            background-color: transparent !important;
            color: #00e676 !important;
        }
        
        .new-post-modal .form-group label {
            color: #fff;
        }
        
        .new-post-modal .form-group input, 
        .new-post-modal .form-group textarea {
            background-color: #222;
            color: #fff;
            border: 1px solid #444;
        }
        
        .new-post-modal .form-group input:focus, 
        .new-post-modal .form-group textarea:focus {
            border-color: #00e676;
        }
        
        .new-post-modal .submit-btn {
            background-color: #00e676;
            color: #000;
        }
        
        .new-post-modal .submit-btn:hover {
            background-color: #00c853;
        }
        
        .new-post-modal .cancel-btn {
            background-color: #444;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        
        .new-post-modal .cancel-btn:hover {
            background-color: #555;
        }
        
        .new-post-modal .form-hint {
            color: #999;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <nav class="nav-links">
            <div class="logo">🌿 ECO-FORCES</div>
            <div class="nav-items">
                <a href="../index.php">Home</a>
                <a href="about.php">About</a>
                <div class="dropdown">
                    <a href="#" class="features-menu">Our Initiatives ▼</a>
                    <div class="dropdown-content">
                        <a href="ecomart.php">Ecomart</a>
                        <a href="ecoprogram.php">EcoProgram</a>
                        <a href="ecopickup.php">EcoPickup</a>
                        <a href="ecoforum.php" class="active">EcoForum</a>
                    </div>
                </div>
                <a href="cart.php">Cart</a>
                <div class="dropdown user-profile-dropdown">
                    <a href="#" class="user-profile">
                        <?php 
                        // Get profile picture for navigation
                        $profile_pic = getCurrentUserProfilePic();
                        $use_text_avatar = !$profile_pic;
                        
                        // Get first letter of username for text avatar
                        $first_letter = substr($username, 0, 1);
                        ?>
                        
                        <?php if (!$use_text_avatar): ?>
                        <img src="<?php echo $profile_pic; ?>" alt="User Profile" class="profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                        <?php else: ?>
                        <div class="nav-text-avatar profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                            <?php echo $first_letter; ?>
                        </div>
                        <?php endif; ?>
                        
                    </a>
                    <div class="dropdown-content profile-dropdown-content">
                        <a href="dashboard.php">My Profile</a>
                        <a href="logout.php" class="logout-btn">Logout</a>
                    </div>
                </div>
            </div>
            <div class="hamburger" onclick="toggleMenu()">☰</div>
        </nav>
    </header>
    <div class="container" style="padding-top: 80px;">
        <main class="container">
            <!-- Official Tips Section -->
            <section class="official-tips">
                <h1>Official Eco Tips</h1>
                <div class="tips-categories">
                    <button class="category-btn active" data-category="energy">Energy Conservation</button>
                    <button class="category-btn" data-category="waste">Waste Management</button>
                    <button class="category-btn" data-category="water">Water Conservation</button>
                    <button class="category-btn" data-category="transport">Eco Transport</button>
                </div>

                <div class="tips-grid">
                    <!-- Tips loaded dynamically -->
                </div>
            </section>

            <!-- User Forum Section -->
            <section class="user-forum">
                <div class="forum-header">
                    <h2 class="forum-title">Community Forum</h2>
                    <button class="new-post-btn" id="forum-new-post-btn">Start a Conversation</button>
                </div>

                <div class="search-container">
                    <input type="text" id="search-posts" class="search-input" placeholder="Search posts...">
                    <button class="search-btn">Search</button>
                </div>

                <div class="posts-container">
                    <!-- Posts loaded dynamically -->
                    <div id="loading-posts" class="loading-indicator">
                        <i class="fas fa-spinner fa-spin"></i> Loading posts...
                    </div>
                    <div id="no-posts-message" style="display: none;">
                        <p>No posts found. Be the first to create a post!</p>
                    </div>
                </div>
            </section>

            <!-- New Post Modal -->
            <div class="modal new-post-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">Start a Conversation</h2>
                        <span class="close-btn">&times;</span>
                    </div>
                    <form id="new-post-form">
                        <div class="form-group">
                            <label for="post-title">Title</label>
                            <input type="text" id="post-title" name="post_title" required 
                                placeholder="What's on your mind? (e.g., 'Tips for reducing plastic waste')">
                        </div>
                        <div class="form-group">
                            <label for="post-content">Content</label>
                            <textarea id="post-content" name="post_content" rows="6" required 
                                placeholder="Share your thoughts, experiences, or questions with the community..."></textarea>
                            <span class="form-hint">Be clear and descriptive to get better responses</span>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-btn">Cancel</button>
                            <button type="submit" class="submit-btn">Post</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Comment Modal -->
            <div class="modal comment-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Post Discussion</h2>
                        <span class="close-btn">&times;</span>
                    </div>
                    <div class="post-details"></div>
                    <div class="comments-section">
                        <h3>Comments</h3>
                        <div class="comments-container"></div>
                        <form id="comment-form">
                            <input type="hidden" id="comment-post-id" name="post_id">
                            <div class="form-group">
                                <textarea id="comment-content" name="comment_content" rows="3" required 
                                    placeholder="Add your comment..."></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="post-comment-btn">Post Comment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Document ready function
        $(document).ready(function() {
            // Load posts on page load
            loadPosts();
            
            // Event listeners for filters
            $('#sort-by').change(loadPosts);
            
            // Search posts when typing in search box (with debounce)
            let searchTimeout;
            $('#search-posts').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(loadPosts, 500);
            });
            
            // Add click event for search button
            $('.search-btn').click(function() {
                loadPosts();
            });
            
            // New post form submission
            $('#new-post-form').submit(function(e) {
                e.preventDefault();
                
                const title = $('#post-title').val();
                const content = $('#post-content').val();
                
                $.ajax({
                    url: '../phpfunctions/create_post.php',
                    type: 'POST',
                    data: {
                        post_title: title,
                        post_content: content
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Close modal and reload posts
                            $('.new-post-modal').removeClass('show');
                            $('#new-post-form')[0].reset();
                            loadPosts();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while creating the post.');
                    }
                });
            });
            
            // Comment form submission
            $('#comment-form').submit(function(e) {
                e.preventDefault();
                
                const postId = $('#comment-post-id').val();
                const content = $('#comment-content').val();
                
                $.ajax({
                    url: '../phpfunctions/create_comment.php',
                    type: 'POST',
                    data: {
                        post_id: postId,
                        comment_content: content
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Add new comment to the list
                            const commentElement = createCommentElement(response.comment);
                            
                            if ($('.no-comments').length) {
                                $('.comments-container').empty();
                            }
                            
                            $('.comments-container').append(commentElement);
                            
                            // Clear form
                            $('#comment-content').val('');
                            
                            // Update comment count
                            const currentCount = parseInt($(`.comment-btn[data-post-id="${postId}"] .comment-count`).text()) || 0;
                            $(`.comment-btn[data-post-id="${postId}"] .comment-count`).text(currentCount + 1);
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while creating the comment.');
                    }
                });
            });
            
            // Comment button functionality
            $(document).on('click', '.comment-btn', function() {
                const postId = $(this).data('post-id');
                
                // Get post details
                $.ajax({
                    url: '../phpfunctions/get_posts.php',
                    type: 'GET',
                    data: {
                        post_id: postId
                    },
                    dataType: 'json',
                    success: function(posts) {
                        if (posts.length > 0) {
                            const post = posts[0];
                            
                            // Set post details in modal
                            $('.post-details').html(`
                                <div class="modal-post-header">
                                    <h3 class="post-title" style="color: #00e676;">${post.title || 'Untitled Post'}</h3>
                                    <div class="post-meta">
                                        <span class="post-author">${post.username}</span>
                                        <span class="post-date">${post.time_formatted}</span>
                                    </div>
                                </div>
                                <div class="modal-post-content" style="color: #fff;">${post.content}</div>
                            `);
                            
                            // Get comments for the post
                            $.ajax({
                                url: '../phpfunctions/get_comments.php',
                                type: 'GET',
                                data: {
                                    post_id: postId
                                },
                                dataType: 'json',
                                success: function(comments) {
                                    // Clear previous comments
                                    $('.comments-container').empty();
                                    
                                    if (comments.length > 0) {
                                        // Display comments
                                        comments.forEach(function(comment) {
                                            const commentElement = createCommentElement(comment);
                                            $('.comments-container').append(commentElement);
                                        });
                                    } else {
                                        $('.comments-container').html('<p>No comments yet. Be the first to comment!</p>');
                                    }
                                    
                                    // Set post ID for comment form
                                    $('#comment-post-id').val(postId);
                                    
                                    // Show modal
                                    $('.comment-modal').addClass('show');
                                },
                                error: function() {
                                    alert('An error occurred while loading comments.');
                                }
                            });
                        } else {
                            alert('Post not found.');
                        }
                    },
                    error: function() {
                        alert('An error occurred while loading post details.');
                    }
                });
            });
            
            // Like button functionality
            $(document).on('click', '.like-btn', function() {
                const postId = $(this).data('post-id');
                const likeBtn = $(this);
                const likeCount = likeBtn.find('.like-count');
                
                $.ajax({
                    url: '../phpfunctions/update_forum_likes.php',
                    type: 'POST',
                    data: {
                        post_id: postId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Update like count
                            likeCount.text(response.likes);
                            
                            // Toggle active class based on liked status
                            if (response.liked) {
                                likeBtn.addClass('active');
                            } else {
                                likeBtn.removeClass('active');
                            }
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating like status.');
                    }
                });
            });
            
            // Modal controls
            $('#forum-new-post-btn').click(function() {
                $('.new-post-modal').addClass('show');
            });
            
            $('.close-btn, .cancel-btn').click(function() {
                $('.modal').removeClass('show');
            });
            
            // Close modal when clicking outside
            $(window).click(function(e) {
                if ($(e.target).hasClass('modal')) {
                    $('.modal').removeClass('show');
                }
            });
        });
        
        // Load posts from server
        function loadPosts() {
            const sortBy = $('#sort-by').val();
            const searchTerm = $('#search-posts').val();
            
            console.log('Loading posts with search term:', searchTerm);
            
            $('#loading-posts').show();
            $('#no-posts-message').hide();
            $('.posts-container .post-card').remove();
            
            $.ajax({
                url: '../phpfunctions/get_posts.php',
                type: 'GET',
                data: {
                    sort_by: sortBy,
                    search: searchTerm
                },
                dataType: 'json',
                success: function(posts) {
                    $('#loading-posts').hide();
                    console.log('Posts loaded:', posts.length);
                    
                    if (posts.length === 0) {
                        $('#no-posts-message').show();
                        return;
                    }
                    
                    // Create post cards
                    posts.forEach(function(post) {
                        const postCard = createPostElement(post);
                        $('.posts-container').append(postCard);
                    });
                    
                    // Check which posts the user has already liked
                    $.ajax({
                        url: '../phpfunctions/get_user_likes.php',
                        type: 'GET',
                        dataType: 'json',
                        success: function(likedPosts) {
                            // Mark liked posts with active class
                            likedPosts.forEach(function(postId) {
                                $(`.like-btn[data-post-id="${postId}"]`).addClass('active');
                            });
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error loading posts:', error);
                    alert('An error occurred while loading posts.');
                }
            });
        }
        
        // Create a post element
        function createPostElement(post) {
            return `
                <div class="post-card" data-post-id="${post.post_id}">
                    <div class="post-header">
                        <h3 class="post-title" style="color: #00e676;">${post.title || 'Untitled Post'}</h3>
                        <div class="post-meta">
                            <span class="post-author">${post.username}</span>
                            <span class="post-date">${post.time_formatted}</span>
                        </div>
                    </div>
                    <div class="post-content" style="color: #fff;">
                        ${post.content}
                    </div>
                    <div class="post-actions">
                        <button class="like-btn" data-post-id="${post.post_id}" style="color: #fff;" title="Like this post">
                            <i class="fas fa-heart"></i> <span class="like-count">${post.likes || 0}</span>
                        </button>
                        <button class="comment-btn" data-post-id="${post.post_id}" style="color: #fff;">
                            <i class="fas fa-comment"></i> <span class="comment-count">${post.comment_count || 0}</span>
                        </button>
                    </div>
                </div>
            `;
        }
        
        // Create a comment element
        function createCommentElement(comment) {
            return `
                <div class="comment">
                    <div class="comment-header">
                        <div class="comment-meta">
                            <span class="comment-author">${comment.username}</span>
                            <span class="comment-time">${comment.time_formatted}</span>
                        </div>
                    </div>
                    <div class="comment-content">${comment.content}</div>
                </div>
            `;
        }
    </script>
    
    <script src="../javascripts/ecoforum.js"></script>
    <script src="../javascripts/script.js"></script>
</body>
</html>
Update on 2025-01-15 07:49:53
Update on 2025-01-19 09:54:30
Update on 2025-01-23 03:28:33
Update on 2025-01-26 04:02:15
Update on 2025-02-01 05:49:33
