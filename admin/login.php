<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

require_once '../config/database.php';
require_once '../classes/Database.php';

$error = '';
$success = '';

// Handle login attempt
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Rate limiting check
    $login_attempts = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] : 0;
    $last_attempt = isset($_SESSION['last_attempt']) ? $_SESSION['last_attempt'] : 0;
    
    if ($login_attempts >= 5 && (time() - $last_attempt) < 300) { // 5 attempts in 5 minutes
        $remaining_time = 300 - (time() - $last_attempt);
        $error = "Too many login attempts. Please try again in " . ceil($remaining_time / 60) . " minutes.";
    } else {
        // Check admin credentials
        $database->query("SELECT * FROM admins WHERE username = :username AND is_active = 1");
        $database->bind(':username', $username);
        $admin = $database->single();
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Successful login
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['camp_id'] = $admin['camp_id'];
            $_SESSION['login_time'] = time();
            
            // Reset login attempts
            $_SESSION['login_attempts'] = 0;
            
            // Update last login
            $database->query("UPDATE admins SET last_login = NOW() WHERE id = :id");
            $database->bind(':id', $admin['id']);
            $database->execute();
            
            try {
                // Log login activity
                $database->query("
                    INSERT INTO admin_logs (admin_id, action, details, ip_address, user_agent)
                    VALUES (:admin_id, 'login', 'Successful login', :ip_address, :user_agent)
                ");
                $database->bind(':admin_id', $admin['id']);
                $database->bind(':ip_address', $_SERVER['REMOTE_ADDR']);
                $database->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
                $database->execute();
            } catch (Exception $e) {
                // Silently fail logging but continue with login
                error_log("Failed to log login: " . $e->getMessage());
            }
            
            // Redirect with success message
            $_SESSION['login_success'] = true;
            header('Location: dashboard.php');
            exit();
        } else {
            // Failed login
            $_SESSION['login_attempts'] = $login_attempts + 1;
            $_SESSION['last_attempt'] = time();
            
            try {
                // Log failed attempt
                $database->query("
                    INSERT INTO admin_logs (admin_id, action, details, ip_address, user_agent)
                    VALUES (NULL, 'failed_login', :details, :ip_address, :user_agent)
                ");
                $details = 'Failed login attempt for username: ' . $username;
                $database->bind(':details', $details);
                $database->bind(':ip_address', $_SERVER['REMOTE_ADDR']);
                $database->bind(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
                $database->execute();
            } catch (Exception $e) {
                // Silently fail logging but continue
                error_log("Failed to log failed login: " . $e->getMessage());
            }
            
            $error = "Invalid username or password";
        }
    }
}

// Check for session timeout
if (isset($_GET['timeout'])) {
    $error = "Your session has expired. Please login again.";
}

// Check for logout success
if (isset($_GET['logout'])) {
    $success = "You have been successfully logged out.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bound Admin - Login</title>
    <link rel="stylesheet" href="../assets/css/admin-styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/login-styles.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <i class="fas fa-plane"></i>
                </div>
                <h1 class="login-title">Sky Bound Admin</h1>
                <p class="login-subtitle">Sri Lanka Air Force Management System</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div><?php echo htmlspecialchars($success); ?></div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <div class="input-group">
                        <i class="fas fa-user-circle input-icon"></i>
                        <input type="text" id="username" name="username" class="form-control" 
                               placeholder="Enter your username" required
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                               autocomplete="username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-group">
                        <i class="fas fa-key input-icon"></i>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Enter your password" required
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="login-btn" id="loginButton">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
                
                <div class="login-footer">
                    <a href="#" class="forgot-link" id="forgotPassword">
                        <i class="fas fa-question-circle"></i> Forgot Password?
                    </a>
                    
                    <div class="back-to-site">
                        <a href="../public/index.php" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Main Site
                        </a>
                    </div>
                </div>
                
                <div class="session-info">
                    <i class="fas fa-info-circle"></i> Session will expire after 30 minutes of inactivity
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const loginButton = document.getElementById('loginButton');
        const forgotPassword = document.getElementById('forgotPassword');
        
        // Password visibility toggle
        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            const eyeIcon = this.querySelector('i');
            if (type === 'password') {
                eyeIcon.className = 'fas fa-eye';
            } else {
                eyeIcon.className = 'fas fa-eye-slash';
            }
        });
        
        // Form submission
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = passwordInput.value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                showError('Please fill in all fields');
                return;
            }
            
            // Show loading state
            loginButton.classList.add('loading');
            loginButton.disabled = true;
            loginButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            
            // Form will submit normally
        });
        
        // Forgot password functionality
        forgotPassword.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Please contact your system administrator to reset your password.\n\nEmail: admin@skybound.lk\nPhone: 011-123-4567');
        });
        
        // Auto-focus username field
        document.getElementById('username').focus();
        
        // Add shake animation on error
        function showError(message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-error';
            errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i><div>${message}</div>`;
            
            // Remove any existing error
            const existingError = document.querySelector('.alert-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Insert after login header
            const loginHeader = document.querySelector('.login-header');
            loginHeader.parentNode.insertBefore(errorDiv, loginHeader.nextSibling);
            
            // Add shake animation to form
            loginForm.classList.add('shake');
            setTimeout(() => loginForm.classList.remove('shake'), 500);
        }
        
        // Clear error when user starts typing
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                const errorDiv = document.querySelector('.alert-error');
                if (errorDiv) {
                    errorDiv.remove();
                }
            });
        });
        
        // Prevent multiple submissions
        let isSubmitting = false;
        loginForm.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
            return true;
        });
        
        // Remove loading state if page is restored from cache
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                loginButton.classList.remove('loading');
                loginButton.disabled = false;
                loginButton.innerHTML = '<i class="fas fa-sign-in-alt"></i> Login';
                isSubmitting = false;
            }
        });
    });
    
    // Clear session timeout parameter from URL
    if (window.location.search.includes('timeout')) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    </script>
</body>
</html>