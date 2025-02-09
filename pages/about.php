<?php
// Include the session manager
require_once 'session_manager.php';

// Check if the user is logged in
$isLoggedIn = isLoggedIn();
$username = '';
$profile_pic = '';

if ($isLoggedIn) {
    $username = getCurrentUsername();
    $profile_pic = getCurrentUserProfilePic();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - ECO-FORCES</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/about.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <nav class="nav-links">
                <div class="logo">🌿 ECO-FORCES</div>
                <div class="nav-items">
                    <a href="../index.php">Home</a>
                    <a href="about.php" class="active">About</a>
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
                            <?php if ($isLoggedIn && !empty($profile_pic)): ?>
                                <img src="<?php echo $profile_pic; ?>" alt="User Profile" class="profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                            <?php elseif ($isLoggedIn): ?>
                                <div class="nav-text-avatar profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                                </div>
                            <?php else: ?>
                                <img src="../medias/default-avatar.png" alt="User Profile" class="profile-img" style="width: 30px; height: 30px; border-radius: 50%; margin-right: 5px;">
                                <span>User</span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-content profile-dropdown-content">
                            <?php if ($isLoggedIn): ?>
                                <a href="dashboard.php">My Profile</a>
                                <a href="logout.php">Logout</a>
                            <?php else: ?>
                                <a href="login.php">Login</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="hamburger" onclick="toggleMenu()">☰</div>
            </nav>
        </header>

        <div class="about-hero">
            <h1>Our Mission</h1>
            <p>Empowering communities to create a sustainable future through eco-friendly initiatives and collective action.</p>
        </div>

        <div class="about-sections">
            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h2>Who We Are</h2>
                <p>ECO-FORCES is a community-driven platform dedicated to environmental conservation and sustainable living. We bring together passionate individuals, businesses, and organizations to make a positive impact on our planet.</p>
            </section>

            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h2>Our Vision</h2>
                <p>We envision a world where sustainable living is accessible to everyone, where communities work together to protect our environment, and where every individual's eco-friendly actions contribute to global change.</p>
            </section>

            <section class="about-section">
                <div class="section-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h2>What We Do</h2>
                <div class="features-grid">
                    <div class="feature">
                        <i class="fas fa-store"></i>
                        <h3>Eco Marketplace</h3>
                        <p>Connect buyers with eco-friendly products and sustainable sellers.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Environmental Programs</h3>
                        <p>Organize and facilitate community-driven environmental initiatives.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-comments"></i>
                        <h3>Community Forum</h3>
                        <p>Share knowledge and discuss environmental topics with like-minded individuals.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-award"></i>
                        <h3>Rewards System</h3>
                        <p>Recognize and incentivize positive environmental actions.</p>
                    </div>
                </div>
            </section>

            <section class="about-section impact-section">
                <div class="section-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2>Our Impact</h2>
                <div class="impact-stats">
                    <div class="stat">
                        <span class="stat-number">10K+</span>
                        <span class="stat-label">Active Members</span>
                    </div>                    <div class="stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Programs Completed</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">50K+</span>
                        <span class="stat-label">Trees Planted</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">100+</span>
                        <span class="stat-label">Partner Organizations</span>
                    </div>
                </div>
            </section>

            <section class="about-section join-section">
                <div class="section-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2>Join Our Mission</h2>
                <p>Be part of the change you want to see in the world. Join ECO-FORCES today and help us create a more sustainable future for generations to come.</p>
                
            </section>
        </div>
    </div>

    <script src="../javascripts/about.js"></script>
    <script src="../javascripts/popups/rank.js"></script>
    <script src="../javascripts/script.js"></script>
    <script>
        // Add mobile dropdown toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Get all dropdown toggle links
            const dropdownToggles = document.querySelectorAll('.features-menu, .user-profile');
            
            // Add click event listener to each dropdown toggle
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    // Check if we're in mobile view
                    if (window.innerWidth <= 768) {
                        e.preventDefault(); // Prevent default link behavior
                        e.stopPropagation(); // Prevent event bubbling
                        
                        // Find the parent dropdown element
                        const dropdown = this.closest('.dropdown');
                        
                        // Find the dropdown content within this dropdown
                        const dropdownContent = dropdown.querySelector('.dropdown-content');
                        
                        // Toggle display of dropdown content
                        if (dropdownContent.style.display === 'block') {
                            dropdownContent.style.display = 'none';
                        } else {
                            // Hide all other dropdowns first
                            document.querySelectorAll('.dropdown-content').forEach(content => {
                                content.style.display = 'none';
                            });
                            
                            // Show this dropdown
                            dropdownContent.style.display = 'block';
                            
                            // Ensure dropdown is visible on mobile
                            dropdownContent.style.position = 'absolute';
                            dropdownContent.style.zIndex = '1000';
                            
                            // Special handling for profile dropdown
                            if (dropdown.classList.contains('user-profile-dropdown')) {
                                if (window.innerWidth <= 768) {
                                    // Position the profile dropdown correctly in mobile view
                                    dropdownContent.style.right = '0';
                                    dropdownContent.style.top = '100%';
                                    dropdownContent.style.width = '150px';
                                    dropdownContent.style.backgroundColor = '#333';
                                    dropdownContent.style.boxShadow = '0 8px 16px rgba(0,0,0,0.2)';
                                }
                            }
                        }
                    }
                });
            });
            
            // Close dropdowns when clicking elsewhere
            document.addEventListener('click', function(e) {
                if (!e.target.matches('.features-menu') && !e.target.matches('.user-profile') && 
                    !e.target.closest('.profile-img')) {
                    const dropdowns = document.querySelectorAll('.dropdown-content');
                    dropdowns.forEach(dropdown => {
                        if (dropdown.style.display === 'block' && !dropdown.contains(e.target)) {
                            dropdown.style.display = 'none';
                        }
                    });
                }
            });
            
            // Prevent dropdown items from closing the dropdown when clicked
            document.querySelectorAll('.dropdown-content a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.stopPropagation(); // Prevent event bubbling
                });
            });
        });
    </script>
</body>
</html>
Update on 2025-01-12 10:49:53
Update on 2025-02-01 22:07:54
Update on 2025-02-09 11:01:16
