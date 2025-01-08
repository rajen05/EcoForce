<?php

require_once 'session_manager.php';
include('connection.php');

// Function to check if a string looks like a hashed password
function isHashedPassword($password) {
    // Check if the string starts with $2y$ (bcrypt hash)
    return (strpos($password, '$2y$') === 0);
}

// Debug function to help with login issues - will be removed after debugging
function debugPasswordVerification($entered_password, $stored_password) {
    error_log("Debug - Entered password: " . $entered_password);
    error_log("Debug - Stored password: " . $stored_password);
    error_log("Debug - Direct comparison: " . ($entered_password === $stored_password ? 'Match' : 'No Match'));
    
    if (isHashedPassword($stored_password)) {
        error_log("Debug - Password verify result: " . (password_verify($entered_password, $stored_password) ? 'Verified' : 'Failed'));
    }
}

// If user is already logged in, redirect to dashboard
if (isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Sign-Up Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Store raw password
    
    // Validate password strength
    $password_errors = validatePassword($password);
    if (!empty($password_errors)) {
        $error_message = implode(". ", $password_errors);
    } else {
        // Check if the username or email already exists
        $check_query = "SELECT * FROM user_profile WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // User exists
            $error_message = "Username or email already exists.";
        } else {
            // Insert new user with default eco_xp value of 0
            $insert_query = "INSERT INTO user_profile (username, email, password, eco_xp, role, account_status) VALUES (?, ?, ?, 0, 'user', 'active')";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("sss", $username, $email, $password);

            if ($stmt->execute()) {
                // Get the new user's ID
                $new_user_id = $conn->insert_id;
                
                // Registration successful, automatically log in the user
                session_regenerate_id(true); // Regenerate session ID for security
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                $_SESSION['eco_xp'] = 0; // Default eco_xp for new users
                $_SESSION['logged_in'] = true;
                
                // Log successful registration and login
                error_log("User registered and logged in: $username (ID: $new_user_id)");
                
                // Redirect to index page
                header("Location: ../index.php");
                exit();
            } else {
                // Error during registration
                $error_message = "Error: " . $stmt->error;
            }
        }

        $stmt->close();
    }
}

