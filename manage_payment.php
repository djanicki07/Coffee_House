<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $customer_id = $_SESSION['customer_id'];
    
    switch ($action) {
        case 'add':
            $card_type = trim($_POST['card_type'] ?? '');
            $last_four = trim($_POST['last_four'] ?? '');
            $expiry = trim($_POST['expiry'] ?? '');
            
            if (empty($card_type) || empty($last_four) || empty($expiry)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            
            if (!preg_match('/^\d{4}$/', $last_four)) {
                echo json_encode(['success' => false, 'message' => 'Last 4 digits must be numeric']);
                exit;
            }
            
            // Store in session for now (can add to database table later)
            if (!isset($_SESSION['payment_methods'])) {
                $_SESSION['payment_methods'] = [];
            }
            
            $is_default = count($_SESSION['payment_methods']) === 0 ? 1 : 0;
            
            $_SESSION['payment_methods'][] = [
                'id' => uniqid(),
                'card_type' => htmlspecialchars($card_type),
                'last_four' => htmlspecialchars($last_four),
                'expiry' => htmlspecialchars($expiry),
                'is_default' => $is_default
            ];
            
            echo json_encode(['success' => true, 'message' => 'Payment method added successfully!']);
            break;
            
        case 'delete':
            $payment_id = $_POST['payment_id'] ?? '';
            
            if (isset($_SESSION['payment_methods'])) {
                $_SESSION['payment_methods'] = array_filter($_SESSION['payment_methods'], function($method) use ($payment_id) {
                    return $method['id'] !== $payment_id;
                });
                $_SESSION['payment_methods'] = array_values($_SESSION['payment_methods']);
            }
            
            echo json_encode(['success' => true, 'message' => 'Payment method deleted successfully!']);
            break;
            
        case 'set_default':
            $payment_id = $_POST['payment_id'] ?? '';
            
            if (isset($_SESSION['payment_methods'])) {
                foreach ($_SESSION['payment_methods'] as &$method) {
                    $method['is_default'] = ($method['id'] === $payment_id) ? 1 : 0;
                }
            }
            
            echo json_encode(['success' => true, 'message' => 'Default payment method updated!']);
            break;
            
        case 'list':
            $methods = $_SESSION['payment_methods'] ?? [];
            echo json_encode(['success' => true, 'methods' => $methods]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $methods = $_SESSION['payment_methods'] ?? [];
    echo json_encode(['success' => true, 'methods' => $methods]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
