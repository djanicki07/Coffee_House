<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Initialize basket if it doesn't exist
if (!isset($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

// Clear promo code if basket is empty
if (empty($_SESSION['basket'])) {
    unset($_SESSION['promo_code']);
    unset($_SESSION['discount']);
    unset($_SESSION['discount_description']);
    unset($_SESSION['free_item_id']);
}

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['basket'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$delivery_fee = 0;
if (isset($_POST['collection_method']) && $_POST['collection_method'] === 'delivery') {
    $delivery_fee = 2.50;
}

// Get discount from session if promo code applied
$discount = isset($_SESSION['discount']) ? $_SESSION['discount'] : 0;
$discount_description = isset($_SESSION['discount_description']) ? $_SESSION['discount_description'] : '';
$promo_code = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : '';

// Ensure discount never exceeds subtotal to prevent negative totals
if ($discount > $subtotal) {
    $discount = $subtotal;
    $_SESSION['discount'] = $discount;
}

// Service fee
$service_fee = 1.50;
$total = $subtotal + $service_fee + $delivery_fee - $discount;

// Get flash message if any
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Basket - Coffee House</title>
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

        <!-- PAGE HEADER -->
        <div class="text-center mb-4">
            <h1 class="page-title">Your Basket</h1>
            <p class="lead" style="color: #481f01;">Review your items and complete your order</p>
        </div>

        <div class="row">
            <!-- BASKET ITEMS -->
            <div class="col-lg-8 mb-4">
                <div class="basket-items-container">
                    <h3 class="basket-section-heading"><i class="bi bi-cart3"></i> Your Items (<?php echo count($_SESSION['basket']); ?>)</h3>
                <?php if (empty($_SESSION['basket'])): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-cart3"></i> Your basket is empty. <a href="menu.php" class="alert-link">Browse our menu</a> to add items!
                    </div>
                <?php else: ?>
                    <?php foreach ($_SESSION['basket'] as $item): ?>
                        <?php 
                        $is_free_item = isset($_SESSION['free_item_id']) && $item['id'] == $_SESSION['free_item_id'];
                        $item_price = $is_free_item ? 0 : $item['price'];
                        ?>
                        <div class="card basket-item-card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                                             class="img-fluid rounded" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             style="height: 80px; width: 80px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="basket-item-name"><?php echo htmlspecialchars($item['name']); ?><?php if ($is_free_item): ?> <span class="badge bg-success">FREE</span><?php endif; ?></h5>
                                        <p class="basket-item-price">£<?php echo number_format($item_price, 2); ?> each</p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="quantity-controls">
                                            <?php if (!$is_free_item): ?>
                                            <form method="POST" action="update_basket.php" style="display: inline;">
                                                <input type="hidden" name="action" value="decrease">
                                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm quantity-btn">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                            </form>
                                            <span class="quantity-display"><?php echo $item['quantity']; ?></span>
                                            <form method="POST" action="update_basket.php" style="display: inline;">
                                                <input type="hidden" name="action" value="increase">
                                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm quantity-btn">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </form>
                                            <?php else: ?>
                                            <span class="quantity-display">1</span>
                                            <small class="text-muted d-block">Promo item</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <strong class="basket-item-total">£<?php echo number_format($item_price * $item['quantity'], 2); ?></strong>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <?php if (!$is_free_item): ?>
                                        <form method="POST" action="update_basket.php">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-remove">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Payment Method -->
                    <div class="card basket-payment-card mb-3">
                        <div class="card-body">
                            <h3 class="payment-section-title"><i class="bi bi-credit-card"></i> Payment Method</h3>
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="payment-option-box payment-option-active" data-value="card">
                                        <input type="radio" name="payment_method" id="card" value="card" checked hidden>
                                        <label for="card" class="payment-box-label">
                                            <i class="bi bi-credit-card-2-front"></i>
                                            <span>Card</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payment-option-box" data-value="paypal">
                                        <input type="radio" name="payment_method" id="paypal" value="paypal" hidden>
                                        <label for="paypal" class="payment-box-label">
                                            <i class="bi bi-paypal"></i>
                                            <span>PayPal</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="payment-option-box" data-value="cash">
                                        <input type="radio" name="payment_method" id="cash" value="cash" hidden>
                                        <label for="cash" class="payment-box-label">
                                            <i class="bi bi-cash-coin"></i>
                                            <span>Cash</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Special Instructions -->
                    <div class="card basket-instructions-card mb-3">
                        <div class="card-body">
                            <h3 class="instructions-section-title"><i class="bi bi-chat-left-text"></i> Special Instructions</h3>
                            <textarea class="form-control instructions-textarea" id="special_instructions" name="special_instructions" rows="3" placeholder="Any special requests or dietary requirements?"></textarea>
                        </div>
                    </div>

                    <!-- Add More Items Button -->
                    <a href="menu.php" class="btn btn-add-more-items">
                        <i class="bi bi-plus-circle"></i> Add More Items
                    </a>
                    
                    <!-- Clear Basket Button -->
                    <button type="button" class="btn btn-clear-basket" onclick="showClearBasketModal()">
                        <i class="bi bi-trash"></i> Clear Basket
                    </button>
                <?php endif; ?>
                </div>
            </div>

            <!-- ORDER SUMMARY -->
            <div class="col-lg-4">
                <div class="card basket-summary-card mb-3">
                    <div class="card-body">
                        <h3 class="basket-section-title"><i class="bi bi-receipt"></i> Order Summary</h3>
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <strong id="subtotalAmount">£<?php echo number_format($subtotal, 2); ?></strong>
                        </div>
                        <div class="summary-line">
                            <span>Service Fee</span>
                            <strong>£<?php echo number_format($service_fee, 2); ?></strong>
                        </div>
                        <?php if ($discount > 0): ?>
                        <div class="summary-line discount-line">
                            <span><i class="bi bi-tag-fill"></i> Discount (<?php echo htmlspecialchars($discount_description); ?>)</span>
                            <strong class="discount-amount">-£<span id="discountAmount"><?php echo number_format($discount, 2); ?></span></strong>
                        </div>
                        <?php endif; ?>
                        <hr class="summary-divider">
                        <div class="summary-line summary-total">
                            <strong>Total</strong>
                            <strong class="total-price" id="totalPrice">£<?php echo number_format($total, 2); ?></strong>
                        </div>
                    </div>
                </div>
                
                <!-- PROMO CODE -->
                <div class="card basket-promo-card mb-3">
                    <div class="card-body">
                        <h3 class="promo-title"><i class="bi bi-tags-fill"></i> Promo Code</h3>
                        <form id="promoForm" class="promo-form">
                            <div class="promo-input-group">
                                <input type="text" 
                                       class="promo-input" 
                                       id="promo_code" 
                                       name="promo_code" 
                                       placeholder="Enter code" 
                                       value="<?php echo htmlspecialchars($promo_code); ?>">
                                <button type="submit" class="btn-promo-apply">Apply</button>
                            </div>
                            <?php if (!empty($promo_code)): ?>
                            <div class="promo-applied">
                                <i class="bi bi-check-circle-fill"></i> Code "<?php echo htmlspecialchars($promo_code); ?>" applied
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- COLLECTION METHOD -->
                <div class="card basket-collection-card mb-3">
                    <div class="card-body">
                        <h3 class="collection-title"><i class="bi bi-bag-check-fill"></i> Collection</h3>
                        <label class="collection-option collection-option-active" data-value="pickup">
                            <input type="radio" name="collection_method" value="pickup" checked hidden>
                            <div class="collection-icon"><i class="bi bi-shop"></i></div>
                            <div class="collection-details">
                                <strong>Pick Up</strong>
                                <small>Ready in 15 mins • Free</small>
                            </div>
                        </label>
                        <label class="collection-option" data-value="delivery">
                            <input type="radio" name="collection_method" value="delivery" hidden>
                            <div class="collection-icon"><i class="bi bi-bicycle"></i></div>
                            <div class="collection-details">
                                <strong>Delivery</strong>
                                <small>30-45 mins • £2.50</small>
                            </div>
                        </label>
                    </div>
                </div>
                
                <!-- Checkout Button -->
                <?php if (isLoggedIn()): ?>
                    <form method="POST" action="checkout_process.php" id="checkoutForm">
                        <input type="hidden" name="collection_method" id="collection_method_input" value="pickup">
                        <input type="hidden" name="payment_method" id="payment_method_input" value="card">
                        <input type="hidden" name="special_instructions" id="special_instructions_input" value="">
                        <input type="hidden" name="promo_code" id="promo_code_input" value="<?php echo htmlspecialchars($promo_code); ?>">
                        
                        <button type="submit" class="btn checkout-btn w-100 mb-3" <?php echo empty($_SESSION['basket']) ? 'disabled' : ''; ?>>
                            <i class="bi bi-lock-fill"></i> Proceed to Checkout
                        </button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn checkout-btn w-100 mb-3">
                        <i class="bi bi-person-circle"></i> Login to Checkout
                    </a>
                <?php endif; ?>

                <div class="text-center">
                    <small class="secure-payment-text">
                        <i class="bi bi-shield-check"></i> Secure payment guaranteed
                    </small>
                </div>
            </div>
        </div>

        <script>
        // Promo code form handler
        document.getElementById('promoForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
            
            fetch('apply_promo_code.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    // Reload page to update prices
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showToast(data.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to apply promo code. Please try again.', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
        
        // Collection option styling
        document.querySelectorAll('.collection-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.collection-option').forEach(opt => {
                    opt.classList.remove('collection-option-active');
                });
                this.classList.add('collection-option-active');
                this.querySelector('input').checked = true;
                
                // Update hidden input
                const hiddenInput = document.getElementById('collection_method_input');
                hiddenInput.value = this.getAttribute('data-value');
                
                // Recalculate total
                updateTotal();
            });
        });
        
        // Update delivery fee and total dynamically
        function updateTotal() {
            const totalPriceEl = document.getElementById('totalPrice');
            const collectionMethod = document.querySelector('input[name="collection_method"]:checked')?.value || 'pickup';
            const subtotal = <?php echo $subtotal; ?>;
            const serviceFee = <?php echo $service_fee; ?>;
            const discount = <?php echo $discount; ?>;
            
            const deliveryFee = collectionMethod === 'delivery' ? 2.50 : 0;
            const total = subtotal + serviceFee + deliveryFee - discount;
            
            totalPriceEl.textContent = '£' + total.toFixed(2);
        }

        // Payment option styling and update hidden input
        document.querySelectorAll('.payment-box-label').forEach(label => {
            label.addEventListener('click', function() {
                document.querySelectorAll('.payment-option-box').forEach(box => {
                    box.classList.remove('payment-option-active');
                });
                this.closest('.payment-option-box').classList.add('payment-option-active');
                
                // Update hidden input with selected payment method
                const input = this.previousElementSibling || this.parentElement.querySelector('input');
                if (input) {
                    document.getElementById('payment_method_input').value = input.value;
                }
            });
        });
        
        // Update special instructions hidden input
        document.getElementById('special_instructions')?.addEventListener('input', function() {
            document.getElementById('special_instructions_input').value = this.value;
        });
        
        // Form submission confirmation
        document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show custom confirmation modal
            document.getElementById('confirmModal').style.display = 'flex';
        });
        
        function closeConfirmModal() {
            document.getElementById('confirmModal').style.display = 'none';
        }
        
        function confirmCheckout() {
            // Close modal
            closeConfirmModal();
            
            const form = document.getElementById('checkoutForm');
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
            
            fetch('checkout_process.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success notification
                    showToast(data.message);
                    
                    // Update basket badge to 0
                    updateBasketBadge(0);
                    
                    // Redirect to dashboard after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 2000);
                } else {
                    showToast(data.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to process order. Please try again.', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const confirmModal = document.getElementById('confirmModal');
            const clearModal = document.getElementById('clearBasketModal');
            
            if (event.target === confirmModal) {
                closeConfirmModal();
            }
            if (event.target === clearModal) {
                closeClearBasketModal();
            }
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
        
        function updateBasketBadge(count) {
            // Update all basket badges in navbar
            document.querySelectorAll('.basket-badge').forEach(badge => {
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            });
        }
        </script>

    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Toast Notification -->
    <div id="toast" class="toast-notification">
        <i class="bi bi-check-circle-fill"></i>
        <span id="toast-message"></span>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="confirm-modal">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header">
                <i class="bi bi-bag-check-fill"></i>
                <h3>Confirm Your Order</h3>
            </div>
            <div class="confirm-modal-body">
                <p>Are you sure you want to place this order?</p>
                <p class="confirm-modal-details">Your order will be processed and prepared immediately.</p>
            </div>
            <div class="confirm-modal-footer">
                <button type="button" class="btn-confirm-cancel" onclick="closeConfirmModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn-confirm-yes" onclick="confirmCheckout()">
                    <i class="bi bi-check-circle"></i> Confirm Order
                </button>
            </div>
        </div>
    </div>

    <!-- Clear Basket Modal -->
    <div id="clearBasketModal" class="confirm-modal">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                <i class="bi bi-trash-fill"></i>
                <h3>Clear Basket?</h3>
            </div>
            <div class="confirm-modal-body">
                <p>Are you sure you want to clear your entire basket?</p>
                <p class="confirm-modal-details">This will remove all items and any applied promo codes.</p>
            </div>
            <div class="confirm-modal-footer">
                <button type="button" class="btn-confirm-cancel" onclick="closeClearBasketModal()">
                    <i class="bi bi-x-circle"></i> Cancel
                </button>
                <button type="button" class="btn-confirm-yes" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);" onclick="confirmClearBasket()">
                    <i class="bi bi-trash"></i> Clear Basket
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showClearBasketModal() {
            document.getElementById('clearBasketModal').style.display = 'flex';
        }
        
        function closeClearBasketModal() {
            document.getElementById('clearBasketModal').style.display = 'none';
        }
        
        function confirmClearBasket() {
            // Create and submit form to clear basket
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'update_basket.php';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'action';
            input.value = 'clear';
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
    <script>
