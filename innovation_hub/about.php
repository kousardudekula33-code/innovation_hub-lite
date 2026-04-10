<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Innovation Hub Lite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .page-header {
            text-align: center;
            padding: 60px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .about-content {
            padding: 60px 0;
        }
        .mission-section {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 16px;
            margin-bottom: 40px;
        }
        .mission-section i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 20px;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        .value-card {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 12px;
        }
        .value-card i {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .values-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>About Innovation Hub Lite</h1>
            <p>Empowering innovators to create positive change</p>
        </div>
    </div>
    
    <div class="container">
        <div class="mission-section">
            <i class="fas fa-rocket"></i>
            <h2>Our Mission</h2>
            <p>To provide a platform where innovators, creators, and changemakers can collaborate, share ideas, and build solutions that make a real difference in the world.</p>
        </div>
        
        <h2 style="text-align: center;">Our Core Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-lightbulb"></i>
                <h3>Innovation</h3>
                <p>Encouraging creative thinking and novel solutions</p>
            </div>
            <div class="value-card">
                <i class="fas fa-users"></i>
                <h3>Collaboration</h3>
                <p>Building together through community effort</p>
            </div>
            <div class="value-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>Impact</h3>
                <p>Creating meaningful change in society</p>
            </div>
            <div class="value-card">
                <i class="fas fa-chart-line"></i>
                <h3>Growth</h3>
                <p>Continuous learning and improvement</p>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>