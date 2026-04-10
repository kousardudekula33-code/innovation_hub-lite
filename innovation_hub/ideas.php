<?php
require_once 'config/database.php';
require_once 'includes/session.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$db = Database::getInstance()->getConnection();
$message = '';
$error = '';

// Handle idea submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    Auth::requireLogin();
    $user_id = Session::getUserId();
    
    if ($_POST['action'] === 'create') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $tags = trim($_POST['tags'] ?? '');
        
        if (empty($title) || empty($description)) {
            $error = "Title and description are required.";
        } else {
            $stmt = $db->prepare("
                INSERT INTO ideas (user_id, title, description, category, tags) 
                VALUES (?, ?, ?, ?, ?)
            ");
            if ($stmt->execute([$user_id, $title, $description, $category, $tags])) {
                $message = "Idea posted successfully!";
            } else {
                $error = "Failed to post idea.";
            }
        }
    } elseif ($_POST['action'] === 'like') {
        $idea_id = $_POST['idea_id'] ?? 0;
        
        // Check if already liked
        $stmt = $db->prepare("SELECT id FROM likes WHERE user_id = ? AND idea_id = ?");
        $stmt->execute([$user_id, $idea_id]);
        if (!$stmt->fetch()) {
            $stmt = $db->prepare("INSERT INTO likes (user_id, idea_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $idea_id]);
        }
        header("Location: ideas.php");
        exit();
    }
}

// Get all ideas
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT i.*, u.username, u.full_name, u.avatar 
        FROM ideas i 
        JOIN users u ON i.user_id = u.id 
        WHERE i.status = 'published'";

if ($filter === 'popular') {
    $sql .= " ORDER BY i.likes_count DESC, i.comments_count DESC";
} else {
    $sql .= " ORDER BY i.created_at DESC";
}

if (!empty($search)) {
    $sql .= " AND (i.title LIKE :search OR i.description LIKE :search)";
}
if (!empty($category)) {
    $sql .= " AND i.category = :category";
}

$stmt = $db->prepare($sql);
if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%");
}
if (!empty($category)) {
    $stmt->bindValue(':category', $category);
}
$stmt->execute();
$ideas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ideas - Innovation Hub Lite</title>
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
        .ideas-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .search-form {
            display: flex;
            gap: 10px;
        }
        .search-form input {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 250px;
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
        .ideas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }
        .idea-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .idea-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .idea-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .idea-category {
            background: #e8f4fd;
            color: #3498db;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .idea-card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .idea-card p {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .idea-meta {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #718096;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 16px;
            max-width: 500px;
            width: 90%;
        }
        .modal-content h3 {
            margin-bottom: 20px;
        }
        .modal-content input, .modal-content textarea, .modal-content select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: #fed7d7;
            color: #742a2a;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .ideas-header {
                flex-direction: column;
            }
            .ideas-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>Innovative Ideas</h1>
            <p>Discover and share groundbreaking ideas from our community</p>
        </div>
    </div>
    
    <div class="container">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="ideas-header">
            <div class="filters">
                <a href="ideas.php?filter=recent" class="btn btn-outline">Recent</a>
                <a href="ideas.php?filter=popular" class="btn btn-outline">Popular</a>
                <?php if (Session::isLoggedIn()): ?>
                    <button class="btn btn-primary" id="newIdeaBtn"><i class="fas fa-plus"></i> New Idea</button>
                <?php endif; ?>
            </div>
            
            <form class="search-form" method="GET">
                <input type="text" name="search" placeholder="Search ideas..." value="<?php echo escape($search); ?>">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <div class="ideas-grid">
            <?php foreach ($ideas as $idea): ?>
            <div class="idea-card">
                <div class="idea-header">
                    <span class="idea-category"><?php echo escape($idea['category'] ?? 'General'); ?></span>
                    <small><i class="fas fa-user"></i> <?php echo escape($idea['username']); ?></small>
                </div>
                <h3><?php echo escape($idea['title']); ?></h3>
                <p><?php echo truncate($idea['description'], 120); ?></p>
                <div class="idea-meta">
                    <span><i class="far fa-heart"></i> <?php echo $idea['likes_count']; ?> likes</span>
                    <span><i class="far fa-comment"></i> <?php echo $idea['comments_count']; ?> comments</span>
                    <span><i class="far fa-clock"></i> <?php echo timeAgo($idea['created_at']); ?></span>
                </div>
                <?php if (Session::isLoggedIn()): ?>
                <form method="POST" style="margin-top: 10px;">
                                    <input type="hidden" name="action" value="like">
                    <input type="hidden" name="idea_id" value="<?php echo $idea['id']; ?>">
                    <button type="submit" class="btn btn-outline btn-sm"><i class="far fa-thumbs-up"></i> Like</button>
                </form>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($ideas)): ?>
            <p style="text-align: center; padding: 50px;">No ideas found. Be the first to share an idea!</p>
        <?php endif; ?>
    </div>
    
    <!-- New Idea Modal -->
    <div id="ideaModal" class="modal">
        <div class="modal-content">
            <h3>Share Your Idea</h3>
            <form method="POST">
                <input type="hidden" name="action" value="create">
                <input type="text" name="title" placeholder="Idea Title" required>
                <textarea name="description" rows="5" placeholder="Describe your idea..." required></textarea>
                <select name="category">
                    <option value="">Select Category</option>
                    <option value="technology">Technology</option>
                    <option value="education">Education</option>
                    <option value="health">Health</option>
                    <option value="environment">Environment</option>
                    <option value="social">Social Impact</option>
                </select>
                <input type="text" name="tags" placeholder="Tags (comma separated)">
                <div class="modal-buttons">
                    <button type="button" class="btn btn-outline" id="closeModalBtn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Post Idea</button>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script>
        const modal = document.getElementById('ideaModal');
        const newBtn = document.getElementById('newIdeaBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        
        if (newBtn) {
            newBtn.onclick = () => modal.style.display = 'flex';
        }
        if (closeBtn) {
            closeBtn.onclick = () => modal.style.display = 'none';
        }
        window.onclick = (e) => {
            if (e.target === modal) modal.style.display = 'none';
        }
    </script>
</body>
</html>