// Sign-In Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username_email = trim($_POST['username_email']); // Trim whitespace
    $password = $_POST['password'];
    
    // Validate inputs
    if (empty($username_email) || empty($password)) {
        $error_message = "Username/email and password are required.";
    } else {
        // Check database connection
        if ($conn->connect_error) {
            $error_message = "Database connection failed: " . $conn->connect_error;
        } else {
            try {
                // Check if username/email exists
                $check_query = "SELECT * FROM user_profile WHERE username = ? OR email = ?";
                $stmt = $conn->prepare($check_query);
                
                if (!$stmt) {
                    throw new Exception("Database query preparation failed: " . $conn->error);
                }
                
                $stmt->bind_param("ss", $username_email, $username_email);
                
                if (!$stmt->execute()) {
                    throw new Exception("Database query execution failed: " . $stmt->error);
                }
                
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    // User exists, now verify password
                    $user = $result->fetch_assoc();
                    
                    // Debug the password verification
                    error_log("Attempting to verify password for user: " . $user['username']);
                    
                    // Simple direct password comparison
                    if ($password === $user['password']) {
                        // Check if account is banned
                        if (isset($user['account_status']) && $user['account_status'] === 'banned') {
                            $error_message = "Your account has been banned. Please contact the administrator.";
                            error_log("Login attempt from banned account: " . $user['username']);
                        } else {
                            // Successful login
                            session_regenerate_id(true);
                            $_SESSION['user_id'] = $user['user_id'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['email'] = $user['email'];
                            $_SESSION['eco_xp'] = $user['eco_xp'];
                            $_SESSION['logged_in'] = true;
                            
                            // Store user role in session if available
                            if (isset($user['role'])) {
                                $_SESSION['role'] = $user['role'];
                            }
                            
                            error_log("User login successful: " . $user['username']);
                            
                            // Redirect based on role
                            if (isset($user['role']) && $user['role'] === 'admin') {
                                header("Location: admin.php");
                            } else {
                                header("Location: ../index.php");
                            }
                            exit();
                        }
                    } else {
                        // Invalid password
                        $error_message = "Invalid password. Please try again.";
                        error_log("Failed login attempt (invalid password) for user: " . $user['username']);
                        error_log("Stored password: " . $user['password']);
                        error_log("Attempted password: " . $password);
                    }
                } else {
                    // User not found
                    $error_message = "User not found. Please check your username/email or register.";
                    error_log("Failed login attempt (user not found): " . $username_email);
                }
                
                $stmt->close();
            } catch (Exception $e) {
                $error_message = "Login error: " . $e->getMessage();
                error_log("Login system error: " . $e->getMessage());
            }
            
            $conn->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Forces | Login</title>
    <link rel="stylesheet" href="../csstyle/login.css">
    <link rel="stylesheet" href="../csstyle/navigationbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url("../medias/loginbackground.png");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            overflow: hidden;
        }

        .wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: rgba(39, 39, 39, 0.4);
        }

        .form-box {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 512px;
            height: 520px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(63, 17, 17, 0.1);
            overflow: hidden;
            z-index: 2;
        }

        .login-container, .register-container {
            position: absolute;
            width: 500px;
            display: flex;
            flex-direction: column;
            transition: .5s ease-in-out;
            padding: 20px 40px;
        }

        .login-container {
            left: 4px;
        }

        .register-container {
            left: 520px;
            opacity: 0;
        }

        .top {
            text-align: center;
            margin-bottom: 20px;
        }

        .top header, .top span {
            margin-bottom: 10px;
        }

        .top span {
            color: #fff;
            font-size: 14px;
            padding: 10px 0;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .top span a {
            font-weight: 500;
            color: #14ff72cb;
            text-decoration: none;
        }

        .top span a:hover {
            text-decoration: underline;
        }

        header {
            color: #fff;
            font-size: 30px;
            text-align: center;
            padding: 10px 0;
            margin-bottom: 10px;
        }

        .input-box {
            position: relative;
            margin-bottom: 15px;
        }

        .input-field {
            font-size: 15px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            height: 50px;
            width: 100%;
            padding: 0 45px 0 15px;
            border: none;
            border-radius: 30px;
            outline: none;
            transition: .2s ease;
        }

        .input-field:hover, .input-field:focus {
            background: rgba(255, 255, 255, 0.25);
        }

        .input-box .icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #fff;
            font-size: 20px;
        }

        ::-webkit-input-placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        .submit {
            font-size: 15px;
            font-weight: 500;
            color: #000;
            height: 45px;
            width: 100%;
            border: none;
            border-radius: 30px;
            outline: none;
            background: #14ff72cb;
            cursor: pointer;
            transition: .3s ease-in-out;
        }

        .submit:hover {
            background: rgba(20, 255, 114, 0.9);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .two-col {
            display: flex;
            justify-content: space-between;
            color: #fff;
            font-size: 14px;
            margin-top: 10px;
        }

        .two-col .one {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .two-col .two a {
            text-decoration: none;
            color: #14ff72cb;
        }

        .two-col .two a:hover {
            text-decoration: underline;
        }

        .two-forms {
            display: flex;
            gap: 10px;
            margin-bottom: 5px;
        }

        .two-forms .input-box {
            flex: 1;
        }

        .password-requirements {
            margin-bottom: 15px;
            color: #14ff72;
            font-size: 12px;
        }

        .forgot-password {
            margin-top: 10px;
            color: #fff;
            font-size: 14px;
        }

        .forgot-password a {
            text-decoration: none;
            color: #14ff72cb;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        /* Custom popup styles */
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background-color: #1a1a1a;
            color: #fff;
            padding: 25px;
            border-radius: 10px;
            max-width: 400px;
            text-align: center;
            position: relative;
            border: 1px solid #14ff72;
            box-shadow: 0 0 20px rgba(20, 255, 114, 0.3);
        }

        .popup-title {
            color: #14ff72;
            font-size: 20px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .popup-message {
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .popup-email {
            color: #14ff72;
            font-weight: 600;
            margin-bottom: 20px;
            display: block;
        }

        .popup-close {
            background-color: #14ff72;
            color: #000;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .popup-close:hover {
            background-color: transparent;
            color: #14ff72;
            border: 1px solid #14ff72;
        }

        @media only screen and (max-width: 540px) {
            .wrapper {
                min-height: 100vh;
                padding: 20px;
            }

            .form-box {
                width: 100%;
                height: auto;
                min-height: 500px;
            }

            .login-container, .register-container {
                width: 100%;
                padding: 0 20px;
            }

            .two-forms {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper" style="margin-top: 0px;">
        <div class="form-box">
            <!-- Login Form -->
            <div class="login-container" id="login">
                <div class="top">
                    <header>Login</header>
                    <span>Don't have an account? <a href="#" onclick="register()">Register</a></span>
                </div>
                
                <!-- Display error message if any -->
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger mb-3" id="login-alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="login.php">
                    <div class="input-box">
                        <input type="text" class="input-field" name="username_email" placeholder="Username or Email" required>
                        <i class="fas fa-user icon"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" class="input-field" name="password" placeholder="Password" required>
                        <i class="fas fa-lock icon"></i>
                    </div>
                    <div class="input-box">
                        <input type="submit" class="submit" name="login" value="Sign In">
                    </div>
                    <div class="forgot-password">
                        <a href="#" onclick="showForgotPopup()">Forgot Password?</a>
                    </div>
                </form>
            </div>
            
            <!-- Registration Form -->
            <div class="register-container" id="register">
                <div class="top">
                    <header>Sign Up</header>
                    <span>Already have an account? <a href="#" onclick="login()">Login</a></span>
                </div>
                
                <!-- Display error message if any -->
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger mb-3" id="register-alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="login.php">
                    <div class="input-box">
                        <input type="text" class="input-field" name="username" placeholder="Username" required>
                        <i class="fas fa-user icon"></i>
                    </div>
                    <div class="input-box">
                        <input type="email" class="input-field" name="email" placeholder="Email" required>
                        <i class="fas fa-envelope icon"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" class="input-field" name="password" id="password" placeholder="Password" required>
                        <i class="fas fa-lock icon"></i>
                    </div>
                    <div class="password-requirements">
                        <small id="length-check">✖ Password must be at least 8 characters long</small><br>
                        <small id="special-check">✖ Password must contain at least one special character</small>
                    </div>
                    <div class="input-box">
                        <input type="submit" class="submit" name="register" value="Register" id="register-btn" disabled>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Forgot Password Popup -->
        <div class="popup-overlay" id="forgotPopup">
            <div class="popup-content">
                <div class="popup-title">Forgot Password?</div>
                <div class="popup-message">Please contact the administrator for password reset assistance.</div>
                <span class="popup-email">ecoforce0001@gmail.com</span>
                <button class="popup-close" onclick="closeForgotPopup()">Close</button>
            </div>
        </div>
    </div>

    <script src="../javascripts/navigationbar.js"></script>
    <script>
        var loginForm = document.getElementById("login");
        var registerForm = document.getElementById("register");
        var forgotPopup = document.getElementById("forgotPopup");
        
        function register() {
            loginForm.style.left = "-520px";
            registerForm.style.left = "4px";
            loginForm.style.opacity = "0";
            registerForm.style.opacity = "1";
        }
        
        function login() {
            loginForm.style.left = "4px";
            registerForm.style.left = "520px";
            loginForm.style.opacity = "1";
            registerForm.style.opacity = "0";
        }
        
        function showForgotPopup() {
            forgotPopup.style.display = "flex";
        }
        
        function closeForgotPopup() {
            forgotPopup.style.display = "none";
        }
        
        window.onclick = function(event) {
            if (event.target == forgotPopup) {
                forgotPopup.style.display = "none";
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const lengthCheck = document.getElementById('length-check');
            const specialCheck = document.getElementById('special-check');
            const registerBtn = document.getElementById('register-btn');
            
            document.head.insertAdjacentHTML('beforeend', `
                <style>
                    .password-requirements small.valid {
                        color: #14ff72;
                    }
                    .password-requirements small.invalid {
                        color: #ff3333;
                    }
                    .password-requirements {
                        margin-bottom: 15px;
                    }
                </style>
            `);
            
            lengthCheck.classList.add('invalid');
            specialCheck.classList.add('invalid');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let isValid = true;
                
                if (password.length >= 8) {
                    lengthCheck.innerHTML = '✓ Password must be at least 8 characters long';
                    lengthCheck.classList.remove('invalid');
                    lengthCheck.classList.add('valid');
                } else {
                    lengthCheck.innerHTML = '✖ Password must be at least 8 characters long';
                    lengthCheck.classList.remove('valid');
                    lengthCheck.classList.add('invalid');
                    isValid = false;
                }
                
                if (/[^a-zA-Z0-9]/.test(password)) {
                    specialCheck.innerHTML = '✓ Password must contain at least one special character';
                    specialCheck.classList.remove('invalid');
                    specialCheck.classList.add('valid');
                } else {
                    specialCheck.innerHTML = '✖ Password must contain at least one special character';
                    specialCheck.classList.remove('valid');
                    specialCheck.classList.add('invalid');
                    isValid = false;
                }
                
                registerBtn.disabled = !isValid;
            });
        });
    </script>
</body>
</html>
Update on 2024-11-15 00:31:51
Update on 2024-12-24 11:23:10
Update on 2024-12-29 00:06:44
Update on 2025-01-08 22:57:07
