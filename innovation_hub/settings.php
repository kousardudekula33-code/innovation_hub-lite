<?php
// ============================================
// SETTINGS PAGE - Innovation Hub Lite
// User profile and application settings
// ============================================

require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Require user to be logged in
Auth::requireLogin();

$db = Database::getInstance()->getConnection();
$user_id = Session::getUserId();
$user = Session::getUser();

// Get current user data from database
$stmt = $db->prepare("
    SELECT u.*, us.* 
    FROM users u 
    LEFT JOIN user_settings us ON u.id = us.user_id 
    WHERE u.id = ?
");
$stmt->execute([$user_id]);
$userData = $stmt->fetch();

// Get user settings
$stmt = $db->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$user_id]);
$settings = $stmt->fetch();

if (!$settings) {
    // Create default settings if not exists
    $stmt = $db->prepare("
        INSERT INTO user_settings (user_id) VALUES (?)
    ");
    $stmt->execute([$user_id]);
    
    $stmt = $db->prepare("SELECT * FROM user_settings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $settings = $stmt->fetch();
}

// Handle form submissions
$message = '';
$error = '';

// Update Profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $full_name = trim($_POST['full_name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $website = trim($_POST['website'] ?? '');
        
        $stmt = $db->prepare("
            UPDATE users SET 
                full_name = ?, 
                bio = ?, 
                location = ?, 
                website = ? 
            WHERE id = ?
        ");
        
        if ($stmt->execute([$full_name, $bio, $location, $website, $user_id])) {
            // Update session data
            $user['full_name'] = $full_name;
            Session::set('user', $user);
            $message = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile.";
        }
    }
    
    // Update Password
    elseif ($_POST['action'] === 'update_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Verify current password
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_pass = $stmt->fetch();
        
        if (!password_verify($current_password, $user_pass['password'])) {
            $error = "Current password is incorrect.";
        } elseif (strlen($new_password) < 6) {
            $error = "New password must be at least 6 characters.";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_password, $user_id])) {
                $message = "Password updated successfully!";
            } else {
                $error = "Failed to update password.";
            }
        }
    }
    
    // Update Notification Settings
    elseif ($_POST['action'] === 'update_notifications') {
        $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
        $push_notifications = isset($_POST['push_notifications']) ? 1 : 0;
        $idea_notifications = isset($_POST['idea_notifications']) ? 1 : 0;
        $newsletter = isset($_POST['newsletter']) ? 1 : 0;
        
        $stmt = $db->prepare("
            UPDATE user_settings SET 
                email_notifications = ?,
                push_notifications = ?,
                idea_notifications = ?,
                newsletter = ?
            WHERE user_id = ?
        ");
        
        if ($stmt->execute([$email_notifications, $push_notifications, $idea_notifications, $newsletter, $user_id])) {
            $message = "Notification settings updated!";
        } else {
            $error = "Failed to update notification settings.";
        }
    }
    
    // Update Privacy Settings
    elseif ($_POST['action'] === 'update_privacy') {
        $public_profile = isset($_POST['public_profile']) ? 1 : 0;
        $show_email = isset($_POST['show_email']) ? 1 : 0;
        $activity_status = isset($_POST['activity_status']) ? 1 : 0;
        
        $stmt = $db->prepare("
            UPDATE user_settings SET 
                public_profile = ?,
                show_email = ?,
                activity_status = ?
            WHERE user_id = ?
        ");
        
        if ($stmt->execute([$public_profile, $show_email, $activity_status, $user_id])) {
            $message = "Privacy settings updated!";
        } else {
            $error = "Failed to update privacy settings.";
        }
    }
    
    // Update Appearance Settings
    elseif ($_POST['action'] === 'update_appearance') {
        $theme = $_POST['theme'] ?? 'light';
        $font_size = $_POST['font_size'] ?? 'medium';
        $language = $_POST['language'] ?? 'en';
        
        $stmt = $db->prepare("
            UPDATE user_settings SET 
                theme = ?,
                font_size = ?,
                language = ?
            WHERE user_id = ?
        ");
        
        if ($stmt->execute([$theme, $font_size, $language, $user_id])) {
            $message = "Appearance settings updated!";
        } else {
            $error = "Failed to update appearance settings.";
        }
    }
    
    // Delete Account
    elseif ($_POST['action'] === 'delete_account') {
        $confirm = $_POST['confirm_delete'] ?? '';
        if ($confirm === 'DELETE') {
            // Delete user (cascade will delete related data)
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$user_id])) {
                session_destroy();
                header('Location: index.php?deleted=1');
                exit();
            } else {
                $error = "Failed to delete account.";
            }
        } else {
            $error = "Please type 'DELETE' to confirm account deletion.";
        }
    }
    
    // Upload Avatar
    elseif ($_POST['action'] === 'upload_avatar' && isset($_FILES['avatar'])) {
        $file = $_FILES['avatar'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            if (!in_array($file['type'], $allowed_types)) {
                $error = "Only JPG, PNG, GIF, and WEBP images are allowed.";
            } elseif ($file['size'] > $max_size) {
                $error = "Image size must be less than 2MB.";
            } else {
                $upload_dir = 'assets/uploads/avatars/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'user_' . $user_id . '_' . time() . '.' . $extension;
                $filepath = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    // Delete old avatar if not default
                    $old_avatar = $userData['avatar'] ?? '';
                    if ($old_avatar && $old_avatar !== 'default-avatar.png' && file_exists($upload_dir . $old_avatar)) {
                        unlink($upload_dir . $old_avatar);
                    }
                    
                    $stmt = $db->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                    if ($stmt->execute([$filename, $user_id])) {
                        $user['avatar'] = $filename;
                        Session::set('user', $user);
                        $message = "Avatar updated successfully!";
                        // Refresh user data
                        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                        $stmt->execute([$user_id]);
                        $userData = $stmt->fetch();
                    } else {
                        $error = "Failed to update avatar in database.";
                    }
                } else {
                    $error = "Failed to upload image.";
                }
            }
        } else {
            $error = "Please select an image to upload.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Settings - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .settings-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .settings-header {
            margin-bottom: 30px;
        }

        .settings-header h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .settings-header p {
            color: #718096;
            font-size: 1rem;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        /* Sidebar Menu */
        .settings-sidebar {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .settings-sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            color: #4a5568;
        }

        .settings-sidebar-item i {
            width: 22px;
            font-size: 1.1rem;
            color: #3498db;
        }

        .settings-sidebar-item:hover {
            background: #f7f9fc;
        }

        .settings-sidebar-item.active {
            background: #e8f4fd;
            border-left-color: #3498db;
            color: #3498db;
        }

        .settings-sidebar-item.active i {
            color: #3498db;
        }

        /* Main Content Area */
        .settings-content {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }

        .settings-section {
            display: none;
        }

        .settings-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .settings-section h2 {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Avatar Upload */
        .avatar-upload {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 25px;
        }

        .current-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
        }

        .avatar-upload-info {
            flex: 1;
        }

        .avatar-upload-info p {
            color: #718096;
            font-size: 14px;
            margin-top: 5px;
        }

        .btn-upload {
            padding: 10px 20px;
            background: #e2e8f0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-upload:hover {
            background: #cbd5e0;
        }

        /* Toggle Switch */
        .toggle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .toggle-item:last-child {
            border-bottom: none;
        }

        .toggle-info h4 {
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .toggle-info p {
            color: #718096;
            font-size: 13px;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e0;
            transition: 0.3s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: #3498db;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Danger Zone */
        .danger-zone {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
        }

        .danger-zone h3 {
            color: #e53e3e;
            margin-bottom: 15px;
        }

        .danger-zone p {
            color: #718096;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn-danger {
            background: #e53e3e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-danger:hover {
            background: #c53030;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .btn-primary {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        /* Alert Messages */
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
        }

        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .avatar-upload {
                flex-direction: column;
                text-align: center;
            }
            
            .settings-content {
                padding: 20px;
            }
        }

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 40px;
            margin-top: 60px;
        }

        .footer i {
            color: #e74c3c;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <div class="settings-container">
        <div class="settings-header">
            <h1>Settings</h1>
            <p>Manage your account preferences and application settings</p>
        </div>

        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="settings-grid">
            <!-- Sidebar -->
            <div class="settings-sidebar">
                <div class="settings-sidebar-item active" data-section="profile">
                    <i class="fas fa-user"></i>
                    <span>Profile Information</span>
                </div>
                <div class="settings-sidebar-item" data-section="account">
                    <i class="fas fa-lock"></i>
                    <span>Account Security</span>
                </div>
                <div class="settings-sidebar-item" data-section="notifications">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                </div>
                <div class="settings-sidebar-item" data-section="privacy">
                    <i class="fas fa-shield-alt"></i>
                    <span>Privacy</span>
                </div>
                <div class="settings-sidebar-item" data-section="appearance">
                    <i class="fas fa-palette"></i>
                    <span>Appearance</span>
                </div>
                <div class="settings-sidebar-item" data-section="danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Danger Zone</span>
                </div>
            </div>

            <!-- Main Content -->
            <div class="settings-content">
                <!-- Profile Section -->
                <div id="profile-section" class="settings-section active">
                    <h2>Profile Information</h2>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_avatar">
                        <div class="avatar-upload">
                            <?php 
                            $avatarPath = 'assets/uploads/avatars/' . ($userData['avatar'] ?? 'default-avatar.png');
                            if (!file_exists($avatarPath) || empty($userData['avatar'])) {
                                $avatarPath = 'https://ui-avatars.com/api/?background=3498db&color=fff&name=' . urlencode($userData['full_name'] ?? $userData['username']);
                            }
                            ?>
                            <img src="<?php echo $avatarPath; ?>" alt="Avatar" class="current-avatar" id="avatarPreview">
                            <div class="avatar-upload-info">
                                <button type="button" class="btn-upload" id="uploadAvatarBtn">
                                    <i class="fas fa-camera"></i> Change Avatar
                                </button>
                                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;">
                                <p>Recommended: Square image, at least 200x200px (Max 2MB)</p>
                            </div>
                        </div>
                    </form>

                    <form method="POST">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" value="<?php echo escape($userData['full_name'] ?? ''); ?>" placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" value="<?php echo escape($userData['username']); ?>" disabled style="background: #f5f7fa;">
                            <small style="color: #718096;">Username cannot be changed</small>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" value="<?php echo escape($userData['email']); ?>" disabled style="background: #f5f7fa;">
                            <small style="color: #718096;">Email cannot be changed</small>
                        </div>

                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" rows="4" placeholder="Tell us about yourself..."><?php echo escape($userData['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" value="<?php echo escape($userData['location'] ?? ''); ?>" placeholder="Your location">
                            </div>
                            <div class="form-group">
                                <label>Website</label>
                                <input type="url" name="website" value="<?php echo escape($userData['website'] ?? ''); ?>" placeholder="Your website">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <!-- Account Security Section -->
                <div id="account-section" class="settings-section">
                    <h2>Account Security</h2>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_password">
                        
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" placeholder="Enter current password" required>
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" placeholder="Enter new password (min 6 characters)" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>

                <!-- Notifications Section -->
                <div id="notifications-section" class="settings-section">
                    <h2>Notification Preferences</h2>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_notifications">
                        
                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Email Notifications</h4>
                                <p>Receive email updates about your activity and recommendations</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="email_notifications" value="1" <?php echo ($settings['email_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Push Notifications</h4>
                                <p>Get real-time alerts on your browser</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="push_notifications" value="1" <?php echo ($settings['push_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Idea Updates</h4>
                                <p>Get notified when someone interacts with your ideas</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="idea_notifications" value="1" <?php echo ($settings['idea_notifications'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Newsletter</h4>
                                <p>Weekly newsletter with top ideas and projects</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="newsletter" value="1" <?php echo ($settings['newsletter'] ?? 0) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Save Preferences</button>
                        </div>
                    </form>
                </div>

                <!-- Privacy Section -->
                <div id="privacy-section" class="settings-section">
                    <h2>Privacy Settings</h2>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_privacy">
                        
                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Public Profile</h4>
                                <p>Allow others to see your profile and activity</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="public_profile" value="1" <?php echo ($settings['public_profile'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Show Email</h4>
                                <p>Display your email address on your public profile</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_email" value="1" <?php echo ($settings['show_email'] ?? 0) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-item">
                            <div class="toggle-info">
                                <h4>Activity Status</h4>
                                <p>Show when you're active on the platform</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="activity_status" value="1" <?php echo ($settings['activity_status'] ?? 1) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Save Privacy Settings</button>
                        </div>
                    </form>
                </div>

                <!-- Appearance Section -->
                <div id="appearance-section" class="settings-section">
                    <h2>Appearance</h2>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="update_appearance">
                        
                        <div class="form-group">
                            <label>Theme</label>
                            <select name="theme">
                                <option value="light" <?php echo ($settings['theme'] ?? 'light') === 'light' ? 'selected' : ''; ?>>Light Mode</option>
                                <option value="dark" <?php echo ($settings['theme'] ?? 'light') === 'dark' ? 'selected' : ''; ?>>Dark Mode</option>
                                <option value="system" <?php echo ($settings['theme'] ?? 'light') === 'system' ? 'selected' : ''; ?>>System Default</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Font Size</label>
                            <select name="font_size">
                                <option value="small" <?php echo ($settings['font_size'] ?? 'medium') === 'small' ? 'selected' : ''; ?>>Small</option>
                                <option value="medium" <?php echo ($settings['font_size'] ?? 'medium') === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="large" <?php echo ($settings['font_size'] ?? 'medium') === 'large' ? 'selected' : ''; ?>>Large</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Language</label>
                            <select name="language">
                                <option value="en" <?php echo ($settings['language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                                <option value="es" <?php echo ($settings['language'] ?? 'en') === 'es' ? 'selected' : ''; ?>>Español</option>
                                <option value="fr" <?php echo ($settings['language'] ?? 'en') === 'fr' ? 'selected' : ''; ?>>Français</option>
                                <option value="de" <?php echo ($settings['language'] ?? 'en') === 'de' ? 'selected' : ''; ?>>Deutsch</option>
                                <option value="zh" <?php echo ($settings['language'] ?? 'en') === 'zh' ? 'selected' : ''; ?>>中文</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Save Appearance</button>
                        </div>
                    </form>
                </div>

                <!-- Danger Zone Section -->
                <div id="danger-section" class="settings-section">
                    <h2>Danger Zone</h2>
                    
                    <div class="danger-zone">
                        <h3>Delete Account</h3>
                        <p>Once you delete your account, there is no going back. This action is permanent and will remove all your data including ideas, projects, and comments.</p>
                        
                        <form method="POST" onsubmit="return confirm('WARNING: This action is permanent! Are you sure you want to delete your account?');">
                            <input type="hidden" name="action" value="delete_account">
                            <div class="form-group">
                                <label>Type <strong>DELETE</strong> to confirm:</label>
                                <input type="text" name="confirm_delete" placeholder="DELETE" required style="max-width: 200px;">
                            </div>
                            <button type="submit" class="btn-danger">
                                <i class="fas fa-trash-alt"></i> Permanently Delete Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        // Sidebar Navigation
        const sidebarItems = document.querySelectorAll('.settings-sidebar-item');
        const sections = document.querySelectorAll('.settings-section');
        
        sidebarItems.forEach(item => {
            item.addEventListener('click', () => {
                const sectionId = item.getAttribute('data-section');
                
                sidebarItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
                
                sections.forEach(section => {
                    section.classList.remove('active');
                    if (section.id === `${sectionId}-section`) {
                        section.classList.add('active');
                    }
                });
            });
        });
        
        // Avatar Upload
        const uploadBtn = document.getElementById('uploadAvatarBtn');
        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');
        
        if (uploadBtn && avatarInput) {
            uploadBtn.addEventListener('click', () => {
                avatarInput.click();
            });
            
            avatarInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        avatarPreview.src = event.target.result;
                        // Auto-submit the form
                        const form = uploadBtn.closest('form');
                        if (form) {
                            form.submit();
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Load saved settings from URL hash
        const hash = window.location.hash.substring(1);
        if (hash) {
            const targetItem = document.querySelector(`.settings-sidebar-item[data-section="${hash}"]`);
            if (targetItem) {
                targetItem.click();
            }
        }
    </script>
</body>
</html>