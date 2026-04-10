<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Innovation Hub Lite</h3>
                <p>Empowering innovators to create positive change in the world.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                    <a href="#"><i class="fab fa-discord"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="ideas.php">Ideas</a></li>
                    <li><a href="projects.php">Projects</a></li>
                    <li><a href="courses.php">Courses</a></li>
                    <li><a href="challenges.php">Challenges</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Innovation Hub Lite. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
    .footer {
        background: #2c3e50;
        color: white;
        padding: 50px 0 20px;
        margin-top: 60px;
    }
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    .footer-section h3, .footer-section h4 {
        margin-bottom: 1rem;
    }
    .footer-section ul {
        list-style: none;
        padding: 0;
    }
    .footer-section ul li {
        margin-bottom: 0.5rem;
    }
    .footer-section ul li a {
        color: #bdc3c7;
        text-decoration: none;
    }
    .footer-section ul li a:hover {
        color: #3498db;
    }
    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }
    .social-links a {
        color: white;
        font-size: 1.2rem;
    }
    .social-links a:hover {
        color: #3498db;
    }
    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid #34495e;
    }
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .social-links {
            justify-content: center;
        }
    }
</style>