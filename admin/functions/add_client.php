<?php
require_once 'config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['name']) || !isset($data['phone']) || !isset($data['state'])) {
    echo json_encode(['success' => false, 'message' => 'جميع الحقول مطلوبة']);
    exit();
}

// Sanitize input
$name = filter_var($data['name'], FILTER_SANITIZE_STRING);
$phone = filter_var($data['phone'], FILTER_SANITIZE_STRING);
$state = filter_var($data['state'], FILTER_SANITIZE_STRING);

// Validate phone number format
if (!preg_match('/^[+]?[0-9\s-]{8,}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'صيغة رقم الهاتف غير صحيحة']);
    exit();
}

try {
    // Check if phone number already exists
    $check_stmt = $conn->prepare("SELECT COUNT(*) FROM clients WHERE phone = ?");
    $check_stmt->execute([$phone]);
    if ($check_stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'رقم الهاتف مسجل مسبقاً']);
        exit();
    }

    // Insert new client
    $stmt = $conn->prepare("INSERT INTO clients (name, phone, state) VALUES (?, ?, ?)");
    $stmt->execute([$name, $phone, $state]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'تم إضافة العميل بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في إضافة العميل']);
    }
} catch(PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء إضافة العميل: ' . $e->getMessage()]);
}
?> 