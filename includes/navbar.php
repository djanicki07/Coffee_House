<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine current page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?php echo isLoggedIn() ? 'home.php' : 'home.php'; ?>">
            <img src="images/coffee-house-logo.png" alt="Coffee House" class="logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto nav-links">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'home.php' || $current_page == 'index.php') ? 'active' : ''; ?>" href="home.php">Home</a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'menu.php' ? 'active' : ''; ?>" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'basket.php' ? 'active' : ''; ?>" href="basket.php">
                            <i class="bi bi-basket2-fill"></i> Basket
                            <?php 
                            $basket_count = 0;
                            if (isset($_SESSION['basket'])) {
                                foreach ($_SESSION['basket'] as $item) {
                                    $basket_count += $item['quantity'];
                                }
                            }
                            if ($basket_count > 0): ?>
                                <span class="basket-badge"><?php echo $basket_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>" href="profile.php">Profile</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'menu.php' ? 'active' : ''; ?>" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'basket.php' ? 'active' : ''; ?>" href="basket.php">
                            <i class="bi bi-basket2-fill"></i> Basket
                            <?php 
                            $basket_count = 0;
                            if (isset($_SESSION['basket'])) {
                                foreach ($_SESSION['basket'] as $item) {
                                    $basket_count += $item['quantity'];
                                }
                            }
                            if ($basket_count > 0): ?>
                                <span class="basket-badge"><?php echo $basket_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'login.php' ? 'active' : ''; ?>" href="login.php">Profile</a>
                    </li>
                <?php endif; ?>
            </ul>
            <?php if (isLoggedIn()): ?>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
