<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="home.php">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="basket.php">Basket</a></li>
                    <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                        <li><a href="profile.php">Profile</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h5>Legal</h5>
                <ul class="list-unstyled">
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h5>Contact</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-envelope"></i> info@coffeehouse.com</li>
                    <li><i class="bi bi-telephone"></i> +44 123 456 7890</li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h5>Follow Us</h5>
                <div class="d-flex gap-3 social-icons">
                    <a href="https://www.instagram.com" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.tiktok.com" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://www.facebook.com" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://x.com" title="X (Twitter)"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">&copy; <?php echo date('Y'); ?> Coffee House. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
