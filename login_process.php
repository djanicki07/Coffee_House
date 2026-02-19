<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// Get and sanitize form data
$email = sanitizeInput($_POST['email']);
$password = $_POST['password'];

// Validate input
if (empty($email) || empty($password)) {
    setFlashMessage('Please fill in all fields.', 'danger');
    header('Location: login.php');
    exit();
}

if (!isValidEmail($email)) {
    setFlashMessage('Invalid email format.', 'danger');
    header('Location: login.php');
    exit();
}

// Check credentials
$stmt = $conn->prepare("SELECT CustomerID, Username, Password FROM Customer WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('Invalid email or password.', 'danger');
    header('Location: login.php');
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

// Verifies user password
if (!verifyPassword($password, $user['Password'])) {
    setFlashMessage('Invalid email or password.', 'danger');
    header('Location: login.php');
    exit();
}

// Sets the session variables
$_SESSION['customer_id'] = $user['CustomerID'];
$_SESSION['username'] = $user['Username'];
$_SESSION['logged_in'] = true;

setFlashMessage('Welcome back, ' . htmlspecialchars($user['Username']) . '!', 'success');
header('Location: dashboard.php');
exit();
?>
