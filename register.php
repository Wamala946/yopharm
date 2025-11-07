<?php
session_start();
require_once 'config.php';

// Custom password hashing function for older PHP versions


// Custom password verify function

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);
    $confirm_password = $_POST['confirm_password'];
    
    // Validate input
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Use our custom hashing function
        $hashed_password = md5($password);

        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
            $stmt->execute([$email, $username]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'Email or username already exists';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())");
                
                if ($stmt->execute([$username, $email, $hashed_password])) {
                    $success = 'Registration successful! You can now log in.';
                    header("Location: login.php");
                    exit();
                } else {
                    $error = 'Registration failed';
                }
            }
        } catch (Exception $e) {
            $error = 'Registration error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - YoPHAM</title>
    <link rel="stylesheet" href="auth.css">
    <style>
        .strength-meter {
            height: 4px;
            background: #eee;
            margin: 8px 0;
            border-radius: 2px;
        }

        .strength-meter div {
            height: 100%;
            width: 0;
            transition: width 0.3s;
            border-radius: 2px;
        }

        .weak { background: #ff4444; width: 33.33%; }
        .medium { background: #ffbb33; width: 66.66%; }
        .strong { background: #00C851; width: 100%; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h2>Join YoPHAM</h2>
            <p>Create your account for better healthcare management</p>
        </div>

        <?php if($error): ?>
            <div class="error-message">
                <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12" y2="16"></line>
                </svg>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success-message">
                <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" fill="none">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="9 12 11 14 15 10" />
                </svg>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
                <div class="strength-meter"><div></div></div>
                <small>Must be at least 6 characters long</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="auth-btn">Create Account</button>
        </form>

        <div class="auth-links">
            <p>Already have an account? <a href="login.php">Sign in</a></p>
        </div>
    </div>

    <script>
        // Password strength checker
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const meter = document.querySelector('.strength-meter div');
            
            if (password.length === 0) {
                meter.className = '';
                meter.style.width = '0';
            } else if (password.length < 6) {
                meter.className = 'weak';
            } else if (password.length < 10) {
                meter.className = 'medium';
            } else {
                meter.className = 'strong';
            }
        });

        // Password match validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (password !== confirm) {
                e.preventDefault();
                document.querySelector('.error-message').innerHTML = 'Passwords do not match!';
            }
        });
    </script>
</body>
</html>