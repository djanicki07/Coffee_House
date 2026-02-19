<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['customer_id']) && !empty($_SESSION['customer_id']);
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Redirect to dashboard if already authenticated
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit();
    }
}

// Get current user data
function getCurrentUser($conn) {
    if (!isLoggedIn()) {
        return null;
    }
    
    $customer_id = $_SESSION['customer_id'];
    $stmt = $conn->prepare("SELECT CustomerID, Username, Email, PhoneNumber, ProfilePicture, created_at FROM Customer WHERE CustomerID = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Format currency
function formatCurrency($amount) {
    return '£' . number_format($amount, 2);
}

// Format date
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Set flash message
function setFlashMessage($message, $type = 'info') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

// Get and clear flash message
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Get customer orders
function getCustomerOrders($conn, $customer_id, $limit = 10) {
    $stmt = $conn->prepare("
        SELECT o.OrderID, o.OrderDate, o.TotalPrice, o.OrderStatus,
               GROUP_CONCAT(DISTINCT mi.Name SEPARATOR ', ') as Items
        FROM `Order` o
        LEFT JOIN Order_Item oi ON o.OrderID = oi.OrderID
        LEFT JOIN Menu_Item mi ON oi.MenuItemID = mi.MenuItemID
        WHERE o.CustomerID = ?
        GROUP BY o.OrderID
        ORDER BY o.OrderDate DESC, o.OrderTime DESC
        LIMIT ?
    ");
    $stmt->bind_param("ii", $customer_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $orders;
}

// Get loyalty progress
function getLoyaltyProgress($conn, $customer_id) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) as order_count 
        FROM `Order` 
        WHERE CustomerID = ? AND TotalPrice >= 5.00 AND OrderStatus = 'Completed'
    ");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    $order_count = $data['order_count'] % 10; // Reset after every 10 orders
    return $order_count;
}

// Get detailed order items
function getOrderItems($conn, $order_id) {
    $stmt = $conn->prepare("
        SELECT oi.Quantity, oi.Subtotal, mi.Name, mi.Price
        FROM Order_Item oi
        JOIN Menu_Item mi ON oi.MenuItemID = mi.MenuItemID
        WHERE oi.OrderID = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $items;
}
?>
