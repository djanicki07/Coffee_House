<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Get flash message if any
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee House - Home</title> 
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- HERO SECTION -->
    <div class="hero-section" style="background-image: url('images/hero.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Welcome to Coffee House</h1>
                <p class="hero-subtitle">Your favourite coffee, brewed to perfection</p>
                <div class="hero-buttons">
                    <a href="menu.php" class="btn btn-hero-primary">Order Now</a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-hero-secondary">Join Now</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-hero-secondary">My Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container my-5">

        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- FEATURED ITEMS -->
        <h2 class="section-title text-center mb-4">Our Signature Drinks</h2>
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card featured-card">
                    <div class="card-body text-center">
                        <img src="images/cappuccino.jpg" alt="Cappuccino" class="img-fluid">
                        <h4 class="mt-3">Cappuccino</h4>
                        <p class="featured-price">£4.80</p>
                        <p>Rich espresso with velvety steamed milk and foam</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card featured-card">
                    <div class="card-body text-center">
                        <img src="images/flat-white.jpg" alt="Flat White" class="img-fluid">
                        <h4 class="mt-3">Flat White</h4>
                        <p class="featured-price">£4.50</p>
                        <p>Double shot espresso with micro-foam milk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card featured-card">
                    <div class="card-body text-center">
                        <img src="images/mocha.jpg" alt="Mocha" class="img-fluid">
                        <h4 class="mt-3">Mocha</h4>
                        <p class="featured-price">£5.20</p>
                        <p>Espresso with chocolate and steamed milk</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SPECIAL DEALS -->
        <h2 class="section-title text-center mb-4">Coffee House's Special Deals</h2>
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card deal-card">
                    <div class="card-body">
                        <div class="deal-badge">HOT DEAL</div>
                        <h5 class="mt-3">10% Off</h5>
                        <p>Get 10% off when you spend £10 or more.</p>
                        <button class="btn deal-btn" onclick="copyCode('SAVE10')">Get Code</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card deal-card">
                    <div class="card-body">
                        <div class="deal-badge">LIMITED</div>
                        <h5 class="mt-3">Free Muffin</h5>
                        <p>Get a free muffin when you spend £8 or more.</p>
                        <button class="btn deal-btn" onclick="copyCode('FREEMUFFIN')">Get Code</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card deal-card">
                    <div class="card-body">
                        <div class="deal-badge">NEW</div>
                        <h5 class="mt-3">20% Off</h5>
                        <p>Get 20% off when you spend £15 or more.</p>
                        <button class="btn deal-btn" onclick="copyCode('COFFEE20')">Get Code</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- WHY CHOOSE US -->
        <h2 class="section-title text-center mb-4">Why Choose Coffee House?</h2>
        <div class="row mb-5">
            <div class="col-md-3 text-center mb-4">
                <div class="feature-box">
                    <i class="bi bi-award-fill feature-icon"></i>
                    <h5 class="mt-3">Premium Quality</h5>
                    <p>Only the finest beans from around the world</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-box">
                    <i class="bi bi-clock-fill feature-icon"></i>
                    <h5 class="mt-3">Quick Service</h5>
                    <p>Order online and pick up in minutes</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-box">
                    <i class="bi bi-heart-fill feature-icon"></i>
                    <h5 class="mt-3">Loyalty Rewards</h5>
                    <p>Earn points with every purchase</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="feature-box">
                    <i class="bi bi-geo-alt-fill feature-icon"></i>
                    <h5 class="mt-3">Multiple Locations</h5>
                    <p>Find us in your neighbourhood</p>
                </div>
            </div>
        </div>

        <!-- CALL TO ACTION -->
        <div class="cta-section text-center">
            <h2>Ready to Start Your Coffee Journey?</h2>
            <p class="lead">Join thousands of happy customers and enjoy exclusive benefits</p>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-cta">Sign Up Today</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-cta">View Dashboard</a>
            <?php endif; ?>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Toast Notification -->
    <div id="toast" class="toast-notification">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toast-message"></span>
    </div>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(function() {
                showToast('Code "' + code + '" copied to clipboard!');
            }, function() {
                showToast('Your discount code is: ' + code);
            });
        }
        
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            toast.className = 'toast-notification show ' + (type === 'error' ? 'toast-error' : '');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>
