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

// Initialize variables
$cart_items = [];
$subtotal = 0;
$eco_points = 0;
$success_message = '';
$error_message = '';

// Process remove item from cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_item'])) {
    $cartitem_id = $_POST['cartitem_id'];
    
    // Delete the cart item
    $delete_sql = "DELETE FROM cart_items WHERE cartitem_id = ? AND cart_id IN (SELECT cart_id FROM shopping_cart WHERE user_id = ?)";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("ii", $cartitem_id, $user_id);
    
    if ($delete_stmt->execute()) {
        $success_message = "Item removed from cart successfully!";
    } else {
        $error_message = "Error removing item from cart: " . $delete_stmt->error;
    }
    $delete_stmt->close();
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    // Get the delivery address
    $delivery_address = $_POST['delivery_address'] ?? '';
    
    // Validate delivery address
    if (empty($delivery_address)) {
        $error_message = "Please provide a delivery address.";
    } else {
        // Get the active cart
        $cart_sql = "SELECT cart_id FROM shopping_cart WHERE user_id = ? AND cart_status = 'active'";
        $cart_stmt = $conn->prepare($cart_sql);
        $cart_stmt->bind_param("i", $user_id);
        $cart_stmt->execute();
        $cart_result = $cart_stmt->get_result();
        
        if ($cart_result->num_rows > 0) {
            $cart_row = $cart_result->fetch_assoc();
            $cart_id = $cart_row['cart_id'];
            
            // Calculate total price
            $total_sql = "SELECT SUM(p.price) as total FROM cart_items ci 
                          JOIN product p ON ci.product_id = p.product_id 
                          WHERE ci.cart_id = ?";
            $total_stmt = $conn->prepare($total_sql);
            $total_stmt->bind_param("i", $cart_id);
            $total_stmt->execute();
            $total_result = $total_stmt->get_result();
            $total_row = $total_result->fetch_assoc();
            $total_price = $total_row['total'] ?? 0;
            $total_stmt->close();
            
            // Get product IDs in the cart for status update
            $product_sql = "SELECT product_id FROM cart_items WHERE cart_id = ?";
            $product_stmt = $conn->prepare($product_sql);
            $product_stmt->bind_param("i", $cart_id);
            $product_stmt->execute();
            $product_result = $product_stmt->get_result();
            $product_ids = [];
            while ($product_row = $product_result->fetch_assoc()) {
                $product_ids[] = $product_row['product_id'];
            }
            $product_stmt->close();
            
            // Create order
            $order_sql = "INSERT INTO orders (user_id, order_date, total_price, delivery_address, order_status, cart_id) 
                          VALUES (?, NOW(), ?, ?, 'pending', ?)";
            $order_stmt = $conn->prepare($order_sql);
            $order_stmt->bind_param("idsi", $user_id, $total_price, $delivery_address, $cart_id);
            
            if ($order_stmt->execute()) {
                // Update product status to SOLD
                if (!empty($product_ids)) {
                    $update_product_sql = "UPDATE product SET status = 'SOLD' WHERE product_id IN (" . implode(',', array_fill(0, count($product_ids), '?')) . ")";
                    $update_product_stmt = $conn->prepare($update_product_sql);
                    
                    // Dynamically bind parameters based on the number of product IDs
                    $param_types = str_repeat('i', count($product_ids));
                    $update_product_stmt->bind_param($param_types, ...$product_ids);
                    $update_product_stmt->execute();
                    $update_product_stmt->close();
                }
                
                // Update cart status to 'completed'
                $update_sql = "UPDATE shopping_cart SET cart_status = 'completed' WHERE cart_id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $cart_id);
                $update_stmt->execute();
                $update_stmt->close();
                
                // Create a new active cart for future purchases
                $create_sql = "INSERT INTO shopping_cart (user_id, cart_status) VALUES (?, 'active')";
                $create_stmt = $conn->prepare($create_sql);
                $create_stmt->bind_param("i", $user_id);
                $create_stmt->execute();
                $create_stmt->close();
                
                // Add eco points to user's account (10% of purchase)
                $eco_points_to_add = floor($total_price * 0.1);
                if ($eco_points_to_add > 0) {
                    $update_xp_sql = "UPDATE user_profile SET eco_xp = eco_xp + ? WHERE user_id = ?";
                    $update_xp_stmt = $conn->prepare($update_xp_sql);
                    $update_xp_stmt->bind_param("ii", $eco_points_to_add, $user_id);
                    $update_xp_stmt->execute();
                    $update_xp_stmt->close();
                }
                
                $success_message = "Order placed successfully! Thank you for shopping with EcoMart.";
            } else {
                $error_message = "Error processing order: " . $order_stmt->error;
            }
            $order_stmt->close();
        }
        $cart_stmt->close();
    }
}

