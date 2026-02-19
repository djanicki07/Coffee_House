<?php
session_start();

// Initialize basket if it doesn't exist
if (!isset($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

// Check if this is an AJAX request
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Get the item details from POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
    $item_name = isset($_POST['item_name']) ? $_POST['item_name'] : '';
    $item_price = isset($_POST['item_price']) ? floatval($_POST['item_price']) : 0;
    $item_image = isset($_POST['item_image']) ? $_POST['item_image'] : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($item_id > 0 && $item_name && $item_price > 0) {
        // Check if item already exists in basket
        $found = false;
        foreach ($_SESSION['basket'] as $key => $item) {
            if ($item['id'] === $item_id) {
                $_SESSION['basket'][$key]['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        // If not found, add new item
        if (!$found) {
            $_SESSION['basket'][] = [
                'id' => $item_id,
                'name' => $item_name,
                'price' => $item_price,
                'image' => $item_image,
                'quantity' => $quantity
            ];
        }

        // Calculate total items in basket
        $basket_count = 0;
        foreach ($_SESSION['basket'] as $item) {
            $basket_count += $item['quantity'];
        }

        // Return JSON for AJAX requests
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => $item_name . ' added to basket!',
                'basket_count' => $basket_count
            ]);
            exit();
        }

        $_SESSION['flash_message'] = [
            'type' => 'success',
            'message' => $item_name . ' added to basket!'
        ];
    } else {
        if ($is_ajax) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Invalid item details.'
            ]);
            exit();
        }

        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Invalid item details.'
        ];
    }
}

// Redirect back to menu or referring page for non-AJAX requests
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'menu.php';
header("Location: $redirect");
exit();
