<?php
// Include necessary files
require_once 'connection.php';
require_once 'session_manager.php';

// Start error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isLoggedIn()) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Get user information from session
$username = getCurrentUsername();
$user_id = getCurrentUserId();
$eco_xp = getCurrentUserEcoXP();

// Fetch pickup locations from database
$pickup_query = "SELECT * FROM ecopickup ORDER BY pickup_date ASC";
$pickup_result = $conn->query($pickup_query);

// Fetch distinct pickup locations for filter
$locations_query = "SELECT DISTINCT pickup_location FROM ecopickup";
$locations_result = $conn->query($locations_query);

// Fetch distinct months for filter
$months_query = "SELECT DISTINCT MONTH(pickup_date) as month, YEAR(pickup_date) as year FROM ecopickup ORDER BY year, month";
$months_result = $conn->query($months_query);

// Store all pickup data for JavaScript filtering
$all_pickups = [];
if ($pickup_result && $pickup_result->num_rows > 0) {
    while($pickup = $pickup_result->fetch_assoc()) {
        $all_pickups[] = $pickup;
    }
    // Reset the result pointer for later use
    $pickup_result->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces | EcoPickup</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/ecopickup.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <style>
        /* Custom styles to override ecopickup.css */
        body {
            background-color: #121212;
            color: #fff;
        }
        
        .container {
            padding: 80px 20px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .pickups-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding: 10px;
        }
        
        .pickup-card {
            max-width: 320px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
            background-color: #222;
            border-top: 1px solid rgba(20, 255, 114, 0.2);
        }
        
        .pickup-location {
            color: #fff;
            font-weight: 600;
        }
        
        .pickup-details {
            color: #ccc;
        }
        
        .join-btn {
            background-color: #14ff72;
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .join-btn:hover {
            background-color: #0ce665;
            transform: translateY(-2px);
        }
        
        .filter-section {
            background-color: #222;
            border-top: 1px solid rgba(20, 255, 114, 0.2);
        }
        
        .filter-group label {
            color: #fff;
        }
        
        .filter-group input,
        .filter-group select {
            background-color: #333;
            color: #fff;
            border: 1px solid #444;
        }
        
        .clear-filters-btn {
            background-color: #333;
            color: #ccc;
            border: 1px solid #444;
        }
        
        .clear-filters-btn:hover {
            color: #14ff72;
        }
        
        /* Modal styles */
        .modal-content {
            background-color: #222;
            color: #fff;
        }
        
        .modal-title {
            color: #14ff72;
            border-bottom: 2px solid #14ff72;
        }
        
        .form-group label {
            color: #fff;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            background-color: #333;
            color: #fff;
            border: 1px solid #444;
        }
        
        /* Profile image styling */
        .profile-img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
            border: 2px solid #14ff72;
        }
        
        .no-pickups {
            background-color: #222;
            color: #ccc;
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }
        
        /* Info section styling */
        .info-section-container {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
        .info-section {
            padding: 10px;
        }
        
        .info-box {
            background-color: #222;
            border: 2px solid #14ff72;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            position: relative;
        }
        
        .info-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #14ff72, #0ce665);
            border-radius: 15px 15px 0 0;
        }
        
        .info-card {
            flex: 1;
            min-width: 280px;
            padding: 15px;
            background-color: #333;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
        }
        
        .info-card i {
            font-size: 24px;
            color: #14ff72;
            margin-bottom: 15px;
            display: block;
        }
        
        .info-card h3 {
            color: #14ff72;
            margin-bottom: 15px;
            font-size: 1.3rem;
            border-bottom: 1px solid rgba(20, 255, 114, 0.3);
            padding-bottom: 8px;
        }
        
        .info-card ul {
            padding-left: 20px;
        }
        
        .info-card li {
            margin-bottom: 10px;
            color: #fff;
            line-height: 1.5;
        }
        
        /* Status colors */
        .status-upcoming {
            background-color: rgba(20, 255, 114, 0.2);
            color: #14ff72;
        }
        
        .status-completed {
            background-color: rgba(0, 100, 255, 0.2);
            color: #0088ff;
        }
        
        .status-cancelled {
            background-color: rgba(255, 50, 50, 0.2);
            color: #ff5050;
        }
        
        /* No pickups message */
        .no-pickups {
            background-color: #222;
            color: #ccc;
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }
        
        @media screen and (max-width: 768px) {
            .pickups-list {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 15px;
            }
            
            .pickup-card {
                max-width: 100%;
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
                        <a href="ecoprogram.php">EcoProgram</a>
                        <a href="ecopickup.php" class="active">EcoPickup</a>
                        <a href="ecoforum.php">EcoForum</a>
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
                        $first_letter = getUserTextAvatar();
                        ?>
                        
                        <?php if (!$use_text_avatar): ?>
                        <img src="<?php echo $profile_pic; ?>" alt="User Profile" class="profile-img">
                        <?php else: ?>
                        <div class="nav-text-avatar profile-img">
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
        <section class="pickup-hero">
            <h1>Eco-Pickup Van Locations</h1>
            <p>Find the nearest eco-pickup van in your area</p>
        </section>

        <div class="filter-section">
            <div class="filter-group">
                <label>Filter by Location:</label>
                <select id="location-filter">
                    <option value="">All Locations</option>
                    <?php 
                    if ($locations_result && $locations_result->num_rows > 0) {
                        while($location = $locations_result->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($location['pickup_location']) . '">' . 
                                 htmlspecialchars($location['pickup_location']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Filter by Month:</label>
                <select id="month-filter">
                    <option value="">All Months</option>
                    <?php 
                    if ($months_result && $months_result->num_rows > 0) {
                        while($month_data = $months_result->fetch_assoc()) {
                            $month = $month_data['month'];
                            $year = $month_data['year'];
                            $month_name = date('F', mktime(0, 0, 0, $month, 1, $year));
                            $month_year = $month_name . ' ' . $year;
                            $month_value = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
                            echo '<option value="' . $month_value . '">' . $month_year . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <button class="clear-filters-btn" id="clear-filters">
                <i class="fas fa-sync-alt"></i> Clear Filters
            </button>
        </div>

        <div class="pickups-list">
            <?php
            if ($pickup_result && $pickup_result->num_rows > 0) {
                while($pickup = $pickup_result->fetch_assoc()) {
                    $pickup_date = date('F j, Y', strtotime($pickup['pickup_date']));
                    $month_year = date('Y-m', strtotime($pickup['pickup_date']));
                    $day = date('l, jS', strtotime($pickup['pickup_date'])); // Day of week and day of month
                    ?>
                    <div class="pickup-card" 
                         data-location="<?php echo htmlspecialchars($pickup['pickup_location']); ?>" 
                         data-month="<?php echo $month_year; ?>">
                        <div class="pickup-status active"></div>
                        <div class="pickup-header">
                            <div class="pickup-area">
                                <i class="fas fa-map-marker-alt"></i>
                                <span class="area-name"><?php echo htmlspecialchars($pickup['pickup_location']); ?></span>
                            </div>
                            <div class="pickup-date"><?php echo $pickup_date; ?></div>
                        </div>
                        <div class="pickup-details">
                            <div class="time-slots">
                                <i class="fas fa-calendar-day"></i>
                                <span class="day"><?php echo $day; ?></span>
                            </div>
                            <div class="time-slots">
                                <i class="fas fa-clock"></i>
                                <span class="slots"><?php echo htmlspecialchars($pickup['pickup_time']); ?></span>
                            </div>
                            <div class="accepted-waste">
                                <i class="fas fa-recycle"></i>
                                <span class="waste-types">Recyclables, Electronics, Organic Waste</span>
                            </div>
                        </div>
                        <div class="pickup-footer">
                            <div class="capacity-info">
                                <i class="fas fa-box"></i>
                                <span class="capacity">Capacity: Available</span>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-phone"></i>
                                <span class="contact">Contact: (123) 456-7890</span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="no-results">No pickup locations available at the moment. Please check back later!</div>';
            }
            ?>
        </div>

        <div class="info-section-container">
            <div class="info-section">
                <div class="info-box">
                    <div class="info-card">
                        <i class="fas fa-info-circle"></i>
                        <h3>How It Works</h3>
                        <ul>
                            <li>Check van locations in your area</li>
                            <li>Note the time slots available</li>
                            <li>Bring your waste during the specified hours</li>
                            <li>Earn Eco Points for your contribution</li>
                        </ul>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Important Notes</h3>
                        <ul>
                            <li>Please segregate your waste properly</li>
                            <li>Bring valid ID for hazardous waste disposal</li>
                            <li>Check capacity before bringing large items</li>
                            <li>Contact the van operator if needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Main JavaScript functionality for EcoPickup page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize pickup form submission
            const pickupForm = document.getElementById('pickupForm');
            if (pickupForm) {
                pickupForm.addEventListener('submit', function(e) {
                    // Form validation happens here
                    // (existing form validation code)
                });
            }
            
            // Handle pickup date selection
            const dateInput = document.getElementById('pickup_date');
            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    // Date-related logic here
                });
            }
            
            // Other EcoPickup specific functionality
        });
        
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const locationFilter = document.getElementById('location-filter');
            const monthFilter = document.getElementById('month-filter');
            const clearFiltersBtn = document.getElementById('clear-filters');
            const pickupCards = document.querySelectorAll('.pickup-card');
            
            function applyFilters() {
                const selectedLocation = locationFilter.value;
                const selectedMonth = monthFilter.value;
                
                pickupCards.forEach(card => {
                    const cardLocation = card.dataset.location;
                    const cardMonth = card.dataset.month;
                    
                    const locationMatch = !selectedLocation || cardLocation === selectedLocation;
                    const monthMatch = !selectedMonth || cardMonth === selectedMonth;
                    
                    if (locationMatch && monthMatch) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Check if no results are visible
                const visibleCards = Array.from(pickupCards).filter(card => card.style.display !== 'none');
                const noResultsElement = document.querySelector('.no-results');
                
                if (visibleCards.length === 0) {
                    if (!noResultsElement) {
                        const noResults = document.createElement('div');
                        noResults.className = 'no-results';
                        noResults.textContent = 'No pickup locations found matching your filters.';
                        document.querySelector('.pickups-list').appendChild(noResults);
                    }
                } else {
                    if (noResultsElement) {
                        noResultsElement.remove();
                    }
                }
            }
            
            function clearFilters() {
                locationFilter.value = '';
                monthFilter.value = '';
                applyFilters();
            }
            
            locationFilter.addEventListener('change', applyFilters);
            monthFilter.addEventListener('change', applyFilters);
            clearFiltersBtn.addEventListener('click', clearFilters);
        });
    </script>
</body>
</html>Update on 2024-12-02 06:13:52
Update on 2024-12-29 23:11:50
Update on 2025-01-02 09:45:11
Update on 2025-01-31 11:07:21
Update on 2025-02-12 20:50:28
