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

// Validate client ID
if (!isset($data['client_id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف العميل مطلوب']);
    exit();
}

$client_id = (int)$data['client_id'];

try {
    // Check if client exists
    $check_stmt = $conn->prepare("SELECT id FROM clients WHERE id = ?");
    $check_stmt->execute([$client_id]);
    if ($check_stmt->fetchColumn() == 0) {
        echo json_encode(['success' => false, 'message' => 'العميل غير موجود']);
        exit();
    }

    // Delete client
    $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$client_id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'تم حذف العميل بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في حذف العميل']);
    }
} catch(PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حذف العميل: ' . $e->getMessage()]);
}
?> 