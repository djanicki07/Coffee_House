<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Require login to access dashboard
requireLogin();

// Get current user data
$user = getCurrentUser($conn);

// Get user's order history
$orders = getCustomerOrders($conn, $_SESSION['customer_id'], 10);

// Get loyalty progress
$loyalty_count = getLoyaltyProgress($conn, $_SESSION['customer_id']);
$loyalty_percentage = ($loyalty_count / 10) * 100;

// Get flash message if any
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Coffee House</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="container my-5">
        
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Welcome Message -->
        <h2 class="section-title">Welcome, <?php echo htmlspecialchars($user['Username']); ?>!</h2>

        <!-- ORDER HISTORY -->
        <h2 class="section-title"><i class="bi bi-clock-history"></i> Order History</h2>
        <div class="order-history-wrapper">
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-item-card">
                        <div class="order-item-left">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge order-badge">Order #<?php echo $order['OrderID']; ?></span>
                                <span class="badge bg-<?php echo $order['OrderStatus'] === 'Completed' ? 'success' : 'warning'; ?>">
                                    <?php echo htmlspecialchars($order['OrderStatus']); ?>
                                </span>
                            </div>
                            <h5 class="mb-1"><?php echo htmlspecialchars($order['Items'] ?: 'Items not available'); ?></h5>
                            <small><i class="bi bi-calendar3"></i> <?php echo formatDate($order['OrderDate']); ?></small>
                        </div>
                        <div class="order-item-right">
                            <p class="price mb-2"><?php echo formatCurrency($order['TotalPrice']); ?></p>
                            <a href="menu.php" class="btn reorder-btn">
                                <i class="bi bi-arrow-repeat"></i> Order Again
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No orders yet. <a href="menu.php" class="alert-link">Browse our menu</a> to place your first order!
                </div>
            <?php endif; ?>
        </div>

        <!-- LOYALTY SCHEME -->
        <h2 class="section-title">Loyalty Scheme</h2>
        <div class="card loyalty-card">
            <div class="card-body">
                <p>Buy 10 orders over £5 and get a FREE coffee!</p>
                <div class="progress mb-3">
                    <div class="progress-bar" style="width:<?php echo $loyalty_percentage; ?>%;">
                        <?php echo $loyalty_count; ?> / 10 Orders
                    </div>
                </div>
                <p>Spend £5 or more per order to earn a stamp.</p>
            </div>
        </div>

        <!-- DISCOUNTS & DEALS -->
        <h2 class="section-title">Discounts & Deals</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card deal-card">
                    <div class="card-body">
                        <h5>10% Off</h5>
                        <p>Get 10% off your next order over £5.</p>
                        <button class="btn deal-btn" onclick="copyCode('SAVE10')">Get Code</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card deal-card">
                    <div class="card-body">
                        <h5>Free Muffin</h5>
                        <p>Free muffin with any large coffee.</p>
                        <button class="btn deal-btn" onclick="copyCode('MUFFIN')">Get Code</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card deal-card">
                    <div class="card-body">
                        <h5>Buy 1 Get 1 Free</h5>
                        <p>Buy any coffee and get a second one free.</p>
                        <button class="btn deal-btn" onclick="copyCode('BOGO')">Get Code</button>
                    </div>
                </div>
            </div>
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
