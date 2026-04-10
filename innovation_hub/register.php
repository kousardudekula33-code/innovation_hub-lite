<?php
// ============================================
// REGISTRATION PAGE - Innovation Hub Lite
// User account creation and validation
// ============================================

require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// If already logged in, redirect to dashboard
if (Session::isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$db = Database::getInstance()->getConnection();
$error = '';
$success = '';
$form_data = [];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $agree_terms = isset($_POST['agree_terms']);
    
    // Store form data for repopulation
    $form_data = [
        'username' => $username,
        'email' => $email,
        'full_name' => $full_name
    ];
    
    // Validation
    if (empty($username)) {
        $error = "Username is required.";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($username) > 50) {
        $error = "Username must be less than 50 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = "Username can only contain letters, numbers, and underscores.";
    } elseif (empty($email)) {
        $error = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (empty($password)) {
        $error = "Password is required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!$agree_terms) {
        $error = "You must agree to the Terms of Service and Privacy Policy.";
    } else {
        // Check if username already exists
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already taken. Please choose another.";
        } else {
            // Check if email already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already registered. Please login or use another email.";
            } else {
                // Create new user
                $auth = new Auth();
                $result = $auth->register($username, $email, $password, $full_name);
                
                if ($result['success']) {
                    // Auto-login after registration
                    $login_result = $auth->login($email, $password);
                    if ($login_result['success']) {
                        // Redirect to welcome page or dashboard
                        header('Location: dashboard.php');
                        exit();
                    } else {
                        // Registration successful but auto-login failed
                        $success = "Registration successful! Please login with your credentials.";
                        header('refresh:2;url=login.php');
                    }
                } else {
                    $error = $result['message'] ?? "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Register - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .register-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .register-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .register-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .form-group label i {
            margin-right: 8px;
            color: #3498db;
            width: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-group input.error {
            border-color: #e74c3c;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
        }

        .strength-text {
            margin-top: 5px;
            font-size: 11px;
            color: #718096;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-weight: normal;
            font-size: 0.85rem;
            color: #4a5568;
            cursor: pointer;
        }

        .checkbox-group a {
            color: #3498db;
            text-decoration: none;
        }

        .checkbox-group a:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .login-link p {
            color: #718096;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #e74c3c;
        }

        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #2ecc71;
        }

        .input-hint {
            font-size: 11px;
            color: #718096;
            margin-top: 5px;
        }

        @media (max-width: 480px) {
            .register-container {
                margin: 10px;
            }
            
            .register-header {
                padding: 20px;
            }
            
            .register-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1><i class="fas fa-user-plus"></i> Create Account</h1>
            <p>Join the Innovation Hub Lite community</p>
        </div>
        
        <div class="register-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" id="username" 
                           value="<?php echo escape($form_data['username'] ?? ''); ?>" 
                           placeholder="Choose a username" required>
                    <div class="input-hint">Only letters, numbers, and underscores (3-50 characters)</div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" id="email" 
                           value="<?php echo escape($form_data['email'] ?? ''); ?>" 
                           placeholder="Enter your email" required>
                    <div class="input-hint">We'll never share your email with anyone else</div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-user-tag"></i> Full Name (Optional)</label>
                    <input type="text" name="full_name" id="full_name" 
                           value="<?php echo escape($form_data['full_name'] ?? ''); ?>" 
                           placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="password" 
                           placeholder="Create a password (min 6 characters)" required>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-bar-fill" id="strengthBar"></div>
                        </div>
                        <div class="strength-text" id="strengthText"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" 
                           placeholder="Confirm your password" required>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="agree_terms" id="agree_terms" required>
                    <label for="agree_terms">
                        I agree to the <a href="terms.php">Terms of Service</a> and 
                        <a href="privacy.php">Privacy Policy</a>
                    </label>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            
            <div class="login-link">
                <p>Already have an account? <a href="login.php">Sign In</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Password strength meter
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const confirmInput = document.getElementById('confirm_password');
        
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            return strength;
        }
        
        function getStrengthColor(strength) {
            const colors = ['#e74c3c', '#e67e22', '#f39c12', '#2ecc71', '#27ae60'];
            return colors[strength - 1] || '#e2e8f0';
        }
        
        function getStrengthText(strength) {
            const texts = ['Very Weak', 'Weak', 'Medium', 'Strong', 'Very Strong'];
            return texts[strength - 1] || '';
        }
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                const width = (strength / 5) * 100;
                
                strengthBar.style.width = width + '%';
                strengthBar.style.backgroundColor = getStrengthColor(strength);
                strengthText.textContent = getStrengthText(strength);
                strengthText.style.color = getStrengthColor(strength);
            });
        }
        
        // Real-time password confirmation validation
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                const password = passwordInput.value;
                const confirm = this.value;
                
                if (confirm.length > 0) {
                    if (password === confirm) {
                        this.style.borderColor = '#2ecc71';
                    } else {
                        this.style.borderColor = '#e74c3c';
                    }
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        }
        
        // Username validation (real-time)
        const usernameInput = document.getElementById('username');
        if (usernameInput) {
            usernameInput.addEventListener('input', function() {
                const value = this.value;
                const regex = /^[a-zA-Z0-9_]*$/;
                
                if (value && !regex.test(value)) {
                    this.style.borderColor = '#e74c3c';
                } else if (value.length < 3 && value.length > 0) {
                    this.style.borderColor = '#e67e22';
                } else if (value.length >= 3) {
                    this.style.borderColor = '#2ecc71';
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        }
        
        // Email validation (real-time)
        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                const value = this.value;
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (value && regex.test(value)) {
                    this.style.borderColor = '#2ecc71';
                } else if (value && !regex.test(value)) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#e2e8f0';
                }
            });
        }
        
        // Form validation before submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            const username = usernameInput.value;
            const email = emailInput.value;
            const agreeTerms = document.getElementById('agree_terms').checked;
            
            let isValid = true;
            let errorMessage = '';
            
            if (username.length < 3) {
                errorMessage = 'Username must be at least 3 characters.';
                isValid = false;
            } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                errorMessage = 'Username can only contain letters, numbers, and underscores.';
                isValid = false;
            } else if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                errorMessage = 'Please enter a valid email address.';
                isValid = false;
            } else if (password.length < 6) {
                errorMessage = 'Password must be at least 6 characters.';
                isValid = false;
            } else if (password !== confirm) {
                errorMessage = 'Passwords do not match.';
                isValid = false;
            } else if (!agreeTerms) {
                errorMessage = 'You must agree to the Terms of Service and Privacy Policy.';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
            }
        });
        
        // Social login placeholders (optional)
        function socialLogin(provider) {
            alert(provider + ' login coming soon!');
        }
    </script>
</body>
</html>