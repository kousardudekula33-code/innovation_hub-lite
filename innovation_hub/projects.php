<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$db = Database::getInstance()->getConnection();
$message = '';
$error = '';

// Handle project submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    Auth::requireLogin();
    $user_id = Session::getUserId();
    
    if ($_POST['action'] === 'create') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $github_url = trim($_POST['github_url'] ?? '');
        
        if (empty($title) || empty($description)) {
            $error = "Title and description are required.";
        } else {
            $stmt = $db->prepare("
                INSERT INTO projects (user_id, title, description, category, github_url) 
                VALUES (?, ?, ?, ?, ?)
            ");
            if ($stmt->execute([$user_id, $title, $description, $category, $github_url])) {
                $message = "Project created successfully!";
            } else {
                $error = "Failed to create project.";
            }
        }
    }
}

// Get all projects
$stmt = $db->query("
    SELECT p.*, u.username, u.full_name 
    FROM projects p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
");
$projects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Innovation Hub Lite</title>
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
        .projects-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #3498db;
            color: white;
        }
        .btn-outline {
            border: 2px solid #3498db;
            background: transparent;
            color: #3498db;
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        .project-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .project-card:hover {
            transform: translateY(-5px);
        }
        .project-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        .status-planning { background: #fef3e8; color: #f39c12; }
        .status-in_progress { background: #e8f4fd; color: #3498db; }
        .status-completed { background: #d4edda; color: #2ecc71; }
        .progress-bar {
            background: #e2e8f0;
            border-radius: 10px;
            height: 8px;
            margin: 15px 0;
            overflow: hidden;
        }