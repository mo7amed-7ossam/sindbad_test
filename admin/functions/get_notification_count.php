<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit();
}

try {
    $count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();
    echo json_encode(['success' => true, 'count' => $count]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء جلب عدد الإشعارات']);
} 