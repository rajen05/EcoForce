<?php
// Include the session manager
require_once 'pages/session_manager.php';

// Check if the user is logged in
if (!isLoggedIn()) {
    // If the user is not logged in, redirect to the login page
    header("Location: pages/login.php");
    exit();
}

// If the user is logged in, you can access their session data
$username = getCurrentUsername();
$user_id = getCurrentUserId();
$eco_xp = getCurrentUserEcoXP();
$user_pic = getCurrentUserProfilePic()
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces</title>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="csstyle/styles.css">
    <link rel="stylesheet" href="csstyle/navigationbar.css">
    <script src="javascripts/navigationbar.js"></script>
</head>
<body>
    <header>
        <nav class="nav-links">
            <div class="logo">🌿 ECO-FORCES</div>
            <div class="nav-items">
                <a href="index.php" class="active">Home</a>
                <a href="pages/about.php">About</a>
                <div class="dropdown">
                    <a href="#" class="features-menu">Our Initiatives ▼</a>
                    <div class="dropdown-content">
                        <a href="pages/ecomart.php">Ecomart</a>
                        <a href="pages/ecoprogram.php">EcoProgram</a>
                        <a href="pages/ecopickup.php">EcoPickup</a>
                        <a href="pages/ecoforum.php">EcoForum</a>
                    </div>
                </div>
                <a href="pages/cart.php">Cart</a>
                <div class="dropdown user-profile-dropdown">
                    <a href="#" class="user-profile">
                        <?php 
                            // Get profile picture for navigation
                            $nav_profile_pic = $user_pic;
                            $use_nav_text_avatar = !$nav_profile_pic;
                            
                            // Get first letter of username for text avatar
                            $nav_first_letter = strtoupper(substr($username, 0, 1));
                        ?>
                        
                        <?php if (!$use_nav_text_avatar): ?>
                        <img src="<?php echo $nav_profile_pic; ?>" class="profile-img" 
                            style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                        <?php else: ?>
                        <div class="nav-text-avatar profile-img" 
                            style="border: 1px solid darkgray; width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                            <?php echo $nav_first_letter; ?>
                        </div>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-content profile-dropdown-content">
                        <a href="pages/dashboard.php" class="active">My Profile</a>
                        <a href="pages/logout.php" class="logout-btn">Logout</a>
                    </div>
                </div>
            </div>
            <div class="hamburger" onclick="toggleMenu()">☰</div>
        </nav>
    </header>

    <div class="carousel">
        <div class="list">
            <!-- Slide 1 -->
            <div class="item" style="background-image: url(medias/ecomart.png);">
                <div class="content">
                    <div class="title">Eco-Force</div>
                    <div class="name">Ecomart</div>
                    <div class="des">Sustainable marketplace for eco-friendly products. Shop green and support ethical brands.</div>
                    <div class="btn">
                        <a href="pages/ecomart.php">
                            <button>Visit Ecomart</button>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="item" style="background-image: url(medias/background.png);">
                <div class="content">
                    <div class="title">Eco-Force</div>
                    <div class="name">Home</div>
                    <div class="des">Join our movement to create a greener, cleaner planet. Together, we are a force for nature!</div>
                    <div class="btn">
                        <a href="pages/login.php">
                            <button>Get Started</button>
                        </a>
                    </div>
                </div>
            </div>
            

            <!-- Slide 3 -->
            <div class="item" style="background-image: url(medias/Ecopickup.png);">
                <div class="content">
                    <div class="title">Eco-Force</div>
                    <div class="name">EcoPickup</div>
                    <div class="des">Join our environmental initiatives and make a measurable impact on sustainability.</div>
                    <div class="btn">
                        <a href="pages/ecopickup.php">
                            <button>Visit EcoPickup</button>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="item" style="background-image: url(medias/ecoforum.png);">
                <div class="content">
                    <div class="title">Eco-Force</div>
                    <div class="name">Ecoforum</div>
                    <div class="des">Connect with eco-warriors worldwide and share sustainable living ideas.</div>
                    <div class="btn">
                        <a href="pages/ecoforum.php">
                            <button>Visit EcoForum</button>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="item" style="background-image: url(medias/ecoprogram.png);">
                <div class="content">
                    <div class="title">Eco-Force</div>
                    <div class="name">EcoProgram</div>
                    <div class="des">Schedule eco-friendly waste collection and recycling services.</div>
                    <div class="btn">
                        <a href="pages/ecoprogram.php">
                            <button>Visit EcoProgram</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!--next prev button-->
        <div class="arrows">
            <button class="prev"><</button>
            <button class="next">></button>
        </div>

        <!-- time running -->
        <div class="timeRunning"></div>

    </div>

    <script src="javascripts/script.js"></script>
</body>
</html>Update on 2024-12-04 11:02:43
Update on 2025-02-16 00:31:13
