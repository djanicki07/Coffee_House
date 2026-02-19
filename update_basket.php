<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;

    if (!isset($_SESSION['basket'])) {
        $_SESSION['basket'] = [];
    }

    switch ($action) {
        case 'increase':
            foreach ($_SESSION['basket'] as $key => $item) {
                if ($item['id'] === $item_id) {
                    $_SESSION['basket'][$key]['quantity']++;
                    break;
                }
            }
            break;

        case 'decrease':
            foreach ($_SESSION['basket'] as $key => $item) {
                if ($item['id'] === $item_id) {
                    if ($_SESSION['basket'][$key]['quantity'] > 1) {
                        $_SESSION['basket'][$key]['quantity']--;
                    } else {
                        // Remove item if quantity would be 0
                        array_splice($_SESSION['basket'], $key, 1);
                    }
                    break;
                }
            }
            break;

        case 'remove':
            foreach ($_SESSION['basket'] as $key => $item) {
                if ($item['id'] === $item_id) {
                    // If removing the free item, clear the free item ID
                    if (isset($_SESSION['free_item_id']) && $item['id'] == $_SESSION['free_item_id']) {
                        unset($_SESSION['free_item_id']);
                        unset($_SESSION['promo_code']);
                        unset($_SESSION['discount']);
                        unset($_SESSION['discount_description']);
                    }
                    array_splice($_SESSION['basket'], $key, 1);
                    break;
                }
            }
            break;

        case 'clear':
            $_SESSION['basket'] = [];
            // Also clear promo code and discount
            unset($_SESSION['promo_code']);
            unset($_SESSION['discount']);
            unset($_SESSION['discount_description']);
            unset($_SESSION['free_item_id']);
            break;
    }
    
    // Recalculate discount to ensure it doesn't exceed new subtotal
    if (isset($_SESSION['discount']) && $_SESSION['discount'] > 0) {
        $new_subtotal = 0;
        foreach ($_SESSION['basket'] as $item) {
            // Don't count free items in subtotal
            if (!isset($_SESSION['free_item_id']) || $item['id'] != $_SESSION['free_item_id']) {
                $new_subtotal += $item['price'] * $item['quantity'];
            }
        }
        
        // If discount exceeds new subtotal, adjust it
        if ($_SESSION['discount'] > $new_subtotal) {
            $_SESSION['discount'] = $new_subtotal;
        }
        
        // If subtotal is 0, clear promo code
        if ($new_subtotal == 0) {
            unset($_SESSION['promo_code']);
            unset($_SESSION['discount']);
            unset($_SESSION['discount_description']);
        }
    }
}

// Redirect back to basket
header("Location: basket.php");
exit();
