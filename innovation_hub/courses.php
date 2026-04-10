<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("
    SELECT * FROM courses 
    ORDER BY students_count DESC
");
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Innovation Hub Lite</title>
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
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        .course-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .course-card:hover {
            transform: translateY(-5px);
        }
        .course-image {
            height: 180px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .course-image i {
            font-size: 4rem;
            color: white;
        }
        .course-info {
            padding: 20px;
        }
        .course-level {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .level-beginner { background: #d4edda; color: #2ecc71; }
        .level-intermediate { background: #e8f4fd; color: #3498db; }
        .level-advanced { background: #fed7d7; color: #e74c3c; }
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            font-size: 13px;
            color: #718096;
        }
        .btn-enroll {
            width: 100%;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .courses-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>Free Courses</h1>
            <p>Learn new skills and accelerate your innovation journey</p>
        </div>
    </div>
    
    <div class="container">
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card">
                <div class="course-image">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="course-info">
                    <span class="course-level level-<?php echo $course['level']; ?>">
                        <?php echo ucfirst($course['level']); ?>
                    </span>
                    <h3><?php echo escape($course['title']); ?></h3>
                    <p><?php echo truncate($course['description'], 100); ?></p>
                    <div class="course-meta">
                        <span><i class="fas fa-user"></i> <?php echo escape($course['instructor']); ?></span>
                        <span><i class="far fa-clock"></i> <?php echo $course['duration']; ?></span>
                        <span><i class="fas fa-star"></i> <?php echo $course['rating']; ?></span>
                    </div>
                    <button class="btn-enroll">Enroll Now</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>