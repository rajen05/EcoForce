<?php
// Include database connection
require_once '../pages/connection.php';

// Create shopping_cart table if it doesn't exist
$shopping_cart_sql = "
CREATE TABLE IF NOT EXISTS shopping_cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cart_status ENUM('active', 'completed', 'abandoned') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES user_profile(user_id) ON DELETE CASCADE
)";

if ($conn->query($shopping_cart_sql) === TRUE) {
    echo "shopping_cart table created successfully<br>";
} else {
    echo "Error creating shopping_cart table: " . $conn->error . "<br>";
}

// Create cart_items table if it doesn't exist
$cart_items_sql = "
CREATE TABLE IF NOT EXISTS cart_items (
    cartitem_id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (cart_id) REFERENCES shopping_cart(cart_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES product(product_id) ON DELETE CASCADE
)";

if ($conn->query($cart_items_sql) === TRUE) {
    echo "cart_items table created successfully<br>";
} else {
    echo "Error creating cart_items table: " . $conn->error . "<br>";
}

// Create orders table if it doesn't exist
$orders_sql = "
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    order_status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    cart_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user_profile(user_id) ON DELETE CASCADE,
    FOREIGN KEY (cart_id) REFERENCES shopping_cart(cart_id) ON DELETE CASCADE
)";

if ($conn->query($orders_sql) === TRUE) {
    echo "orders table created successfully<br>";
} else {
    echo "Error creating orders table: " . $conn->error . "<br>";
}

// Check if delivery_address column exists in orders table, if not add it
$check_column_sql = "SHOW COLUMNS FROM orders LIKE 'delivery_address'";
$check_column_result = $conn->query($check_column_sql);

if ($check_column_result->num_rows == 0) {
    // Column doesn't exist, add it
    $add_column_sql = "ALTER TABLE orders ADD COLUMN delivery_address TEXT NOT NULL AFTER total_price";
    if ($conn->query($add_column_sql) === TRUE) {
        echo "Added delivery_address column to orders table<br>";
    } else {
        echo "Error adding delivery_address column: " . $conn->error . "<br>";
    }
}

// Create active cart for each user if they don't have one
$users_sql = "SELECT user_id FROM user_profile";
$users_result = $conn->query($users_sql);

if ($users_result->num_rows > 0) {
    while ($user = $users_result->fetch_assoc()) {
        $user_id = $user['user_id'];
        
        // Check if user already has an active cart
        $check_sql = "SELECT cart_id FROM shopping_cart WHERE user_id = ? AND cart_status = 'active'";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            // Create a new active cart for the user
            $create_sql = "INSERT INTO shopping_cart (user_id, cart_status) VALUES (?, 'active')";
            $create_stmt = $conn->prepare($create_sql);
            $create_stmt->bind_param("i", $user_id);
            
            if ($create_stmt->execute()) {
                echo "Created active cart for user ID: " . $user_id . "<br>";
            } else {
                echo "Error creating cart for user ID: " . $user_id . " - " . $create_stmt->error . "<br>";
            }
            $create_stmt->close();
        }
        $check_stmt->close();
    }
}

echo "<p>Setup complete! <a href='ecomart.php'>Go to EcoMart</a></p>";
?>
Update on 2024-11-10 22:37:10
Update on 2024-12-01 23:47:20
Update on 2025-02-20 11:54:32
