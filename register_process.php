<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

// Get and sanitize form data
$username = sanitizeInput($_POST['username']);
$email = sanitizeInput($_POST['email']);
$phone = sanitizeInput($_POST['phone']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validate input
if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
    setFlashMessage('Please fill in all fields.', 'danger');
    header('Location: register.php');
    exit();
}

// Validate email
if (!isValidEmail($email)) {
    setFlashMessage('Invalid email format.', 'danger');
    header('Location: register.php');
    exit();
}

// Validate username length
if (strlen($username) < 3 || strlen($username) > 50) {
    setFlashMessage('Username must be between 3 and 50 characters.', 'danger');
    header('Location: register.php');
    exit();
}

// Validate password length
if (strlen($password) < 6) {
    setFlashMessage('Password must be at least 6 characters long.', 'danger');
    header('Location: register.php');
    exit();
}

// Check if passwords match
if ($password !== $confirm_password) {
    setFlashMessage('Passwords do not match.', 'danger');
    header('Location: register.php');
    exit();
}

// Check if username already exists
$stmt = $conn->prepare("SELECT CustomerID FROM Customer WHERE Username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    setFlashMessage('Username already exists. Please choose another.', 'danger');
    $stmt->close();
    header('Location: register.php');
    exit();
}
$stmt->close();

// Check if email already exists
$stmt = $conn->prepare("SELECT CustomerID FROM Customer WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    setFlashMessage('Email already registered. Please use another email or login.', 'danger');
    $stmt->close();
    header('Location: register.php');
    exit();
}
$stmt->close();

// Hash the password
$hashed_password = hashPassword($password);

// Insert new customer
$stmt = $conn->prepare("INSERT INTO Customer (Username, Password, Email, PhoneNumber) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $hashed_password, $email, $phone);

if ($stmt->execute()) {
    setFlashMessage('Registration successful! Please login.', 'success');
    $stmt->close();
    header('Location: login.php');
    exit();
} else {
    setFlashMessage('Registration failed. Please try again.', 'danger');
    $stmt->close();
    header('Location: register.php');
    exit();
}
?>
