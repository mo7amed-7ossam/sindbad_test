<?php
require_once 'config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

// Validate required fields
if (empty($_POST['currentUsername']) || empty($_POST['currentPassword'])) {
    echo json_encode(['success' => false, 'message' => 'جميع الحقول المطلوبة يجب ملؤها']);
    exit();
}

$admin_id = $_SESSION['admin_id'];
$username = trim($_POST['currentUsername']);
$password = $_POST['currentPassword'];

try {
    // Verify credentials
    $stmt = $conn->prepare("SELECT * FROM admins WHERE id = ? AND user_name = ?");
    $stmt->execute([$admin_id, $username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($password, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'اسم المستخدم أو كلمة المرور غير صحيحة']);
        exit();
    }

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء التحقق من البيانات']);
} 