<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$db = Database::getInstance()->getConnection();

// Get all challenges
$stmt = $db->query("
    SELECT * FROM challenges 
    ORDER BY votes_count DESC
");
$challenges = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenges - Innovation Hub Lite</title>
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
        .challenges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        .challenge-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .challenge-impact {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .impact-high { background: #fed7d7; color: #e74c3c; }
        .impact-medium { background: #fef3e8; color: #f39c12; }
        .impact-low { background: #d4edda; color: #2ecc71; }
        .challenge-stats {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            font-size: 13px;
            color: #718096;
        }
        .btn-solution {
            width: 100%;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .challenges-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>Innovation Challenges</h1>
            <p>Solve real-world problems and win recognition</p>
        </div>
    </div>
    
    <div class="container">
        <div class="challenges-grid">
            <?php foreach ($challenges as $challenge): ?>
            <div class="challenge-card">
                <span class="challenge-impact impact-<?php echo $challenge['impact_level']; ?>">
                    <?php echo ucfirst($challenge['impact_level']); ?> Impact
                </span>
                <h3><?php echo escape($challenge['title']); ?></h3>
                <p><?php echo truncate($challenge['description'], 100); ?></p>
                <div class="challenge-stats">
                    <span><i class="fas fa-map-marker-alt"></i> <?php echo $challenge['region']; ?></span>
                    <span><i class="fas fa-chart-line"></i> <?php echo $challenge['votes_count']; ?> votes</span>
                    <span><i class="fas fa-lightbulb"></i> <?php echo $challenge['solutions_count']; ?> solutions</span>
                </div>
                <button class="btn-solution">Submit Solution</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>