<?php
// ============================================
// HELPER FUNCTIONS
// ============================================

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function timeAgo($timestamp) {
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    
    $minutes = round($seconds / 60);
    $hours = round($seconds / 3600);
    $days = round($seconds / 86400);
    $weeks = round($seconds / 604800);
    $months = round($seconds / 2629440);
    $years = round($seconds / 31553280);
    
    if ($seconds <= 60) {
        return "Just now";
    } else if ($minutes <= 60) {
        return ($minutes == 1) ? "1 minute ago" : "$minutes minutes ago";
    } else if ($hours <= 24) {
        return ($hours == 1) ? "1 hour ago" : "$hours hours ago";
    } else if ($days <= 7) {
        return ($days == 1) ? "yesterday" : "$days days ago";
    } else if ($weeks <= 4.3) {
        return ($weeks == 1) ? "1 week ago" : "$weeks weeks ago";
    } else if ($months <= 12) {
        return ($months == 1) ? "1 month ago" : "$months months ago";
    } else {
        return ($years == 1) ? "1 year ago" : "$years years ago";
    }
}

function truncate($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function getCategoryIcon($category) {
    $icons = [
        'technology' => 'fas fa-microchip',
        'education' => 'fas fa-graduation-cap',
        'health' => 'fas fa-heartbeat',
        'environment' => 'fas fa-leaf',
        'social' => 'fas fa-hand-holding-heart',
        'business' => 'fas fa-briefcase',
        'design' => 'fas fa-palette',
        'ai' => 'fas fa-robot'
    ];
    return isset($icons[$category]) ? $icons[$category] : 'fas fa-lightbulb';
}

function getStatusBadge($status) {
    $badges = [
        'active' => '<span class="badge badge-success">Active</span>',
        'inactive' => '<span class="badge badge-secondary">Inactive</span>',
        'planning' => '<span class="badge badge-info">Planning</span>',
        'in_progress' => '<span class="badge badge-warning">In Progress</span>',
        'completed' => '<span class="badge badge-success">Completed</span>',
        'open' => '<span class="badge badge-success">Open</span>',
        'closed' => '<span class="badge badge-danger">Closed</span>',
        'published' => '<span class="badge badge-success">Published</span>',
        'draft' => '<span class="badge badge-secondary">Draft</span>'
    ];
    return isset($badges[$status]) ? $badges[$status] : '<span class="badge badge-secondary">' . $status . '</span>';
}

function getStats() {
    $db = Database::getInstance()->getConnection();
    
    $stats = [];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
    $stats['users'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM ideas WHERE status = 'published'");
    $stats['ideas'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM projects");
    $stats['projects'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM challenges WHERE status = 'open'");
    $stats['challenges'] = $stmt->fetch()['count'];
    
    return $stats;
}

function isLikedByUser($user_id, $idea_id) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id FROM likes WHERE user_id = ? AND idea_id = ?");
    $stmt->execute([$user_id, $idea_id]);
    return $stmt->fetch() ? true : false;
}

function addNotification($user_id, $type, $title, $message, $link = null) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("
        INSERT INTO notifications (user_id, type, title, message, link) 
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$user_id, $type, $title, $message, $link]);
}
?>