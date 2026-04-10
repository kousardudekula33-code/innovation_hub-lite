<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

Auth::requireLogin();

$db = Database::getInstance()->getConnection();
$user_id = Session::getUserId();
$user = Session::getUser();

// Get user's ideas
$stmt = $db->prepare("
    SELECT * FROM ideas 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$myIdeas = $stmt->fetchAll();

// Get user's projects
$stmt = $db->prepare("
    SELECT * FROM projects 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$myProjects = $stmt->fetchAll();

// Get notifications
$stmt = $db->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

// Count unread notifications
$stmt = $db->prepare("
    SELECT COUNT(*) as count FROM notifications 
    WHERE user_id = ? AND is_read = 0
");
$stmt->execute([$user_id]);
$unreadCount = $stmt->fetch()['count'];

// Get total counts
$stmt = $db->prepare("SELECT COUNT(*) as count FROM ideas WHERE user_id = ?");
$stmt->execute([$user_id]);
$totalIdeas = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COUNT(*) as count FROM projects WHERE user_id = ?");
$stmt->execute([$user_id]);
$totalProjects = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT COUNT(*) as count FROM comments WHERE user_id = ?");
$stmt->execute([$user_id]);
$totalComments = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 40px 0;
        }
        .dashboard-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: -30px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card i {
            font-size: 2rem;
            color: #3498db;
            margin-bottom: 10px;
        }
        .stat-card h3 {
            font-size: 1.8rem;
            color: #2c3e50;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card h3 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        .idea-item, .project-item, .notification-item {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .idea-item:last-child, .project-item:last-child, .notification-item:last-child {
            border-bottom: none;
        }
        .idea-title, .project-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .idea-meta, .project-meta {
            font-size: 12px;
            color: #718096;
        }
        .notification-item.unread {
            background: #e8f4fd;
            margin: 0 -20px;
            padding: 12px 20px;
        }
        .btn-view-all {
            display: inline-block;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="dashboard-header">
        <div class="container">
            <h1>Welcome back, <?php echo escape($user['full_name'] ?? $user['username']); ?>!</h1>
            <p>Here's what's happening with your ideas and projects</p>
        </div>
    </div>
    
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-lightbulb"></i>
                <h3><?php echo $totalIdeas; ?></h3>
                <p>Ideas Posted</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-project-diagram"></i>
                <h3><?php echo $totalProjects; ?></h3>
                <p>Projects</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-comment"></i>
                <h3><?php echo $totalComments; ?></h3>
                <p>Comments</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-bell"></i>
                <h3><?php echo $unreadCount; ?></h3>
                <p>Notifications</p>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div>
                <div class="card">
                    <h3>My Recent Ideas</h3>
                    <?php if (empty($myIdeas)): ?>
                        <p>You haven't posted any ideas yet.</p>
                        <a href="ideas.php?action=create" class="btn-view-all">Create Your First Idea →</a>
                    <?php else: ?>
                        <?php foreach ($myIdeas as $idea): ?>
                        <div class="idea-item">
                            <div class="idea-title"><?php echo escape($idea['title']); ?></div>
                            <div class="idea-meta">
                                <span><i class="far fa-heart"></i> <?php echo $idea['likes_count']; ?> likes</span>
                                <span><i class="far fa-comment"></i> <?php echo $idea['comments_count']; ?> comments</span>
                                <span><i class="far fa-clock"></i> <?php echo timeAgo($idea['created_at']); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <a href="ideas.php?filter=my" class="btn-view-all">View All Ideas →</a>
                    <?php endif; ?>
                </div>
                
                <div class="card" style="margin-top: 30px;">
                    <h3>My Projects</h3>
                    <?php if (empty($myProjects)): ?>
                        <p>You haven't started any projects yet.</p>
                        <a href="projects.php?action=create" class="btn-view-all">Start a Project →</a>
                    <?php else: ?>
                        <?php foreach ($myProjects as $project): ?>
                        <div class="project-item">
                            <div class="project-title"><?php echo escape($project['title']); ?></div>
                            <div class="project-meta">
                                <span class="badge"><?php echo $project['status']; ?></span>
                                <span>Progress: <?php echo $project['progress']; ?>%</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <a href="projects.php" class="btn-view-all">View All Projects →</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div>
                <div class="card">
                    <h3>Recent Notifications</h3>
                    <?php if (empty($notifications)): ?>
                        <p>No notifications yet.</p>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                        <div class="notification-item <?php echo $notification['is_read'] ? '' : 'unread'; ?>">
                            <strong><?php echo escape($notification['title']); ?></strong>
                            <p><?php echo escape($notification['message']); ?></p>
                            <small><?php echo timeAgo($notification['created_at']); ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>