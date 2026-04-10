<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

$db = Database::getInstance()->getConnection();

// Get active users
$stmt = $db->query("
    SELECT id, username, full_name, avatar, bio, created_at 
    FROM users 
    WHERE status = 'active' 
    ORDER BY created_at DESC 
    LIMIT 12
");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .page-header {
            text-align: center;
            padding: 40px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 40px;
        }
        .community-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .member-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .member-card:hover {
            transform: translateY(-5px);
        }
        .member-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .member-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .member-username {
            color: #718096;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }
        .member-bio {
            font-size: 0.85rem;
            color: #4a5568;
        }
        @media (max-width: 768px) {
            .community-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>Our Community</h1>
            <p>Meet the innovators making a difference</p>
        </div>
    </div>
    
    <div class="container">
        <div class="community-grid">
            <?php foreach ($users as $member): ?>
            <div class="member-card">
                <img src="<?php echo $member['avatar'] ?? 'https://ui-avatars.com/api/?background=3498db&color=fff&name=' . urlencode($member['username']); ?>" alt="Avatar" class="member-avatar">
                <div class="member-name"><?php echo escape($member['full_name'] ?? $member['username']); ?></div>
                <div class="member-username">@<?php echo escape($member['username']); ?></div>
                <div class="member-bio"><?php echo escape(truncate($member['bio'] ?? 'No bio yet', 80)); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>