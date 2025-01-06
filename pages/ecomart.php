<?php
// Debug POST data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    error_log("POST request received: " . print_r($_POST, true));
}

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




// Handle new item submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
    $product_name = $_POST['itemName'];
    $price = $_POST['itemPrice'];
    $category = $_POST['itemCategory'];
    $product_description = $_POST['itemDescription'];  // Corrected variable name
    
    // Handle image upload
    $upload_dir = "../medias/ecomart/";  // Relative path for uploading

    // Check if the directory exists, if not, create it
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);  // Create directory if it doesn't exist
    }

    // Initialize variables for image path and errors
    $product_media_path = "";
    $upload_error = "";

    // Check if the file is uploaded
    if (isset($_FILES['itemImage']) && $_FILES['itemImage']['error'] == 0) {
        $file_name = time() . '_' . basename($_FILES['itemImage']['name']);
        $target_file = $upload_dir . $file_name;  // Full server path to store the image
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check file type
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        if (in_array($file_type, $allowed_types)) {
            // Check file size (limit to 10MB)
            if ($_FILES['itemImage']['size'] < 10000000) {
                // Try uploading the file
                if (move_uploaded_file($_FILES['itemImage']['tmp_name'], $target_file)) {
                    // Save the correct path for the image in the database - fixing the path inconsistency
                    $product_media_path = "../medias/ecomart/" . $file_name;
                } else {
                    $upload_error = "Failed to upload the image.";
                }
            } else {
                $upload_error = "The file is too large. Maximum size is 10MB.";
            }
        } else {
            $upload_error = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    } else {
        $upload_error = "Please select an image to upload.";
    }

    if (empty($upload_error)) {
        // Insert data into the database using the correct column names
        $sql = "INSERT INTO product (user_id, product_media_path, product_name, category, price, product_description, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'Available')";


        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("isssds", $user_id, $product_media_path, $product_name, $category, $price, $product_description);

            // Execute the statement
            if ($stmt->execute()) {
                $success_message = "New item added successfully!";
            } else {
                $error_message = "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error_message = "Error preparing statement: " . $conn->error;
        }
    } else {
        $error_message = $upload_error;
    }
}

// Handle item update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_item'])) {
    // Debug info
    error_log("Update item form submitted");
    error_log("POST data: " . print_r($_POST, true));
    
    // Get product ID from POST or URL parameter
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : '';
    
    // If product_id is empty, try to get it from the URL
    if (empty($product_id) && isset($_GET['edit_id'])) {
        $product_id = $_GET['edit_id'];
        error_log("Using product ID from URL: " . $product_id);
    }
    
    if (empty($product_id)) {
        $error_message = "Error: Product ID is missing.";
        error_log($error_message);
    } else {
        $product_name = $_POST['itemName'];
        $price = $_POST['itemPrice'];
        $category = $_POST['itemCategory'];
        $product_description = $_POST['itemDescription'];  // Corrected variable name
        
        // Debug category value
        error_log("Category from form: " . $category);
        
        // Check if the item belongs to the current user
        $check_sql = "SELECT user_id FROM product WHERE product_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $product_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $check_row = $check_result->fetch_assoc();
        $check_stmt->close();
        
        if ($check_row && $check_row['user_id'] == $user_id) {
            // Process image if a new one is uploaded
            $image_sql = "";
            $upload_dir = "../medias/ecomart/";

            if (isset($_FILES['itemImage']) && $_FILES['itemImage']['error'] == 0) {
                $file_name = time() . '_' . basename($_FILES['itemImage']['name']);
                $target_file = $upload_dir . $file_name;
                $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
                if (in_array($file_type, $allowed_types) && $_FILES['itemImage']['size'] < 10000000) {
                    if (move_uploaded_file($_FILES['itemImage']['tmp_name'], $target_file)) {
                        $product_media_path = "../medias/ecomart/" . $file_name;
                        $image_sql = ", product_media_path = ?";
                    } else {
                        $error_message = "Failed to upload the image.";
                    }
                } else {
                    $error_message = "Invalid file. Only JPG, JPEG, PNG & GIF files under 10MB are allowed.";
                }
            } else if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
                $image_sql = ", product_media_path = ?";
                $product_media_path = "";
            }

            if (!isset($error_message)) {
                // Update the product in the database
                $sql = "UPDATE product SET product_name = ?, price = ?, category = ?, product_description = ?" . $image_sql . " WHERE product_id = ?";

                if ($stmt = $conn->prepare($sql)) {
                    if ($image_sql) {
                        // With new image
                        $stmt->bind_param("sssssi", $product_name, $price, $category, $product_description, $product_media_path, $product_id);
                    } else {
                        // Without new image
                        $stmt->bind_param("ssssi", $product_name, $price, $category, $product_description, $product_id);
                    }

                    if ($stmt->execute()) {
                        $success_message = "Item updated successfully!";
                        
                        // Redirect to avoid resubmission on refresh
                        header("Location: ecomart.php");
                        exit();
                    } else {
                        $error_message = "Error updating item: " . $stmt->error;
                    }

                    $stmt->close();
                } else {
                    $error_message = "Error preparing statement: " . $conn->error;
                }
            }
        } else {
            $error_message = "You don't have permission to edit this item.";
        }
    }
}

