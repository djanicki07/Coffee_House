<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

header('Content-Type: application/json');

$is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $customer_id = $_SESSION['customer_id'];
    
    switch ($action) {
        case 'update_personal':
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            
            if (empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Email is required']);
                exit;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Invalid email format']);
                exit;
            }
            
            $stmt = $conn->prepare("UPDATE Customer SET Email = ?, PhoneNumber = ? WHERE CustomerID = ?");
            $stmt->bind_param("ssi", $email, $phone, $customer_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Personal information updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update information']);
            }
            $stmt->close();
            break;
            
        case 'change_password':
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                echo json_encode(['success' => false, 'message' => 'All password fields are required']);
                exit;
            }
            
            if ($new_password !== $confirm_password) {
                echo json_encode(['success' => false, 'message' => 'New passwords do not match']);
                exit;
            }
            
            if (strlen($new_password) < 6) {
                echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
                exit;
            }
            
            // Get current password hash
            $stmt = $conn->prepare("SELECT Password FROM Customer WHERE CustomerID = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            
            if (!password_verify($current_password, $user['Password'])) {
                echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
                exit;
            }
            
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE Customer SET Password = ? WHERE CustomerID = ?");
            $stmt->bind_param("si", $new_password_hash, $customer_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Password changed successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to change password']);
            }
            $stmt->close();
            break;
            
        case 'update_preferences':
            $email_notif = isset($_POST['email_notifications']) ? 1 : 0;
            $sms_notif = isset($_POST['sms_notifications']) ? 1 : 0;
            $marketing = isset($_POST['marketing']) ? 1 : 0;
            
            // Store in session for now (could add to database later)
            $_SESSION['preferences'] = [
                'email_notifications' => $email_notif,
                'sms_notifications' => $sms_notif,
                'marketing' => $marketing
            ];
            
            echo json_encode(['success' => true, 'message' => 'Preferences saved successfully!']);
            break;
            
        case 'upload_profile_picture':
            if (!isset($_FILES['profile_picture'])) {
                echo json_encode(['success' => false, 'message' => 'No file uploaded']);
                exit;
            }
            
            $file = $_FILES['profile_picture'];
            
            // Check for upload errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error_message = 'Upload failed';
                switch ($file['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error_message = 'File is too large';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $error_message = 'File was only partially uploaded';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $error_message = 'No file was uploaded';
                        break;
                }
                echo json_encode(['success' => false, 'message' => $error_message]);
                exit;
            }
            
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowed_types)) {
                echo json_encode(['success' => false, 'message' => 'Only JPG, PNG, and WEBP images are allowed']);
                exit;
            }
            
            if ($file['size'] > $max_size) {
                echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB']);
                exit;
            }
            
            $upload_dir = 'uploads/profiles/';
            if (!file_exists($upload_dir)) {
                if (!mkdir($upload_dir, 0777, true)) {
                    echo json_encode(['success' => false, 'message' => 'Failed to create upload directory']);
                    exit;
                }
            }
            
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $customer_id . '_' . time() . '.' . $extension;
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Check if ProfilePicture column exists
                $check_column = $conn->query("SHOW COLUMNS FROM Customer LIKE 'ProfilePicture'");
                if ($check_column->num_rows > 0) {
                    // Update database with profile picture path
                    $stmt = $conn->prepare("UPDATE Customer SET ProfilePicture = ? WHERE CustomerID = ?");
                    $stmt->bind_param("si", $filename, $customer_id);
                    if ($stmt->execute()) {
                        echo json_encode(['success' => true, 'message' => 'Profile picture uploaded successfully!', 'filename' => $filename]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to update database: ' . $conn->error]);
                    }
                    $stmt->close();
                } else {
                    // Column doesn't exist, just return success with file saved
                    echo json_encode(['success' => true, 'message' => 'Profile picture uploaded successfully!', 'filename' => $filename]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload file. Check directory permissions.']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
