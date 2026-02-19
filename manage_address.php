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
            $label = trim($_POST['label'] ?? '');
            $address = trim($_POST['address'] ?? '');
            
            if (empty($label) || empty($address)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            
            // Store in session for now (can add to database table later)
            if (!isset($_SESSION['addresses'])) {
                $_SESSION['addresses'] = [];
            }
            
            $_SESSION['addresses'][] = [
                'id' => uniqid(),
                'label' => htmlspecialchars($label),
                'address' => htmlspecialchars($address)
            ];
            
            echo json_encode(['success' => true, 'message' => 'Address added successfully!']);
            break;
            
        case 'delete':
            $address_id = $_POST['address_id'] ?? '';
            
            if (isset($_SESSION['addresses'])) {
                $_SESSION['addresses'] = array_filter($_SESSION['addresses'], function($addr) use ($address_id) {
                    return $addr['id'] !== $address_id;
                });
                $_SESSION['addresses'] = array_values($_SESSION['addresses']);
            }
            
            echo json_encode(['success' => true, 'message' => 'Address deleted successfully!']);
            break;
            
        case 'list':
            $addresses = $_SESSION['addresses'] ?? [];
            echo json_encode(['success' => true, 'addresses' => $addresses]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $addresses = $_SESSION['addresses'] ?? [];
    echo json_encode(['success' => true, 'addresses' => $addresses]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
