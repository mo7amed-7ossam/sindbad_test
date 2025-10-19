<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("UPDATE messages SET opened = 1 WHERE opened = 0");
        $success = $stmt->execute();
        
        echo json_encode(['success' => $success]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تحديث الإشعارات']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'طلب غير صالح']);
} 