// Handle item deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $product_id = $_GET['delete'];
    
    // Check if the item belongs to the current user
    $check_sql = "SELECT user_id FROM product WHERE product_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $product_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_row = $check_result->fetch_assoc();
    $check_stmt->close();
    
    if ($check_row && $check_row['user_id'] == $user_id) {
        // Delete the product
        $sql = "DELETE FROM product WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);

        if ($stmt->execute()) {
            $success_message = "Item deleted successfully!";
        } else {
            $error_message = "Error deleting item: " . $stmt->error;
        }

        $stmt->close();
        
        // Redirect to avoid resubmission on refresh
        header("Location: ecomart.php");
        exit();
    } else {
        $error_message = "You don't have permission to delete this item.";
    }
}

// Handle add to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id']; // Assuming user_id is stored in session
    
    // Check if a cart exists for this user
    $cart_sql = "SELECT cart_id FROM shopping_cart WHERE user_id = ? AND cart_status = 'active'";
    $cart_stmt = $conn->prepare($cart_sql);
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();

    // If no active cart exists, create one
    if ($cart_result->num_rows == 0) {
        $create_cart_sql = "INSERT INTO shopping_cart (user_id, cart_status) VALUES (?, 'active')";
        $create_stmt = $conn->prepare($create_cart_sql);
        $create_stmt->bind_param("i", $user_id);
        $create_stmt->execute();
        $cart_id = $conn->insert_id;
        $create_stmt->close();
    } else {
        $cart_row = $cart_result->fetch_assoc();
        $cart_id = $cart_row['cart_id'];
    }
    $cart_stmt->close();

    // Check if product is already in cart
    $check_sql = "SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $cart_id, $product_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Product already in cart
        $success_message = "Item already in cart!";
    } else {
        // Add new cart item
        $insert_sql = "INSERT INTO cart_items (cart_id, product_id) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ii", $cart_id, $product_id);

        if ($insert_stmt->execute()) {
            $success_message = "Item added to cart successfully!";
        } else {
            $error_message = "Error adding to cart: " . $insert_stmt->error;
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}

