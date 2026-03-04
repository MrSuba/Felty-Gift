<?php
session_start();
require_once 'db.php';

// Check if user is already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_full_name'] = $admin['full_name'];
            
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid username/email or password!';
        }
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required!';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long!';
    } else {
        try {
            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetch()) {
                $error = 'Username or email already exists!';
            } else {
                // Create new admin user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admin_users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $email, $hashed_password, $full_name]);
                
                $success = 'Account created successfully! You can now login.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeltyGift - Staff Sign In</title>
    <link rel="icon" href="logo.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Quicksand:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { 
            --rose-pink: #ff99bb; 
            --light-rose: #ffc9e0; 
            --pale-pink: #fff0f7; 
            --white: #ffffff; 
            --text-dark: #1A2A4F; 
        }
        body { 
            font-family: 'Quicksand', sans-serif; 
            color: var(--text-dark); 
            background: linear-gradient(135deg, #ffd6e8 0%, #ffc1dc 30%, #f8a1c4 60%, #fff0f5 80%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(255, 107, 157, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            min-height: 600px;
        }
        .auth-header {
            background: linear-gradient(135deg, var(--rose-pink), var(--light-rose));
            padding: 2rem;
            text-align: center;
        }
        .logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: var(--white);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .auth-subtitle {
            color: var(--white);
            opacity: 0.9;
            font-size: 1.1rem;
        }
        .auth-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 400px;
        }
        .form-section {
            padding: 2.5rem;
        }
        .welcome-section {
            background: var(--pale-pink);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .welcome-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .welcome-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: var(--rose-pink);
            margin-bottom: 1rem;
        }
        .welcome-text {
            line-height: 1.6;
            color: var(--text-dark);
        }
        .form-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: var(--rose-pink);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--light-rose);
            border-radius: 10px;
            font-family: 'Quicksand', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        input:focus {
            outline: none;
            border-color: var(--rose-pink);
            box-shadow: 0 0 10px rgba(255, 107, 157, 0.2);
        }
        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-family: 'Quicksand', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }
        .btn-primary {
            background: var(--rose-pink);
            color: var(--white);
        }
        .btn-primary:hover {
            background: var(--light-rose);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }
        .btn-secondary {
            background: transparent;
            color: var(--rose-pink);
            border: 2px solid var(--rose-pink);
        }
        .btn-secondary:hover {
            background: var(--pale-pink);
            transform: translateY(-2px);
        }
        .form-toggle {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--light-rose);
        }
        .form-toggle a {
            color: var(--rose-pink);
            text-decoration: none;
            font-weight: 600;
        }
        .form-toggle a:hover {
            text-decoration: underline;
        }
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .alert-error {
            background: #ffe6e6;
            color: #d63031;
            border: 1px solid #ff7675;
        }
        .alert-success {
            background: #e6f7e6;
            color: #27ae60;
            border: 1px solid #6abf69;
        }
        .back-home {
            text-align: center;
            margin-top: 1rem;
        }
        .back-home a {
            color: var(--rose-pink);
            text-decoration: none;
            font-weight: 600;
        }
        .back-home a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .auth-content {
                grid-template-columns: 1fr;
            }
            .welcome-section {
                display: none;
            }
            body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="logo">FeltyGift</div>
            <div class="auth-subtitle">Staff Administration Portal</div>
        </div>
        
        <div class="auth-content">
            <!-- Login Form -->
            <div class="form-section" id="loginSection">
                <h2 class="form-title">Staff Sign In</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username or Email</label>
                        <input type="text" id="username" name="username" required placeholder="Enter your username or email">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary">Sign In</button>
                </form>
                
                <div class="form-toggle">
                    <p>Don't have an account? <a href="#" onclick="showSignup()">Create one here</a></p>
                </div>
                
                <div class="back-home">
                    <a href="index1.php">← Back to Homepage</a>
                </div>
            </div>

            <!-- Signup Form -->
            <div class="form-section" id="signupSection" style="display: none;">
                <h2 class="form-title">Create Staff Account</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="signup_username">Username</label>
                        <input type="text" id="signup_username" name="username" required placeholder="Choose a username">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email">
                    </div>
                    
                    <div class="form-group">
                        <label for="signup_password">Password</label>
                        <input type="password" id="signup_password" name="password" required placeholder="Choose a password (min. 6 characters)">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password">
                    </div>
                    
                    <button type="submit" name="signup" class="btn btn-primary">Create Account</button>
                </form>
                
                <div class="form-toggle">
                    <p>Already have an account? <a href="#" onclick="showLogin()">Sign in here</a></p>
                </div>
                
                <div class="back-home">
                    <a href="index1.php">← Back to Homepage</a>
                </div>
            </div>

            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-icon">🔐</div>
                <h3 class="welcome-title">Welcome Back!</h3>
                <p class="welcome-text">Access the staff administration panel to manage products, view orders, and update your FeltyGift store content.</p>
            </div>
        </div>
    </div>

    <script>
        function showSignup() {
            document.getElementById('loginSection').style.display = 'none';
            document.getElementById('signupSection').style.display = 'block';
        }

        function showLogin() {
            document.getElementById('signupSection').style.display = 'none';
            document.getElementById('loginSection').style.display = 'block';
        }

        // Show signup form if there was an error during signup
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])): ?>
            showSignup();
        <?php endif; ?>
    </script>
</body>
</html>