// Fetch cart items with product details
$cart_sql = "
    SELECT ci.cartitem_id, p.product_id, p.product_name, p.price, p.category, p.product_media_path, p.product_description
    FROM shopping_cart sc
    JOIN cart_items ci ON sc.cart_id = ci.cart_id
    JOIN product p ON ci.product_id = p.product_id
    WHERE sc.user_id = ? AND sc.cart_status = 'active'
";
$cart_stmt = $conn->prepare($cart_sql);
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

// Process cart items
while ($item = $cart_result->fetch_assoc()) {
    $cart_items[] = $item;
    $subtotal += $item['price'];
    $eco_points += floor($item['price'] * 0.1); // 10% of price as eco points
}
$cart_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - ECO-FORCES</title>
    <link rel="stylesheet" href="../csstyle/styles.css">
    <link rel="stylesheet" href="../csstyle/cart.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../javascripts/navigationbar.js"></script>
    <style>
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-height: 80px;
            resize: vertical;
            font-family: inherit;
            font-size: 14px;
        }
        
        .form-group textarea:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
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
                    <a href="cart.php" class="active">Cart</a>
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

        <main class="cart-page">
            <h1>Your Shopping Cart</h1>
            
            <?php if(isset($success_message) && !empty($success_message)): ?>
            <div class="notification success" id="successNotification"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error_message) && !empty($error_message)): ?>
            <div class="notification error" id="errorNotification"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="cart-container">
                <div id="cartItems" class="cart-items">
                    <?php if (empty($cart_items)): ?>
                        <div class="empty-cart-container">
                            <i class="fas fa-shopping-cart empty-cart-icon"></i>
                            <p class="empty-cart-message">Your cart is empty</p>
                            <a href="ecomart.php" class="start-shopping-btn">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <img src="<?php echo !empty($item['product_media_path']) ? $item['product_media_path'] : '../medias/ecomart/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="item-image">
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                    <p><?php echo htmlspecialchars($item['product_description'] ?? 'No description'); ?></p>
                                    <p class="item-price">$<?php echo number_format($item['price'], 2); ?></p>
                                </div>
                                <div class="item-total">
                                    <p class="item-price">$<?php echo number_format($item['price'], 2); ?></p>
                                    <form method="POST" action="" class="remove-form">
                                        <input type="hidden" name="cartitem_id" value="<?php echo $item['cartitem_id']; ?>">
                                        <button type="submit" name="remove_item" class="remove-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-details">
                        <p>Subtotal: <span id="subtotal">$<?php echo number_format($subtotal, 2); ?></span></p>
                        <p>Eco Points Earned: <span id="ecoPoints"><?php echo $eco_points; ?></span></p>
                        <p class="total">Total: <span id="total">$<?php echo number_format($subtotal, 2); ?></span></p>
                    </div>
                    <?php if (!empty($cart_items)): ?>
                        <form method="POST" action="" id="checkoutForm">
                            <div class="form-group">
                                <label for="delivery_address">Delivery Address:</label>
                                <textarea id="delivery_address" name="delivery_address" required placeholder="Enter your full delivery address"></textarea>
                            </div>
                            <button type="submit" name="checkout" class="confirm-btn">Place Order</button>
                        </form>
                    <?php endif; ?>
                    <a href="ecomart.php" class="continue-shopping">Continue Shopping</a>
                </div>
            </div>
        </main>
    </div>

    <script src="../javascripts/script.js"></script>
    <script>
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
        });
    </script>
</body>
</html>
Update on 2024-11-15 15:44:08
Update on 2024-12-07 11:52:22
Update on 2024-12-13 07:07:56
Update on 2025-01-08 16:43:51
Update on 2025-01-26 22:07:05
Update on 2025-01-30 07:37:07
Update on 2025-02-04 11:47:01
