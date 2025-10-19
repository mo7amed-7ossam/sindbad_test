<?php
require_once 'config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

// Validate required fields
if (empty($_POST['newUsername'])) {
    echo json_encode(['success' => false, 'message' => 'اسم المستخدم الجديد مطلوب']);
    exit();
}

$admin_id = $_SESSION['admin_id'];
$new_username = trim($_POST['newUsername']);
$new_password = $_POST['newPassword'] ?? '';
$confirm_password = $_POST['confirmPassword'] ?? '';

try {
    // Check if new username already exists for other users
    $stmt = $conn->prepare("SELECT id FROM admins WHERE user_name = ? AND id != ?");
    $stmt->execute([$new_username, $admin_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'اسم المستخدم موجود بالفعل']);
        exit();
    }

    // Update admin info
    if ($new_password) {
        if ($new_password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'كلمات المرور غير متطابقة']);
            exit();
        }
        
        // Update both username and password
        $stmt = $conn->prepare("UPDATE admins SET user_name = ?, password = ? WHERE id = ?");
        $result = $stmt->execute([$new_username, password_hash($new_password, PASSWORD_DEFAULT), $admin_id]);
    } else {
        // Update only username
        $stmt = $conn->prepare("UPDATE admins SET user_name = ? WHERE id = ?");
        $result = $stmt->execute([$new_username, $admin_id]);
    }

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث البيانات بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل تحديث البيانات']);
    }
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تحديث البيانات']);
} 