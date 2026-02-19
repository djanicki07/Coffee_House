<?php
require_once 'config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Check if AJAX request
$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promo_code = isset($_POST['promo_code']) ? trim(strtoupper($_POST['promo_code'])) : '';
    
    if (empty($promo_code)) {
        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => 'Please enter a promo code']);
        } else {
            setFlashMessage('Please enter a promo code', 'danger');
            header('Location: basket.php');
        }
        exit;
    }
    
    // Define valid promo codes
    $promo_codes = [
        'SAVE10' => [
            'type' => 'percentage',
            'value' => 10,
            'min_order' => 10.00,
            'description' => '10% OFF',
            'min_requirement' => 'Spend £10 or more'
        ],
        'FREEMUFFIN' => [
            'type' => 'fixed',
            'value' => 3.50,
            'min_order' => 8.00,
            'description' => '£3.50 OFF (Free Muffin)',
            'min_requirement' => 'Spend £8 or more'
        ],
        'COFFEE20' => [
            'type' => 'percentage',
            'value' => 20,
            'min_order' => 15.00,
            'description' => '20% OFF',
            'min_requirement' => 'Spend £15 or more'
        ]
    ];
    
    // Calculate current subtotal
    $subtotal = 0;
    if (isset($_SESSION['basket'])) {
        foreach ($_SESSION['basket'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
    }
    
    // Check if promo code is valid
    if (!isset($promo_codes[$promo_code])) {
        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => 'Invalid promo code']);
        } else {
            setFlashMessage('Invalid promo code', 'danger');
            header('Location: basket.php');
        }
        exit;
    }
    
    $promo = $promo_codes[$promo_code];
    
    // Check minimum order amount
    if ($subtotal < $promo['min_order']) {
        $requirement_message = isset($promo['min_requirement']) ? $promo['min_requirement'] : 
                              'Minimum order of £' . number_format($promo['min_order'], 2) . ' required';
        if ($is_ajax) {
            echo json_encode([
                'success' => false, 
                'message' => $requirement_message . ' for this code'
            ]);
        } else {
            setFlashMessage($requirement_message . ' for this code', 'warning');
            header('Location: basket.php');
        }
        exit;
    }
    
    // Calculate discount
    $discount = 0;
    if ($promo['type'] === 'percentage') {
        $discount = ($subtotal * $promo['value']) / 100;
    } else {
        // Fixed discount type
        $discount = $promo['value'];
    }
    
    // Ensure discount doesn't exceed subtotal
    $discount = min($discount, $subtotal);
    
    // Store promo code in session
    $_SESSION['promo_code'] = $promo_code;
    $_SESSION['discount'] = $discount;
    $_SESSION['discount_description'] = $promo['description'];
    
    if ($is_ajax) {
        echo json_encode([
            'success' => true, 
            'message' => 'Promo code applied successfully!',
            'discount' => $discount,
            'discount_description' => $promo['description']
        ]);
    } else {
        setFlashMessage('Promo code applied successfully!', 'success');
        header('Location: basket.php');
    }
} else {
    if ($is_ajax) {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    } else {
        header('Location: basket.php');
    }
}
?>
