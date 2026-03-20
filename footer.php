<?php
/**
 * Unified Footer for GoldWorku Professional
 */
?>
    <footer class="ultimate-footer">
        <div class="footer-grid">
            <div class="footer-logo">
                <div class="nav-brand mb-4">
                    <img src="Image/photo_2026-01-28_21-28-26.jpg" alt="Logo">
                    <span class="brand-text">Worku Fikadu</span>
                </div>
                <p>Transforming Ethiopia's digital future through innovative web solutions and cutting-edge technology.</p>
                <div class="footer-social">
                    <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="about.php">About Me</a></li>
                    <li><a href="services.php">My Services</a></li>
                    <li><a href="weborder.php">Web Order</a></li>
                    <li><a href="contact.php">Contact Me</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Inquiry</h4>
                <ul>
                    <li><a href="chatbot.php">AI Assistant</a></li>
                    <li><a href="contact.php">Send Inquiry</a></li>
                    <li><a href="weborder.php">Order Project</a></li>
                </ul>
            </div>
            <div class="footer-newsletter">
                <h4>Join My Community</h4>
                <p>Subscribe to get the latest updates on my projects and insights.</p>
                <form class="mt-4">
                    <input type="email" placeholder="Email Address" required>
                    <button type="submit" class="btn btn-primary w-100 mt-2">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container d-flex justify-content-between align-items-center flex-wrap gap-4">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Worku Fikadu. All Rights Reserved.</p>
                <div class="d-flex gap-4">
                    <a href="#" class="text-white opacity-50 small text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-white opacity-50 small text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Universal Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // AOS Refresh if images loaded
        window.addEventListener('load', () => {
            if (typeof AOS !== 'undefined') AOS.refresh();
        });
    </script>
</body>
</html>
