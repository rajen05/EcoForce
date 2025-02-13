<?php
// Include database connection
include 'connection.php';

// Include session manager to check if user is logged in
include 'session_manager.php';

// Get user ID if logged in
$user_id = 0;
if (isLoggedIn()) {
    $user_id = getCurrentUserId();
}

// Fetch all green programs from the database
$sql = "SELECT p.*, 
        (SELECT COUNT(*) FROM user_program_participation WHERE program_id = p.program_id) AS participant_count
        FROM green_programs p
        ORDER BY p.program_datetime ASC";
$result = $conn->query($sql);

// Fetch all unique program locations for the filter
$locationSql = "SELECT DISTINCT program_location FROM green_programs";
$locationResult = $conn->query($locationSql);
$locations = [];
if ($locationResult->num_rows > 0) {
    while($row = $locationResult->fetch_assoc()) {
        $locations[] = $row['program_location'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoProgram - Environmental Programs</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/ecoprogram.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <style>
        /* Additional styles for program images */
        .program-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            border-radius: 8px 8px 0 0;
            margin-bottom: 15px;
        }
        
        .program-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .program-image-container {
            width: 100%;
            max-width: 400px;
            margin-right: 5%;
        }
        
        .program-image-container img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .program-details-content {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .program-details-content {
                flex-direction: column;
            }
            
            .program-image-container {
                max-width: 80%;
            }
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
                        <a href="ecoprogram.php" class="active">EcoProgram</a>
                        <a href="ecopickup.php">EcoPickup</a>
                        <a href="ecoforum.php">EcoForum</a>
                    </div>
                </div>
                <?php if (isLoggedIn()): ?>
                <a href="cart.php">Cart</a>
                <div class="dropdown user-profile-dropdown">
                    <a href="#" class="user-profile">
                        <?php 
                        // Get profile picture for navigation
                        $profile_pic = getCurrentUserProfilePic();
                        $use_text_avatar = !$profile_pic;
                        
                        // Get first letter of username for text avatar
                        $first_letter = getUserTextAvatar();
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
                <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
                <?php endif; ?>
            </div>
            <div class="hamburger" onclick="toggleMenu()">☰</div>
        </nav>
    </header>
    <div class="container" style="margin-top: 80px; max-width: 95%; margin-left: auto; margin-right: auto;">
        <div class="program-controls">
            <div class="search-box">
                <input type="text" id="searchField" placeholder="Search Programs...">
            </div>
            <div class="filter-box">
                <select id="locationFilter">
                    <option value="all">All Locations</option>
                    <?php foreach($locations as $location): ?>
                    <option value="<?php echo strtolower(str_replace(' ', '-', $location)); ?>"><?php echo $location; ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="dateFilter">
                    <option value="all">All Dates</option>
                    <option value="january">January</option>
                    <option value="february">February</option>
                    <option value="march">March</option>
                    <option value="april">April</option>
                    <option value="may">May</option>
                    <option value="june">June</option>
                    <option value="july">July</option>
                    <option value="august">August</option>
                    <option value="september">September</option>
                    <option value="october">October</option>
                    <option value="november">November</option>
                    <option value="december">December</option>
                </select>
            </div>
            <div class="sort-box">
                <select id="sortingOptions">
                    <option value="date-asc">Date: Nearest First</option>
                    <option value="date-desc">Date: Latest First</option>
                    <option value="reward-high">Reward: High to Low</option>
                    <option value="reward-low">Reward: Low to High</option>
                </select>
            </div>
        </div>

        <main>
            <div class="programs-container">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        // Format the date for display
                        $programDate = date('F j, Y', strtotime($row['program_datetime']));
                        $programTime = date('g:i A', strtotime($row['program_datetime']));
                        
                        // Check if user is already registered for this program
                        $isRegistered = false;
                        if ($user_id > 0) {
                            $checkRegistration = "SELECT * FROM user_program_participation 
                                                WHERE user_id = $user_id AND program_id = " . $row['program_id'];
                            $registrationResult = $conn->query($checkRegistration);
                            $isRegistered = ($registrationResult->num_rows > 0);
                        }
                        
                        // Escape data for JavaScript
                        $programName = htmlspecialchars($row['program_name'], ENT_QUOTES);
                        $programInfo = htmlspecialchars($row['program_info'], ENT_QUOTES);
                        $programLocation = htmlspecialchars($row['program_location'], ENT_QUOTES);
                        $programReward = $row['program_xp'] . ' Eco Points';
                        
                        // Get program image path or use default
                        $defaultImage = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiB2aWV3Qm94PSIwIDAgNDAwIDMwMCI+PHJlY3Qgd2lkdGg9IjQwMCIgaGVpZ2h0PSIzMDAiIGZpbGw9IiM0Q0FGNTAiLz48dGV4dCB4PSIyMDAiIHk9IjE1MCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlfIiBmb250LXNpemU9IjMwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSI+RWNvUHJvZ3JhbTwvdGV4dD48dGV4dCB4PSIyMDAiIHk9IjE5MCIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlfIiBmb250LXNpemU9IjE1IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSI+Sm9pbiB1cyBhbmQgbWFrZSBhIGRpZmZlcmVuY2UhPC90ZXh0Pjwvc3ZnPg==';
                        $programImage = $row['program_media_path'];
                        
                        // Check if image file exists if it's a file path
                        if ($programImage == null || !file_exists($programImage)) {
                            $programImage = $defaultImage;
                        }
                        
                        echo '<div class="program-card" 
                                data-program-id="' . $row['program_id'] . '"
                                data-name="' . $programName . '"
                                data-date="' . $programDate . '"
                                data-time="' . $programTime . '"
                                data-location="' . $programLocation . '"
                                data-reward="' . $programReward . '"
                                data-description="' . $programInfo . '"
                                data-image="' . $programImage . '"
                                data-registered="' . ($isRegistered ? 'true' : 'false') . '"
                                onclick="openProgramDetails(this)">
                                <div class="program-image">
                                    <img src="' . $programImage . '" alt="' . $programName . '">
                                </div>
                                <div class="program-info">
                                    <h3>' . $programName . '</h3>
                                    <div class="program-meta">
                                        <p><i class="far fa-calendar"></i> ' . $programDate . ' at ' . $programTime . '</p>
                                        <p><i class="fas fa-map-marker-alt"></i> ' . $programLocation . '</p>
                                    </div>
                                    <p class="rewards"><i class="fas fa-award"></i> ' . $programReward . '</p>
                                </div>
                            </div>';
                    }
                } else {
                    echo '<div class="no-programs">No programs available at the moment. Check back later!</div>';
                }
                ?>
            </div>

            <!-- Program Details Modal -->
            <div id="programModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 id="modalProgramName"></h2>
                        <span class="close">&times;</span>
                    </div>
                    <div class="program-details-content">
                        <div class="program-image-container">
                            <img id="modalProgramImage" src="" alt="Program Image">
                        </div>
                        <div class="program-info">
                            <div class="info-group">
                                <i class="far fa-calendar"></i>
                                <p id="modalProgramDate"></p>
                            </div>
                            <div class="info-group">
                                <i class="fas fa-map-marker-alt"></i>
                                <p id="modalProgramLocation"></p>
                            </div>
                            <div class="info-group">
                                <i class="fas fa-award"></i>
                                <p id="modalProgramRewards"></p>
                            </div>
                            <div class="program-description">
                                <h3>About the Program</h3>
                                <p id="modalProgramDescription"></p>
                            </div>
                            <div class="participant-info">
                                <p id="participantCount"></p>
                            </div>
                            <input type="hidden" id="programIdField" value="">
                            <?php if (isLoggedIn()): ?>
                            <!-- Registration button removed as requested -->
                            <?php else: ?>
                            <p class="login-prompt">Please <a href="login.php">login</a> to register for this program.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    // Function to open program details
    function openProgramDetails(programCard) {
        const modal = document.getElementById('programModal');
        const modalProgramName = document.getElementById('modalProgramName');
        const modalProgramDate = document.getElementById('modalProgramDate');
        const modalProgramLocation = document.getElementById('modalProgramLocation');
        const modalProgramRewards = document.getElementById('modalProgramRewards');
        const modalProgramDescription = document.getElementById('modalProgramDescription');
        const modalProgramImage = document.getElementById('modalProgramImage');
        const participantCount = document.getElementById('participantCount');
        const programIdField = document.getElementById('programIdField');
        
        // Fill in the details from data attributes
        modalProgramName.textContent = programCard.dataset.name;
        modalProgramDate.textContent = programCard.dataset.date + ' at ' + programCard.dataset.time;
        modalProgramLocation.textContent = programCard.dataset.location;
        modalProgramRewards.textContent = programCard.dataset.reward;
        modalProgramDescription.textContent = programCard.dataset.description;
        modalProgramImage.src = programCard.dataset.image;
        programIdField.value = programCard.dataset.programId;
        
        // Show the modal
        modal.style.display = 'flex';
        
        // Scroll to top to ensure modal is visible
        window.scrollTo(0, 0);
    }

    // Close the modal when clicking the close button
    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('programModal').style.display = 'none';
    });

    // Close the modal when clicking outside of it
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('programModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    <?php if (isLoggedIn()): ?>
    // Register for a program
    // Removed registration button code
    <?php endif; ?>

    // Search functionality
    document.getElementById('searchField').addEventListener('input', filterPrograms);
    document.getElementById('locationFilter').addEventListener('change', filterPrograms);
    document.getElementById('dateFilter').addEventListener('change', filterPrograms);
    document.getElementById('sortingOptions').addEventListener('change', sortPrograms);

    function filterPrograms() {
        const searchTerm = document.getElementById('searchField').value.toLowerCase();
        const locationFilter = document.getElementById('locationFilter').value;
        const dateFilter = document.getElementById('dateFilter').value;
        
        const programCards = document.querySelectorAll('.program-card');
        
        programCards.forEach(card => {
            const programName = card.dataset.name.toLowerCase();
            const programLocation = card.dataset.location.toLowerCase();
            const programDate = new Date(card.dataset.date);
            const programReward = card.dataset.reward.toLowerCase();
            
            let showCard = true;
            
            // Search term filter
            if (searchTerm && !programName.includes(searchTerm) && 
                !programLocation.includes(searchTerm) && 
                !card.dataset.description.toLowerCase().includes(searchTerm)) {
                showCard = false;
            }
            
            // Location filter
            if (locationFilter !== 'all' && 
                !programLocation.replace(/\s+/g, '-').toLowerCase().includes(locationFilter)) {
                showCard = false;
            }
            
            // Date filter
            if (dateFilter !== 'all') {
                const monthNames = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
                if (monthNames.includes(dateFilter) && monthNames[programDate.getMonth()] !== dateFilter) {
                    showCard = false;
                }
            }
            
            card.style.display = showCard ? 'block' : 'none';
        });
    }

    function sortPrograms() {
        const sortOption = document.getElementById('sortingOptions').value;
        const programsContainer = document.querySelector('.programs-container');
        const programCards = Array.from(document.querySelectorAll('.program-card'));
        
        programCards.sort((a, b) => {
            if (sortOption === 'date-asc') {
                return new Date(a.dataset.date) - new Date(b.dataset.date);
            } else if (sortOption === 'date-desc') {
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            } else if (sortOption === 'reward-high' || sortOption === 'reward-low') {
                const rewardA = parseInt(a.dataset.reward.match(/\d+/)[0]);
                const rewardB = parseInt(b.dataset.reward.match(/\d+/)[0]);
                
                return sortOption === 'reward-high' ? rewardB - rewardA : rewardA - rewardB;
            }
            return 0;
        });
        
        // Remove all current cards
        programCards.forEach(card => card.remove());
        
        // Add sorted cards back
        programCards.forEach(card => programsContainer.appendChild(card));
    }

    // Mobile dropdown toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Get all dropdown toggle links
        const dropdownToggles = document.querySelectorAll('.features-menu, .user-profile');
        
        // Add click event listener to each dropdown toggle
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                // Check if we're in mobile view
                if (window.innerWidth <= 768) {
                    e.preventDefault(); // Prevent default link behavior
                    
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
                    }
                }
            });
        });
        
        // Close dropdowns when clicking elsewhere
        document.addEventListener('click', function(e) {
            if (!e.target.matches('.features-menu') && !e.target.matches('.user-profile')) {
                const dropdowns = document.querySelectorAll('.dropdown-content');
                dropdowns.forEach(dropdown => {
                    if (dropdown.style.display === 'block' && !dropdown.contains(e.target)) {
                        dropdown.style.display = 'none';
                    }
                });
            }
        });
    });
    </script>
</body>
</html>
Update on 2024-11-08 10:33:24
Update on 2024-11-10 14:24:37
Update on 2024-11-22 07:19:34
Update on 2024-12-27 12:23:51
Update on 2025-02-13 16:56:18
