<?php
require_once __DIR__ . '/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

// Check if ID is provided
if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'معرف الاستشارة مطلوب']);
    exit();
}

$id = intval($_POST['id']);

try {
    // Delete the consultation
    $stmt = $conn->prepare("DELETE FROM consultations WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'لم يتم العثور على الاستشارة']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء حذف الاستشارة']);
}
?> 