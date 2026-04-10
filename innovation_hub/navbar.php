<?php
require_once __DIR__ . '/includes/session.php';
$isLoggedIn = Session::isLoggedIn();
$user = Session::getUser();
?>
<nav class="navbar">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <i class="fas fa-lightbulb"></i>
                <span>Innovation Hub Lite</span>
            </a>
        </div>
        
        <button class="navbar-toggle" id="navbarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="nav-links" id="navLinks">
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-trigger">
                        Explore <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="ideas.php"><i class="fas fa-lightbulb"></i> Ideas</a></li>
                        <li><a href="projects.php"><i class="fas fa-project-diagram"></i> Projects</a></li>
                        <li><a href="courses.php"><i class="fas fa-graduation-cap"></i> Courses</a></li>
                        <li><a href="challenges.php"><i class="fas fa-trophy"></i> Challenges</a></li>
                    </ul>
                </li>
                <li><a href="community.php">Community</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            
            <div class="nav-buttons">
                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <a href="#" class="dropdown-trigger">
                            <img src="<?php echo $user['avatar'] ?? 'assets/images/default-avatar.png'; ?>" alt="Avatar" class="nav-avatar" width="32" height="32">
                            <span><?php echo escape($user['full_name'] ?? $user['username']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Sign In</a>
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar {
        background: #ffffff;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .navbar .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 70px;
    }
    .logo a {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 1.3rem;
        font-weight: 700;
        color: #3498db;
    }
    .logo i {
        font-size: 1.5rem;
    }
    .navbar-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
    }
    .nav-links {
        display: flex;
        align-items: center;
        gap: 2rem;
    }
    .nav-menu {
        display: flex;
        list-style: none;
        gap: 1.5rem;
        margin: 0;
        padding: 0;
    }
    .nav-menu a {
        text-decoration: none;
        color: #4a5568;
        font-weight: 500;
    }
    .nav-menu a:hover {
        color: #3498db;
    }
    .dropdown {
        position: relative;
    }
    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        min-width: 180px;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s;
        list-style: none;
        padding: 8px 0;
        z-index: 100;
    }
    .dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .dropdown-menu li a {
        display: block;
        padding: 8px 20px;
    }
    .nav-buttons {
        display: flex;
        gap: 12px;
    }
    .btn {
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-outline {
        border: 2px solid #3498db;
        color: #3498db;
        background: transparent;
    }
    .btn-outline:hover {
        background: #3498db;
        color: white;
    }
    .btn-primary {
        background: #3498db;
        color: white;
    }
    .btn-primary:hover {
        background: #2980b9;
    }
    .nav-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
    }
    @media (max-width: 768px) {
        .navbar-toggle {
            display: block;
        }
        .nav-links {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            width: 100%;
            background: white;
            flex-direction: column;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .nav-links.active {
            display: flex;
        }
        .nav-menu {
            flex-direction: column;
            width: 100%;
        }
        .dropdown-menu {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            display: none;
            padding-left: 20px;
        }
        .dropdown.active .dropdown-menu {
            display: block;
        }
        .nav-buttons {
            flex-direction: column;
            width: 100%;
            margin-top: 10px;
        }
    }
</style>

<script>
    document.getElementById('navbarToggle')?.addEventListener('click', function() {
        document.getElementById('navLinks').classList.toggle('active');
    });
    
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        const trigger = dropdown.querySelector('.dropdown-trigger');
        if (trigger) {
            trigger.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        }
    });
</script>