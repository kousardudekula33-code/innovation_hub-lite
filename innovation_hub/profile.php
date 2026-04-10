<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

Auth::requireLogin();

$db = Database::getInstance()->getConnection();
$user_id = Session::getUserId();
$user = Session::getUser();

// Get user details
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$userData = $stmt->fetch();

// Get user's ideas
$stmt = $db->prepare("
    SELECT * FROM ideas 
    WHERE user_id = ? AND status = 'published'
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$userIdeas = $stmt->fetchAll();

// Get user's projects
$stmt = $db->prepare("
    SELECT * FROM projects 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$userProjects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .profile-header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .profile-info {
            display: flex;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
        }
        .profile-details h1 {
            margin-bottom: 10px;
        }
        .profile-stats {
            display: flex;
            gap: 30px;
            margin-top: 20px;
        }
        .profile-stats div {
            text-align: center;
        }
        .profile-stats h3 {
            font-size: 1.5rem;
        }
        .section-title {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        .ideas-grid, .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        .idea-card, .project-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        @media (max-width: 768px) {
            .profile-info {
                flex-direction: column;
                text-align: center;
            }
            .ideas-grid, .projects-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="profile-header">
        <div class="container">
            <div class="profile-info">
                <img src="<?php echo $userData['avatar'] ?? 'https://ui-avatars.com/api/?background=3498db&color=fff&name=' . urlencode($userData['username']); ?>" alt="Avatar" class="profile-avatar">
                <div class="profile-details">
                    <h1><?php echo escape($userData['full_name'] ?? $userData['username']); ?></h1>
                    <p><i class="fas fa-at"></i> @<?php echo escape($userData['username']); ?></p>
                    <?php if ($userData['bio']): ?>
                        <p><?php echo escape($userData['bio']); ?></p>
                    <?php endif; ?>
                    <div class="profile-stats">
                        <div>
                            <h3><?php echo count($userIdeas); ?></h3>
                            <p>Ideas</p>
                        </div>
                        <div>
                            <h3><?php echo count($userProjects); ?></h3>
                            <p>Projects</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="section">
            <h2 class="section-title">My Ideas</h2>
            <?php if (empty($userIdeas)): ?>
                <p>You haven't posted any ideas yet. <a href="ideas.php">Share your first idea →</a></p>
            <?php else: ?>
                <div class="ideas-grid">
                    <?php foreach ($userIdeas as $idea): ?>
                    <div class="idea-card">
                        <h3><?php echo escape($idea['title']); ?></h3>
                        <p><?php echo truncate($idea['description'], 100); ?></p>
                        <div class="idea-meta">
                            <span><i class="far fa-heart"></i> <?php echo $idea['likes_count']; ?></span>
                            <span><i class="far fa-clock"></i> <?php echo timeAgo($idea['created_at']); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="section" style="margin-top: 40px;">
            <h2 class="section-title">My Projects</h2>
            <?php if (empty($userProjects)): ?>
                <p>You haven't started any projects yet. <a href="projects.php">Start a project →</a></p>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach ($userProjects as $project): ?>
                    <div class="project-card">
                        <h3><?php echo escape($project['title']); ?></h3>
                        <p><?php echo truncate($project['description'], 100); ?></p>
                        <div class="project-meta">
                            <span class="badge"><?php echo $project['status']; ?></span>
                            <span>Progress: <?php echo $project['progress']; ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>