// Fetch items from the database - only show available items
$sql = "SELECT p.product_id, p.product_name, p.price, p.category, p.status, p.product_media_path, p.product_description, p.user_id, u.username 
        FROM product p 
        LEFT JOIN user_profile u ON p.user_id = u.user_id
        WHERE p.status = 'Available'";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces | Ecomart</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/ecomart.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Notification Styles */
        .notification {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #14ff72;
            color: #000;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: opacity 0.5s ease;
            opacity: 1;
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
                        <a href="ecomart.php" class="active">Ecomart</a>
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
            </div>
        </nav>
    </header>
    <div class="container">
        <?php if(isset($success_message)): ?>
        <div class="notification" id="successNotification"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
        <div class="notification" id="errorNotification" style="background-color: #f44336; color: white;"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="ecomart-header">
            <div class="categories-wrapper">
                <button class="category-nav-btn prev-btn" onclick="scrollCategories('left')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="categories">
                    <button class="category-btn active" onclick="filterItems('all')">All</button>
                    <button class="category-btn" onclick="filterItems('electronics')">Electronics</button>
                    <button class="category-btn" onclick="filterItems('furniture')">Furniture</button>
                    <button class="category-btn" onclick="filterItems('clothing')">Clothing</button>
                    <button class="category-btn" onclick="filterItems('books')">Books</button>
                    <button class="category-btn" onclick="filterItems('others')">Others</button>
                </div>
                <button class="category-nav-btn next-btn" onclick="scrollCategories('right')">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="action-icons">
                <div class="search-container">
                    <input type="text" id="searchField" class="search-input" placeholder="Search items..." onkeyup="searchItems()" style="display: none;">
                    <i class="fas fa-search" onclick="toggleSearch()"></i>
                </div>
                <i class="fas fa-user-tag" onclick="showMyListings()" title="My Listings"></i>
                <i class="fas fa-plus" onclick="toggleAddListing()" title="Add New Item"></i>
            </div>
        </div>

        <div class="items-grid" id="itemsContainer">
            <?php
            // Display products from the database using the correct column names
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Handle undefined array keys by providing a fallback value
                    $category = isset($row['category']) ? htmlspecialchars($row['category']) : 'Unknown';
                    $product_id = isset($row['product_id']) ? htmlspecialchars($row['product_id']) : 'Unknown';
                    $product_name = isset($row['product_name']) ? htmlspecialchars($row['product_name']) : 'Unknown';
                    $price = isset($row['price']) ? number_format($row['price'], 2) : '0.00';
                    $product_media_path = isset($row['product_media_path']) ? htmlspecialchars($row['product_media_path']) : '../assets/placeholder.png';
                    $product_description = isset($row['product_description']) ? htmlspecialchars($row['product_description']) : 'No description';
                    $user_id = isset($row['user_id']) ? $row['user_id'] : '';
                    $username = isset($row['username']) ? htmlspecialchars($row['username']) : 'Unknown';
                    
                    // Check if image exists, use placeholder if not
                    if (empty($product_media_path)) {
                        $product_media_path = "../assets/placeholder.png";
                    } else {
                        // Check if the file exists using server path
                        $file_path = $_SERVER['DOCUMENT_ROOT'] . str_replace("../", "/EcoForce/", $product_media_path);
                        if (!file_exists($file_path)) {
                            $product_media_path = "../assets/placeholder.png";
                        }
                    }
            
                    // Display the product card
                    echo '<div class="item-card" 
                            data-category="' . $category . '" 
                            data-id="' . $product_id . '" 
                            data-name="' . $product_name . '" 
                            data-price="' . $row['price'] . '" 
                            data-description="' . $product_description . '" 
                            data-image="' . $product_media_path . '"
                            data-userid="' . $user_id . '"
                            data-username="' . $username . '">
                            <img src="' . $product_media_path . '" alt="' . $product_name . '">
                            <div class="item-card-content">
                                <h3>' . $product_name . '</h3>
                                <div class="price">$' . $price . '</div>
                                <div class="category">' . $category . '</div>
                            </div>
                        </div>';
                }
            } else {
                echo "<div class='no-results'><i class='fas fa-search'></i>No items found.</div>";
            }
            ?>
        </div>

        <!-- Item Detail Modal -->
        <div id="itemDetailModal" class="detail-modal">
            <div class="detail-content">
                <span class="close-btn" onclick="closeItemDetails()">&times;</span>
                <div class="item-details">
                    <div class="item-image">
                        <img id="detailImage" src="" alt="Product Image">
                    </div>
                    <div class="item-info">
                        <h2 id="detailName"></h2>
                        <p class="price" id="detailPrice"></p>
                        <p class="description" id="detailDescription"></p>
                        <p class="seller">Seller: <span id="detailSeller"></span></p>
                        
                        <form method="POST" action="" class="add-to-cart-form" id="otherUserActions">
                            <input type="hidden" name="product_id" id="ProductIDField" value="">
                            <div class="action-buttons">
                                <button type="submit" name="add_to_cart" class="action-button add-to-cart-btn">Add to Cart</button>
                            </div>
                        </form>
                        
                        <div class="item-actions" id="itemActions" style="display: none;">
                            <input type="hidden" id="itemDetailProductID" name="product_id" value="">
                            <div class="action-buttons">
                                <button onclick="openEditModal(document.getElementById('itemDetailProductID').value)" class="action-button edit-btn">Edit</button>
                                <button onclick="confirmDelete()" class="action-button delete-btn">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Item Modal -->
        <div id="addItemModal" class="modal" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <span class="close-btn" onclick="closeAddListing()">&times;</span>
                    <h2>Add New Listing</h2>
                    <form id="addItemForm" method="POST" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="itemName">Item Name:</label>
                            <input type="text" id="itemName" name="itemName" required>
                        </div>
                        <div class="form-group">
                            <label for="itemPrice">Price:</label>
                            <input type="number" id="itemPrice" name="itemPrice" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="itemCategory">Category:</label>
                            <select id="itemCategory" name="itemCategory" required>
                                <option value="electronics">Electronics</option>
                                <option value="furniture">Furniture</option>
                                <option value="clothing">Clothing</option>
                                <option value="books">Books</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="itemDescription">Description:</label>
                            <textarea id="itemDescription" name="itemDescription" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="itemImage">Product Image:</label>
                            <div class="file-upload-container" onclick="document.getElementById('itemImage').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload image or drag and drop</p>
                                <p class="small">(JPG, JPEG, PNG, GIF files only, max 10MB)</p>
                            </div>
                            <input type="file" id="itemImage" name="itemImage" style="display: none;" accept="image/*" required onchange="previewImage(this)">
                            <img id="imagePreview" src="#" alt="Image Preview">
                        </div>
                        <input type="hidden" name="add_item" value="1">
                        <button type="submit" class="add-item-btn">Add Item</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Edit Item Modal -->
        <div id="editItemModal" class="modal" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <span class="close-btn" onclick="closeEditModal()">&times;</span>
                    <h2>Edit Listing</h2>
                    <form id="editItemForm" method="POST" action="ecomart.php" enctype="multipart/form-data" onsubmit="return setFormAction(this);">
                        <div class="form-group">
                            <label for="editItemName">Item Name:</label>
                            <input type="text" id="editItemName" name="itemName" required>
                        </div>
                        <div class="form-group">
                            <label for="editItemPrice">Price:</label>
                            <input type="number" id="editItemPrice" name="itemPrice" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="editItemCategory">Category:</label>
                            <select id="editItemCategory" name="itemCategory" required>
                                <option value="electronics">Electronics</option>
                                <option value="furniture">Furniture</option>
                                <option value="clothing">Clothing</option>
                                <option value="books">Books</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editItemDescription">Description:</label>
                            <textarea id="editItemDescription" name="itemDescription" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="editItemImage">Product Image: (Leave empty to keep current image)</label>
                            <div class="file-upload-container" onclick="document.getElementById('editItemImage').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload a new image or drag and drop</p>
                                <p class="small">(JPG, JPEG, PNG, GIF files only, max 10MB)</p>
                            </div>
                            <input type="file" id="editItemImage" name="itemImage" style="display: none;" accept="image/*" onchange="previewUpdateImage(this)">
                            <div id="imagePreviewContainer" style="position: relative; display: inline-block;">
                                <img id="updateImagePreview" src="#" alt="Image Preview" style="display: none; max-width: 100%; max-height: 200px; margin-top: 10px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                                <button type="button" id="removeImageBtn" onclick="removeImage()" style="position: absolute; top: 5px; right: 5px; background: rgba(255,0,0,0.7); color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; display: none;">×</button>
                            </div>
                            <input type="hidden" id="removeImageFlag" name="remove_image" value="0">
                        </div>
                        <input type="hidden" id="editProductID" name="product_id" value="">
                        <input type="hidden" id="debugProductID" name="debug_product_id" value="">
                        <input type="hidden" name="update_item" value="1">
                        <button type="submit" class="add-item-btn">Update Item</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Get current user ID from PHP session
    const currentUserId = "<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>";
    
    // Auto-hide notifications after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        // Set a flag to prevent modal from opening on page load
        window.pageLoadTriggered = true;
        
        // Reset the flag after a short delay to allow normal operation
        setTimeout(() => {
            window.pageLoadTriggered = false;
        }, 1000);
        
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notification => {
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 500);
            }, 5000);
        });
        
        // Close any open modals on page load
        const itemDetailModal = document.getElementById('itemDetailModal');
        if (itemDetailModal) {
            itemDetailModal.style.display = 'none';
        }
    });
    
    // Show notification if it exists
    document.addEventListener('DOMContentLoaded', function() {
        const successNotification = document.getElementById('successNotification');
        const errorNotification = document.getElementById('errorNotification');
        
        if (successNotification) {
            successNotification.style.display = 'block';
            setTimeout(() => {
                successNotification.style.display = 'none';
            }, 3000);
        }
        
        if (errorNotification) {
            errorNotification.style.display = 'block';
            setTimeout(() => {
                errorNotification.style.display = 'none';
            }, 3000);
        }
        
        // Initialize sorting - default to my-listings first
        // Removed sortItems function call
        
        // Add drag and drop functionality for file uploads
        const dropZones = document.querySelectorAll('.file-upload-container');
        
        dropZones.forEach(dropZone => {
            const fileInput = dropZone.nextElementSibling;
            
            dropZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = '#14ff72';
                this.style.backgroundColor = 'rgba(20, 255, 114, 0.1)';
            });
            
            dropZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = '#444';
                this.style.backgroundColor = 'transparent';
            });
            
            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '#444';
                this.style.backgroundColor = 'transparent';
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    if (fileInput.id === 'itemImage') {
                        previewImage(fileInput);
                    } else if (fileInput.id === 'editItemImage') {
                        previewUpdateImage(fileInput);
                    }
                }
            });
        });
        
        // Make search field visible by default
        const searchField = document.getElementById('searchField');
        if (searchField) {
            searchField.style.display = 'none';
        }
    });

    // Toggle search input
    function toggleSearch() {
        const searchField = document.getElementById('searchField');
        if (searchField.style.display === 'none') {
            searchField.style.display = 'block';
            searchField.focus();
        } else {
            searchField.style.display = 'none';
        }
    }

    // Show only my listings
    function showMyListings() {
        const items = document.querySelectorAll('.item-card');
        const myListingsIcon = document.querySelector('.fa-user-tag');
        
        // Check if we're already showing only my listings
        const showingOnlyMyListings = myListingsIcon.classList.contains('active');
        
        if (showingOnlyMyListings) {
            // Show all listings
            items.forEach(item => {
                item.style.display = 'block';
            });
            myListingsIcon.classList.remove('active');
            
            // Re-activate the "All" category button
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelector('.category-btn[onclick="filterItems(\'all\')"]').classList.add('active');
        } else {
            // Show only my listings
            items.forEach(item => {
                if (item.dataset.userid === currentUserId) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            myListingsIcon.classList.add('active');
            
            // Deselect all category buttons
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
        }
        
        // Check if no items are visible
        checkNoResults();
    }

    // Search items
    function searchItems() {
        const searchField = document.getElementById('searchField');
        const searchQuery = searchField.value.toLowerCase();
        const items = document.querySelectorAll('.item-card');
        
        items.forEach(item => {
            const itemName = item.dataset.name.toLowerCase();
            const itemDescription = item.dataset.description.toLowerCase();
            const itemCategory = item.dataset.category.toLowerCase();
            
            if (itemName.includes(searchQuery) || 
                itemDescription.includes(searchQuery) || 
                itemCategory.includes(searchQuery)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Check if no items are visible
        checkNoResults();
    }

    // Check if no items are visible and display a message
    function checkNoResults() {
        const items = document.querySelectorAll('.item-card');
        const visibleItems = Array.from(items).filter(item => item.style.display !== 'none');
        const noResultsElement = document.querySelector('.no-results');
        
        if (visibleItems.length === 0) {
            if (!noResultsElement) {
                const itemsContainer = document.getElementById('itemsContainer');
                const noResults = document.createElement('div');
                noResults.className = 'no-results';
                noResults.innerHTML = '<i class="fas fa-search"></i><p>No items match your search.</p>';
                itemsContainer.appendChild(noResults);
            }
        } else {
            if (noResultsElement) {
                noResultsElement.remove();
            }
        }
    }

    // Filter items by category
    function filterItems(category) {
        const items = document.querySelectorAll('.item-card');
        items.forEach(item => {
            if (category === 'all' || item.dataset.category.toLowerCase() === category.toLowerCase()) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Update active button
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`.category-btn[onclick="filterItems('${category}')"]`).classList.add('active');
        
        // Check if no items are visible
        checkNoResults();
    }

    // Show item details
    document.addEventListener('DOMContentLoaded', function() {
        const itemCards = document.querySelectorAll('.item-card');
        itemCards.forEach(itemCard => {
            itemCard.addEventListener('click', function() {
                // Prevent function from running if it was triggered by a page load event
                if (window.pageLoadTriggered) {
                    return;
                }
                
                const modal = document.getElementById('itemDetailModal');
                const detailImage = document.getElementById('detailImage');
                const detailName = document.getElementById('detailName');
                const detailPrice = document.getElementById('detailPrice');
                const detailDescription = document.getElementById('detailDescription');
                const detailSeller = document.getElementById('detailSeller');
                const productIDField = document.getElementById('ProductIDField');
                const itemActions = document.getElementById('itemActions');
                const otherUserActions = document.getElementById('otherUserActions');
                const itemDetailProductID = document.getElementById('itemDetailProductID');
                
                // Get data from the item card
                const productId = itemCard.getAttribute('data-id');
                const name = itemCard.getAttribute('data-name');
                const price = itemCard.getAttribute('data-price');
                const description = itemCard.getAttribute('data-description');
                const image = itemCard.getAttribute('data-image');
                const userId = itemCard.getAttribute('data-userid');
                const username = itemCard.getAttribute('data-username');
                
                // Set values in the modal
                detailImage.src = image;
                detailName.textContent = name;
                detailPrice.textContent = '$' + parseFloat(price).toFixed(2);
                detailDescription.textContent = description || 'No description';
                detailSeller.textContent = username;
                productIDField.value = productId;
                
                // Show edit/delete buttons if this is the user's own listing
                if (userId === currentUserId) {
                    itemActions.style.display = 'block';
                    otherUserActions.style.display = 'none';
                    itemDetailProductID.value = productId;
                } else {
                    itemActions.style.display = 'none';
                    otherUserActions.style.display = 'block';
                }
                
                // Show the modal
                modal.style.display = 'flex';
                
                // Ensure the modal is on top of everything
                modal.style.zIndex = "10002";
                document.querySelector('.detail-content').style.zIndex = "10003";
                
                // Prevent body scrolling when modal is open
                document.body.style.overflow = 'hidden';
                
                // Scroll to top of modal content on mobile
                if (window.innerWidth <= 480) {
                    setTimeout(() => {
                        const detailContent = document.querySelector('.detail-content');
                        if (detailContent) {
                            detailContent.scrollTop = 0;
                        }
                    }, 100);
                }
            });
        });
    });

    // Close item details modal
    function closeItemDetails() {
        document.getElementById('itemDetailModal').style.display = 'none';
        // Restore body scrolling
        document.body.style.overflow = '';
    }
    
    // Add Item Modal
    function toggleAddListing() {
        const modal = document.getElementById('addItemModal');
        modal.style.display = modal.style.display === 'none' ? 'flex' : 'none';
        if (modal.style.display === 'flex') {
            document.body.style.overflow = 'hidden';
            // Scroll to top to ensure modal is visible
            window.scrollTo(0, 0);
            
            // Ensure the modal is on top of everything
            modal.style.zIndex = "10002";
            document.querySelector('#addItemModal .modal-dialog').style.zIndex = "10003";
            document.querySelector('#addItemModal .modal-content').style.zIndex = "10003";
        } else {
            document.body.style.overflow = 'auto';
        }
    }

    function closeAddListing() {
        const modal = document.getElementById('addItemModal');
        const preview = document.getElementById('imagePreview');
        const form = document.getElementById('addItemForm');
        
        modal.style.display = 'none';
        preview.style.display = 'none';
        document.body.style.overflow = 'auto';
        form.reset();
    }
    
    // Preview image before upload
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Function to close the Edit modal
    function closeEditModal() {
        document.getElementById('editItemModal').style.display = 'none';
        // Not resetting the form so that if the user reopens it, they don't lose their edits
        document.body.style.overflow = 'auto';
    }

    function previewUpdateImage(input) {
        const preview = document.getElementById('updateImagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                document.getElementById('removeImageBtn').style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        document.getElementById('updateImagePreview').style.display = 'none';
        document.getElementById('removeImageBtn').style.display = 'none';
        document.getElementById('removeImageFlag').value = 1;
        document.getElementById('editItemImage').value = ''; // Reset the file input
    }

    function confirmDelete() {
        if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
            const productId = document.getElementById('itemDetailProductID').value;
            window.location.href = `?delete=${productId}`;
        }
    }

    // Function to open the Edit Item Modal
    function openEditModal(productId) {
        // Find the item card with this product ID
        const itemCard = document.querySelector(`.item-card[data-id="${productId}"]`);
        
        if (itemCard) {
            // Get data from the item card
            const name = itemCard.getAttribute('data-name');
            const price = itemCard.getAttribute('data-price');
            const category = itemCard.getAttribute('data-category');
            const description = itemCard.getAttribute('data-description');
            const image = itemCard.getAttribute('data-image');
            
            console.log("Found item data:", { name, price, category, description });
            
            // Set values in the edit form
            document.getElementById('editItemName').value = name;
            document.getElementById('editItemPrice').value = price;
            
            // Set category - make sure it matches one of the options
            const categorySelect = document.getElementById('editItemCategory');
            const categoryLower = category.toLowerCase();
            
            // First try exact match
            let categoryFound = false;
            for (let i = 0; i < categorySelect.options.length; i++) {
                if (categorySelect.options[i].value === categoryLower) {
                    categorySelect.selectedIndex = i;
                    categoryFound = true;
                    break;
                }
            }
            
            // If no match found, default to first option
            if (!categoryFound && categorySelect.options.length > 0) {
                categorySelect.selectedIndex = 0;
                console.log("Category not found in options, defaulting to first option");
            }
            
            document.getElementById('editItemDescription').value = description || '';
            
            // Set the product ID in the edit form
            document.getElementById('editProductID').value = productId;
            document.getElementById('debugProductID').value = productId;
            console.log("Set product ID in form:", document.getElementById('editProductID').value);
            
            // Show the current image in the preview
            const updateImagePreview = document.getElementById('updateImagePreview');
            if (updateImagePreview && image) {
                updateImagePreview.src = image;
                updateImagePreview.style.display = 'block';
                updateImagePreview.style.maxWidth = '100%';
                updateImagePreview.style.maxHeight = '200px';
                updateImagePreview.style.marginTop = '10px';
                document.getElementById('removeImageBtn').style.display = 'block';
            }
        } else {
            console.error("Could not find item card for product ID:", productId);
        }
        
        document.getElementById('editItemModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Set z-index to ensure it's above the navigation
        document.getElementById('editItemModal').style.zIndex = "10002";
        document.querySelector('#editItemModal .modal-dialog').style.zIndex = "10003";
        document.querySelector('#editItemModal .modal-content').style.zIndex = "10003";
    }

    function scrollCategories(direction) {
        const categories = document.querySelector('.categories');
        const scrollAmount = 200; // Adjust as needed
        
        if (direction === 'left') {
            categories.scrollLeft -= scrollAmount;
        } else {
            categories.scrollLeft += scrollAmount;
        }
    }

    // Add submit event listener to edit form
    document.addEventListener('DOMContentLoaded', function() {
        const editForm = document.getElementById('editItemForm');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                // Check if product_id is set
                const productId = document.getElementById('editProductID').value;
                if (!productId) {
                    e.preventDefault();
                    alert('Error: Product ID is missing. Please try again.');
                    return false;
                }
                console.log('Submitting edit form with product ID:', productId);
            });
        }
    });

    // Function to set the form action with the product ID
    function setFormAction(form) {
        const productId = document.getElementById('editProductID').value;
        if (!productId) {
            alert('Error: Product ID is missing. Please try again.');
            return false;
        }
        
        // Update the form action to include the product ID
        form.action = 'ecomart.php?edit_id=' + productId;
        console.log('Form action set to:', form.action);
        return true;
    }
</script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
Update on 2024-11-08 18:44:48
Update on 2024-12-01 17:57:56
Update on 2024-12-01 19:29:24
Update on 2024-12-05 00:15:36
Update on 2024-12-09 20:00:28
Update on 2024-12-11 19:03:30
Update on 2024-12-13 04:38:30
Update on 2024-12-28 18:07:29
Update on 2025-01-06 08:39:09
