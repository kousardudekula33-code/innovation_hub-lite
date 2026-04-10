<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

$db = Database::getInstance()->getConnection();
$stats = getStats();

// Get recent ideas
$stmt = $db->query("
    SELECT i.*, u.username, u.full_name, u.avatar 
    FROM ideas i 
    JOIN users u ON i.user_id = u.id 
    WHERE i.status = 'published' 
    ORDER BY i.created_at DESC 
    LIMIT 6
");
$recentIdeas = $stmt->fetchAll();

// Get active projects
$stmt = $db->query("
    SELECT p.*, u.username, u.full_name 
    FROM projects p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.status IN ('planning', 'in_progress') 
    ORDER BY p.progress DESC 
    LIMIT 6
");
$activeProjects = $stmt->fetchAll();

// Get top challenges
$stmt = $db->query("
    SELECT * FROM challenges 
    WHERE status = 'open' 
    ORDER BY votes_count DESC 
    LIMIT 4
");
$topChallenges = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovation Hub Lite - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Additional inline styles for better display */
        .recent-ideas, .active-projects, .top-challenges {
            padding: 60px 0;
            background: #f8fafc;
        }
        
        .recent-ideas:nth-child(even), .active-projects:nth-child(even) {
            background: white;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-header h2 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .section-header p {
            color: #718096;
            font-size: 1.1rem;
        }
        
        .view-all {
            text-align: center;
            margin-top: 40px;
        }
        
        .view-all .btn {
            background: transparent;
            border: 2px solid #3498db;
            color: #3498db;
            padding: 10px 30px;
        }
        
        .view-all .btn:hover {
            background: #3498db;
            color: white;
        }
        
        .idea-card, .project-card, .challenge-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .idea-card:hover, .project-card:hover, .challenge-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .idea-card h3, .project-card h3, .challenge-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .idea-card p, .project-card p, .challenge-card p {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .idea-meta, .project-meta, .challenge-meta {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #718096;
        }
        
        .idea-meta i, .project-meta i, .challenge-meta i {
            margin-right: 5px;
        }
        
        .progress-bar {
            background: #e2e8f0;
            border-radius: 10px;
            height: 6px;
            margin: 10px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            background: #3498db;
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        
        .impact-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .impact-high {
            background: #fed7d7;
            color: #e74c3c;
        }
        
        .impact-medium {
            background: #fef3e8;
            color: #f39c12;
        }
        
        .impact-low {
            background: #d4edda;
            color: #2ecc71;
        }
        
        .ideas-grid, .projects-grid, .challenges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        
        @media (max-width: 768px) {
            .ideas-grid, .projects-grid, .challenges-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Welcome to Innovation Hub Lite</h1>
            <p>Where Ideas Transform into Reality</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="ideas.php" class="btn btn-outline">Explore Ideas</a>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo number_format($stats['users']); ?></h3>
                    <p>Active Users</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3><?php echo number_format($stats['ideas']); ?></h3>
                    <p>Ideas Shared</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-project-diagram"></i>
                    <h3><?php echo number_format($stats['projects']); ?></h3>
                    <p>Projects Started</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trophy"></i>
                    <h3><?php echo number_format($stats['challenges']); ?></h3>
                    <p>Active Challenges</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <h2>What We Offer</h2>
                <p>Everything you need to bring your ideas to life</p>
            </div>
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Share Ideas</h3>
                    <p>Post and collaborate on innovative ideas with the community</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-project-diagram"></i>
                    <h3>Build Projects</h3>
                    <p>Turn ideas into reality with teams and track progress</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Learn & Grow</h3>
                    <p>Access curated learning resources and courses</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-trophy"></i>
                    <h3>Win Challenges</h3>
                    <p>Participate in innovation challenges and win prizes</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Find Collaborators</h3>
                    <p>Connect with like-minded innovators and experts</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Track Impact</h3>
                    <p>Measure the real-world impact of your projects</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Recent Ideas Section -->
    <?php if (!empty($recentIdeas)): ?>
    <section class="recent-ideas">
        <div class="container">
            <div class="section-header">
                <h2>Recent Ideas</h2>
                <p>Discover the latest innovative ideas from our community</p>
            </div>
            <div class="ideas-grid">
                <?php foreach ($recentIdeas as $idea): ?>
                <div class="idea-card">
                    <h3><?php echo escape($idea['title']); ?></h3>
                    <p><?php echo truncate($idea['description'], 120); ?></p>
                    <div class="idea-meta">
                        <span><i class="fas fa-user"></i> <?php echo escape($idea['username']); ?></span>
                        <span><i class="far fa-heart"></i> <?php echo $idea['likes_count']; ?> likes</span>
                        <span><i class="far fa-comment"></i> <?php echo $idea['comments_count']; ?> comments</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all">
                <a href="ideas.php" class="btn btn-outline">View All Ideas <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Active Projects Section -->
    <?php if (!empty($activeProjects)): ?>
    <section class="active-projects">
        <div class="container">
            <div class="section-header">
                <h2>Active Projects</h2>
                <p>Projects that are making a difference right now</p>
            </div>
            <div class="projects-grid">
                <?php foreach ($activeProjects as $project): ?>
                <div class="project-card">
                    <h3><?php echo escape($project['title']); ?></h3>
                    <p><?php echo truncate($project['description'], 100); ?></p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $project['progress']; ?>%"></div>
                    </div>
                    <div class="project-meta">
                        <span><i class="fas fa-user"></i> <?php echo escape($project['username']); ?></span>
                        <span><i class="fas fa-chart-line"></i> <?php echo $project['progress']; ?>% complete</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all">
                <a href="projects.php" class="btn btn-outline">View All Projects <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Top Challenges Section -->
    <?php if (!empty($topChallenges)): ?>
    <section class="top-challenges">
        <div class="container">
            <div class="section-header">
                <h2>Open Challenges</h2>
                <p>Solve real-world problems and make an impact</p>
            </div>
            <div class="challenges-grid">
                <?php foreach ($topChallenges as $challenge): ?>
                <div class="challenge-card">
                    <span class="impact-badge impact-<?php echo $challenge['impact_level']; ?>">
                        <?php echo ucfirst($challenge['impact_level']); ?> Impact
                    </span>
                    <h3><?php echo escape($challenge['title']); ?></h3>
                    <p><?php echo truncate($challenge['description'], 100); ?></p>
                    <div class="challenge-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo escape($challenge['region']); ?></span>
                        <span><i class="fas fa-chart-line"></i> <?php echo $challenge['votes_count']; ?> votes</span>
                        <span><i class="fas fa-lightbulb"></i> <?php echo $challenge['solutions_count']; ?> solutions</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all">
                <a href="challenges.php" class="btn btn-outline">View All Challenges <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Make a Difference?</h2>
                <p>Join thousands of innovators who are already changing the world</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn btn-primary btn-lg">Join Now - It's Free</a>
                    <a href="about.php" class="btn btn-outline btn-lg">Learn More</a>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .feature-card {
            text-align: center;
            padding: 30px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature-card i {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 15px;
        }
        
        .feature-card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .feature-card p {
            color: #718096;
            font-size: 0.9rem;
        }
        
        .cta-section {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-top: 60px;
        }
        
        .cta-content h2 {
            color: white;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .cta-content p {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
            margin-bottom: 30px;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-lg {
            padding: 14px 32px;
            font-size: 1rem;
        }
        
        .cta-section .btn-outline {
            border-color: white;
            color: white;
        }
        
        .cta-section .btn-outline:hover {
            background: white;
            color: #3498db;
        }
        
        @media (max-width: 768px) {
            .cta-content h2 {
                font-size: 1.5rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .cta-buttons .btn {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
    
    <?php include 'footer.php'; ?>
</body>
</html>