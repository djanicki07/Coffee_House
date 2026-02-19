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
    <title>Menu - Coffee House</title>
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
        <div class="text-center mb-5">
            <h1 class="page-title">Our Menu</h1>
            <p class="lead" style="color: #481f01;">Discover our delicious selection of coffee, food, and sweet treats</p>
        </div>

        <!-- COFFEE SECTION -->
        <h2 class="section-title"><i class="bi bi-cup-hot-fill"></i> Coffee</h2>
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/cappuccino.jpg" class="card-img-top menu-img" alt="Cappuccino">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Cappuccino</h5>
                                <p class="menu-item-desc">Espresso with steamed milk and foam</p>
                            </div>
                            <span class="menu-price">£4.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="1">
                            <input type="hidden" name="item_name" value="Cappuccino">
                            <input type="hidden" name="item_price" value="4.80">
                            <input type="hidden" name="item_image" value="cappuccino.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/flat-white.jpg" class="card-img-top menu-img" alt="Flat White">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Flat White</h5>
                                <p class="menu-item-desc">Smooth espresso with steamed milk</p>
                            </div>
                            <span class="menu-price">£4.50</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="2">
                            <input type="hidden" name="item_name" value="Flat White">
                            <input type="hidden" name="item_price" value="4.50">
                            <input type="hidden" name="item_image" value="flat-white.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/mocha.jpg" class="card-img-top menu-img" alt="Mocha">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Mocha</h5>
                                <p class="menu-item-desc">Espresso with chocolate and milk</p>
                            </div>
                            <span class="menu-price">£5.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="3">
                            <input type="hidden" name="item_name" value="Mocha">
                            <input type="hidden" name="item_price" value="5.20">
                            <input type="hidden" name="item_image" value="mocha.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/espresso.avif" class="card-img-top menu-img" alt="Espresso">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Espresso</h5>
                                <p class="menu-item-desc">Rich and bold Italian coffee</p>
                            </div>
                            <span class="menu-price">£2.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="4">
                            <input type="hidden" name="item_name" value="Espresso">
                            <input type="hidden" name="item_price" value="2.80">
                            <input type="hidden" name="item_image" value="espresso.avif">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/latte.jpg" class="card-img-top menu-img" alt="Latte">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Latte</h5>
                                <p class="menu-item-desc">Creamy espresso with steamed milk</p>
                            </div>
                            <span class="menu-price">£4.50</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="5">
                            <input type="hidden" name="item_name" value="Latte">
                            <input type="hidden" name="item_price" value="4.50">
                            <input type="hidden" name="item_image" value="latte.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/iced-coffee.webp" class="card-img-top menu-img" alt="Iced Latte">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Iced Latte</h5>
                                <p class="menu-item-desc">Chilled espresso with milk over ice</p>
                            </div>
                            <span class="menu-price">£3.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="6">
                            <input type="hidden" name="item_name" value="Americano">
                            <input type="hidden" name="item_price" value="3.20">
                            <input type="hidden" name="item_image" value="iced-coffee.webp">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOD SECTION -->
        <h2 class="section-title"><i class="bi bi-egg-fried"></i> Food</h2>
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/ham-cheese-croissant.webp" class="card-img-top menu-img" alt="Ham & Cheese Croissant">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Ham & Cheese Croissant</h5>
                                <p class="menu-item-desc">Buttery croissant with ham and cheese</p>
                            </div>
                            <span class="menu-price">£6.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="7">
                            <input type="hidden" name="item_name" value="Ham & Cheese Croissant">
                            <input type="hidden" name="item_price" value="6.80">
                            <input type="hidden" name="item_image" value="ham-cheese-croissant.webp">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/caesar-salad.jpeg" class="card-img-top menu-img" alt="Caesar Salad">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Caesar Salad</h5>
                                <p class="menu-item-desc">Fresh romaine with caesar dressing</p>
                            </div>
                            <span class="menu-price">£7.50</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="8">
                            <input type="hidden" name="item_name" value="Caesar Salad">
                            <input type="hidden" name="item_price" value="7.50">
                            <input type="hidden" name="item_image" value="caesar-salad.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/veggie-wrap.jpg" class="card-img-top menu-img" alt="Veggie Wrap">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Veggie Wrap</h5>
                                <p class="menu-item-desc">Fresh vegetables in a soft wrap</p>
                            </div>
                            <span class="menu-price">£6.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="9">
                            <input type="hidden" name="item_name" value="Veggie Wrap">
                            <input type="hidden" name="item_price" value="6.20">
                            <input type="hidden" name="item_image" value="veggie-wrap.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/avacado-toast.jpg" class="card-img-top menu-img" alt="Avocado Toast">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Avocado Toast</h5>
                                <p class="menu-item-desc">Smashed avocado on sourdough bread</p>
                            </div>
                            <span class="menu-price">£7.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="13">
                            <input type="hidden" name="item_name" value="Avocado Toast">
                            <input type="hidden" name="item_price" value="7.20">
                            <input type="hidden" name="item_image" value="avacado-toast.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/breakfast-sandwich.jpg" class="card-img-top menu-img" alt="Breakfast Sandwich">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Breakfast Sandwich</h5>
                                <p class="menu-item-desc">Egg, bacon, and cheese on a roll</p>
                            </div>
                            <span class="menu-price">£6.50</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="14">
                            <input type="hidden" name="item_name" value="Breakfast Sandwich">
                            <input type="hidden" name="item_price" value="6.50">
                            <input type="hidden" name="item_image" value="breakfast-sandwich.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/chicken-panini.jpeg" class="card-img-top menu-img" alt="Chicken Panini">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Chicken Panini</h5>
                                <p class="menu-item-desc">Grilled chicken with pesto and cheese</p>
                            </div>
                            <span class="menu-price">£7.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="15">
                            <input type="hidden" name="item_name" value="Chicken Panini">
                            <input type="hidden" name="item_price" value="7.80">
                            <input type="hidden" name="item_image" value="chicken-panini.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- SWEET TREATS SECTION -->
        <h2 class="section-title"><i class="bi bi-cake2"></i> Sweet Treats</h2>
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/Chocolate-muffin.jpeg" class="card-img-top menu-img" alt="Chocolate Muffin">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Chocolate Muffin</h5>
                                <p class="menu-item-desc">Rich chocolate muffin</p>
                            </div>
                            <span class="menu-price">£3.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="10">
                            <input type="hidden" name="item_name" value="Chocolate Muffin">
                            <input type="hidden" name="item_price" value="3.20">
                            <input type="hidden" name="item_image" value="Chocolate-muffin.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/brownie.jpeg" class="card-img-top menu-img" alt="Chocolate Brownie">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Chocolate Brownie</h5>
                                <p class="menu-item-desc">Fudgy chocolate brownie</p>
                            </div>
                            <span class="menu-price">£3.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="11">
                            <input type="hidden" name="item_name" value="Chocolate Brownie">
                            <input type="hidden" name="item_price" value="3.80">
                            <input type="hidden" name="item_image" value="brownie.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/cheesecake.jpg" class="card-img-top menu-img" alt="Cheesecake">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Cheesecake</h5>
                                <p class="menu-item-desc">Creamy New York style cheesecake</p>
                            </div>
                            <span class="menu-price">£5.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="12">
                            <input type="hidden" name="item_name" value="Cheesecake">
                            <input type="hidden" name="item_price" value="5.20">
                            <input type="hidden" name="item_image" value="cheesecake.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/blueberry-muffin.jpg" class="card-img-top menu-img" alt="Blueberry Muffin">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Blueberry Muffin</h5>
                                <p class="menu-item-desc">Fresh blueberry muffin</p>
                            </div>
                            <span class="menu-price">£3.20</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="16">
                            <input type="hidden" name="item_name" value="Blueberry Muffin">
                            <input type="hidden" name="item_price" value="3.20">
                            <input type="hidden" name="item_image" value="blueberry-muffin.jpg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/cookie.jpeg" class="card-img-top menu-img" alt="Cookie">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Cookie</h5>
                                <p class="menu-item-desc">Freshly baked chocolate chip cookie</p>
                            </div>
                            <span class="menu-price">£2.50</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="17">
                            <input type="hidden" name="item_name" value="Cookie">
                            <input type="hidden" name="item_price" value="2.50">
                            <input type="hidden" name="item_image" value="cookie.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card menu-card">
                    <img src="images/croissant.jpeg" class="card-img-top menu-img" alt="Croissant">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="menu-item-title">Croissant</h5>
                                <p class="menu-item-desc">Buttery French croissant</p>
                            </div>
                            <span class="menu-price">£2.80</span>
                        </div>
                        <form method="POST" action="add_to_basket.php">
                            <input type="hidden" name="item_id" value="18">
                            <input type="hidden" name="item_name" value="Croissant">
                            <input type="hidden" name="item_price" value="2.80">
                            <input type="hidden" name="item_image" value="croissant.jpeg">
                            <button type="submit" class="btn menu-add-btn w-100">
                                <i class="bi bi-bag-plus"></i> Add to Basket
                            </button>
                        </form>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Handle add to basket with AJAX
    document.querySelectorAll('form[action="add_to_basket.php"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('add_to_basket.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show toast notification
                    showToast(data.message);
                    
                    // Update basket badge count
                    updateBasketBadge(data.basket_count);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to add item to basket', 'error');
            });
        });
    });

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
        
        // If no badge exists, create one
        if (count > 0 && document.querySelectorAll('.basket-badge').length === 0) {
            document.querySelectorAll('a[href="basket.php"]').forEach(link => {
                const badge = document.createElement('span');
                badge.className = 'basket-badge';
                badge.textContent = count;
                link.appendChild(badge);
            });
        }
    }
    </script>
</body>
</html>
