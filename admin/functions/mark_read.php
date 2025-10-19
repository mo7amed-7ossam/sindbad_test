<?php
require_once 'config.php';

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// التحقق من وجود معرف الرسالة
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
    exit;
}

$message_id = intval($_POST['id']);

try {
    // التحقق من وجود الرسالة
    $check_stmt = $conn->prepare("SELECT id FROM messages WHERE id = ?");
    $check_stmt->execute([$message_id]);
    
    if ($check_stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Message not found']);
        exit;
    }

    // تحديث حالة الرسالة
    $update_stmt = $conn->prepare("UPDATE messages SET opened = 1 WHERE id = ?");
    $result = $update_stmt->execute([$message_id]);

    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update message status']);
    }
} catch(PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?> 