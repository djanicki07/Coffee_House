<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Require login for checkout
requireLogin();

// Check if this is an AJAX request
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Check if basket is empty
if (!isset($_SESSION['basket']) || empty($_SESSION['basket'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Your basket is empty. Please add items before checking out.'
        ]);
        exit();
    }
    
    $_SESSION['flash_message'] = [
        'type' => 'warning',
        'message' => 'Your basket is empty. Please add items before checking out.'
    ];
    header("Location: basket.php");
    exit();
}

// Get form data
$collection_method = isset($_POST['collection_method']) ? $_POST['collection_method'] : 'pickup';
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'card';
$special_instructions = isset($_POST['special_instructions']) ? trim($_POST['special_instructions']) : '';

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['basket'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$delivery_fee = ($collection_method === 'delivery') ? 2.50 : 0.00;
$total_price = $subtotal + $delivery_fee;

// Get customer ID
$customer_id = $_SESSION['customer_id'];

// Get current date and time
$order_date = date('Y-m-d');
$order_time = date('H:i:s');

// Start transaction
$conn->begin_transaction();

try {
    // Insert order into Order table
    $order_status = 'Completed'; // Set to completed since payment is processed
    $delivery_note = ($collection_method === 'delivery') ? 'Delivery requested. ' : 'Pickup from store. ';
    $full_instructions = $delivery_note . $special_instructions;
    
    $stmt = $conn->prepare("INSERT INTO `Order` (CustomerID, OrderDate, OrderTime, TotalPrice, OrderStatus, SpecialInstructions) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $customer_id, $order_date, $order_time, $total_price, $order_status, $full_instructions);
    $stmt->execute();
    
    $order_id = $conn->insert_id;
    $stmt->close();
    
    // Insert order items
    $stmt = $conn->prepare("INSERT INTO Order_Item (OrderID, MenuItemID, Quantity, Subtotal) VALUES (?, ?, ?, ?)");
    
    foreach ($_SESSION['basket'] as $item) {
        $menu_item_id = $item['id'];
        $quantity = $item['quantity'];
        $item_subtotal = $item['price'] * $quantity;
        
        $stmt->bind_param("iiid", $order_id, $menu_item_id, $quantity, $item_subtotal);
        $stmt->execute();
    }
    $stmt->close();
    
    // Insert payment record
    $payment_status = 'Completed';
    $payment_date = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare("INSERT INTO Payment (OrderID, PaymentMethod, PaymentStatus, Amount, PaymentDate) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $order_id, $payment_method, $payment_status, $total_price, $payment_date);
    $stmt->execute();
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Clear the basket
    unset($_SESSION['basket']);
    
    // Return JSON for AJAX requests
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully! Your order #' . $order_id . ' is being prepared.',
            'order_id' => $order_id
        ]);
        exit();
    }
    
    // Set success message
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'message' => 'Order placed successfully! Your order #' . $order_id . ' is being prepared.'
    ];
    
    // Redirect to dashboard
    header("Location: dashboard.php");
    exit();
    
} catch (Exception $e) {
    $conn->rollback();
    
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'There was an error processing your order. Please try again.'
        ]);
        exit();
    }
    
    $_SESSION['flash_message'] = [
        'type' => 'danger',
        'message' => 'There was an error processing your order. Please try again.'
    ];
    
    header("Location: basket.php");
    exit();
}
