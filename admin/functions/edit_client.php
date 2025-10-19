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
if (!isset($data['client_id']) || !isset($data['name']) || !isset($data['phone']) || !isset($data['state'])) {
    echo json_encode(['success' => false, 'message' => 'جميع الحقول مطلوبة']);
    exit();
}

// Sanitize input
$client_id = (int)$data['client_id'];
$name = filter_var($data['name'], FILTER_SANITIZE_STRING);
$phone = filter_var($data['phone'], FILTER_SANITIZE_STRING);
$state = filter_var($data['state'], FILTER_SANITIZE_STRING);

// Validate phone number format
if (!preg_match('/^[+]?[0-9\s-]{8,}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'صيغة رقم الهاتف غير صحيحة']);
    exit();
}

try {
    // Check if client exists
    $check_stmt = $conn->prepare("SELECT id FROM clients WHERE id = ?");
    $check_stmt->execute([$client_id]);
    if ($check_stmt->fetchColumn() == 0) {
        echo json_encode(['success' => false, 'message' => 'العميل غير موجود']);
        exit();
    }

    // Check if phone number already exists for another client
    $check_phone = $conn->prepare("SELECT id FROM clients WHERE phone = ? AND id != ?");
    $check_phone->execute([$phone, $client_id]);
    if ($check_phone->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => 'رقم الهاتف مسجل لعميل آخر']);
        exit();
    }

    // Update client
    $stmt = $conn->prepare("UPDATE clients SET name = ?, phone = ?, state = ? WHERE id = ?");
    $stmt->execute([$name, $phone, $state, $client_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات العميل بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'لم يتم إجراء أي تغييرات']);
    }
} catch(PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تحديث بيانات العميل: ' . $e->getMessage()]);
}
?> 