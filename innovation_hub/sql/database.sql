-- ============================================
-- INNOVATION HUB LITE - DATABASE SCHEMA
-- ============================================

CREATE DATABASE IF NOT EXISTS innovation_hub_lite;
USE innovation_hub_lite;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    bio TEXT,
    location VARCHAR(100),
    website VARCHAR(255),
    role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Ideas Table
CREATE TABLE IF NOT EXISTS ideas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50),
    tags VARCHAR(255),
    likes_count INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    status ENUM('draft', 'published', 'archived') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Comments Table
CREATE TABLE IF NOT EXISTS comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    idea_id INT,
    project_id INT,
    parent_id INT DEFAULT NULL,
    content TEXT NOT NULL,
    likes_count INT DEFAULT 0,
    status ENUM('active', 'deleted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (idea_id) REFERENCES ideas(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
);

-- Likes Table
CREATE TABLE IF NOT EXISTS likes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    idea_id INT,
    project_id INT,
    comment_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (idea_id) REFERENCES ideas(id) ON DELETE CASCADE,
    FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (user_id, idea_id, project_id, comment_id)
);

-- Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50),
    tags VARCHAR(255),
    status ENUM('planning', 'in_progress', 'completed', 'on_hold') DEFAULT 'planning',
    progress INT DEFAULT 0,
    github_url VARCHAR(255),
    demo_url VARCHAR(255),
    likes_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Project Contributors Table
CREATE TABLE IF NOT EXISTS project_contributors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    user_id INT NOT NULL,
    role VARCHAR(50),
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_contributor (project_id, user_id)
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    instructor VARCHAR(100),
    instructor_avatar VARCHAR(255),
    level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
    duration VARCHAR(50),
    rating DECIMAL(3,2) DEFAULT 0,
    students_count INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0,
    image VARCHAR(255),
    category VARCHAR(50),
    tags VARCHAR(255),
    certificate BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Challenges Table
CREATE TABLE IF NOT EXISTS challenges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50),
    region VARCHAR(100),
    impact_level ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    votes_count INT DEFAULT 0,
    solutions_count INT DEFAULT 0,
    status ENUM('open', 'in_progress', 'completed', 'closed') DEFAULT 'open',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deadline DATE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Challenge Solutions Table
CREATE TABLE IF NOT EXISTS challenge_solutions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    challenge_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    votes_count INT DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type VARCHAR(50),
    title VARCHAR(200),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User Settings Table
CREATE TABLE IF NOT EXISTS user_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    email_notifications BOOLEAN DEFAULT TRUE,
    push_notifications BOOLEAN DEFAULT TRUE,
    idea_notifications BOOLEAN DEFAULT TRUE,
    newsletter BOOLEAN DEFAULT FALSE,
    public_profile BOOLEAN DEFAULT TRUE,
    show_email BOOLEAN DEFAULT FALSE,
    activity_status BOOLEAN DEFAULT TRUE,
    theme ENUM('light', 'dark', 'system') DEFAULT 'light',
    font_size ENUM('small', 'medium', 'large') DEFAULT 'medium',
    language VARCHAR(10) DEFAULT 'en',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user (user_id)
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO users (username, email, password, full_name, bio, location, role, email_verified) VALUES
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'Innovator and tech enthusiast passionate about creating positive change', 'San Francisco, CA', 'user', TRUE),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'Product designer and community builder', 'New York, NY', 'user', TRUE),
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'Platform Administrator', 'Global', 'admin', TRUE);

-- Insert Sample Ideas
INSERT INTO ideas (user_id, title, description, category, likes_count, comments_count) VALUES
(1, 'EdTech Platform for Rural Schools', 'An offline-first learning platform with gamified STEM content designed for schools in remote areas with limited internet connectivity.', 'education', 47, 12),
(1, 'Upcycled Plastic Building Bricks', 'Turning waste plastic into affordable, durable building bricks for low-cost housing. Each brick recycles approximately 2kg of plastic waste.', 'environment', 38, 8),
(2, 'AI Mental Health Companion', 'Privacy-first AI chatbot providing accessible mental health support for underserved communities with crisis detection and mood tracking.', 'health', 62, 15);

-- Insert Sample Projects
INSERT INTO projects (user_id, title, description, category, status, progress) VALUES
(1, 'Open Source Weather Station', 'Building a low-cost, open-source IoT weather station for farmers in developing countries.', 'technology', 'in_progress', 65),
(2, 'Community Learning Hub', 'Web platform connecting local experts with community members for free workshops.', 'education', 'planning', 25);

-- Insert Sample Courses
INSERT INTO courses (title, description, instructor, level, duration, rating, students_count, category, certificate) VALUES
('Design Sprint Masterclass', 'Learn how to validate ideas in just 5 days using Google\'s proven design sprint framework.', 'Sarah Johnson', 'intermediate', '2 hours', 4.9, 1250, 'design', TRUE),
('AI for Social Impact', 'Explore ethical AI applications to tackle climate change and healthcare challenges.', 'Dr. Emily Watson', 'beginner', '3 hours', 4.8, 890, 'ai', TRUE),
('Pitching & Storytelling', 'Craft compelling narratives that attract investors and partners.', 'Michael Chen', 'advanced', '1.5 hours', 4.95, 2100, 'business', TRUE);

-- Insert Sample Challenges
INSERT INTO challenges (title, description, category, region, impact_level, votes_count, solutions_count, status) VALUES
('Food Waste in Urban Supply Chains', 'How can we efficiently connect restaurants with shelters to redistribute surplus food before it goes to waste?', 'social', 'Global', 'high', 31, 4, 'open'),
('Plastic Recycling in Rural Areas', 'Lack of collection infrastructure in rural communities leads to plastic pollution.', 'environment', 'Asia', 'medium', 18, 2, 'open'),
('Digital Literacy Gap for Elderly', 'Many seniors struggle with essential digital services. How can we make technology more accessible?', 'social', 'Global', 'high', 24, 6, 'in_progress');

-- Insert User Settings
INSERT INTO user_settings (user_id) SELECT id FROM users;

-- Create Indexes for Performance
CREATE INDEX idx_ideas_created ON ideas(created_at DESC);
CREATE INDEX idx_projects_created ON projects(created_at DESC);
CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read);
CREATE INDEX idx_challenges_votes ON challenges(votes_count DESC);