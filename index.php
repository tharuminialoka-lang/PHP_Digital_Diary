<?php
include 'config.php';

$register_success = false;
$login_success = false;
$error_message = '';

// Handle Register
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error_message = "All fields are required!";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } else {
        // Check if user already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error_message = "Username or email already exists!";
        } else {
            // Register user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $register_success = true;
                $error_message = "Registration successful! Please login.";
            } else {
                $error_message = "Error during registration: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

// Handle Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['login_username']);
    $password = $_POST['login_password'];
    
    if (empty($username) || empty($password)) {
        $error_message = "Username and password are required!";
    } else {
        $login_sql = "SELECT id, username, password FROM users WHERE username = ?";
        $stmt = $conn->prepare($login_sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $login_success = true;
                header("Location: home.php");
                exit;
            } else {
                $error_message = "Invalid password!";
            }
        } else {
            $error_message = "Username not found!";
        }
        $stmt->close();
    }
}

// If already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Diary - Login & Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <!-- Branding/Illustration Section - Left Side -->
        <div class="branding-section">
            <div class="illustration-placeholder">
                <div class="moon">🌙</div>
                <div class="stars">✨</div>
            </div>
            <h3 class="signup-text">Sign up for Free</h3>
            <p class="tip-text">Tip: Make sure Activate your account</p>
        </div>

        <!-- Form Card - Right Side -->
        <div class="form-card-wrapper">
            <!-- Login Form -->
            <div id="login-form" class="form-section active">
                <div class="form-greeting">
                    <span class="greeting-wave">👋</span>
                    <div>
                        <p class="greeting-hello">Hello!</p>
                        <p class="greeting-welcome">Welcome Back</p>
                    </div>
                </div>
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" id="login_username" name="login_username" placeholder="Username" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" id="login_password" name="login_password" placeholder="Password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </form>
                
                <p class="toggle-text">Don't have an account? 
                    <a href="#" onclick="toggleForms(); return false;">Sign up here</a>
                </p>
            </div>
            
            <!-- Register Form -->
            <div id="register-form" class="form-section">
                <div class="form-greeting">
                    <span class="greeting-wave">👋</span>
                    <div>
                        <p class="greeting-hello">Hello!</p>
                        <p class="greeting-welcome">Good Morning</p>
                    </div>
                </div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" id="username" name="username" placeholder="Full Name" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" id="reg_username" name="username" placeholder="Username" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Email" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" id="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-primary">Create</button>
                </form>
                
                <p class="toggle-text">Already have Account? 
                    <a href="#" onclick="toggleForms(); return false;">Login</a>
                </p>
            </div>
        </div>

    </div>
    
    <script>
    function toggleForms() {
        document.getElementById('login-form').classList.toggle('active');
        document.getElementById('register-form').classList.toggle('active');
    }
    </script>
</body>
</html>
