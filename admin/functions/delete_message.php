<?php
require_once 'config.php';
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type to JSON
header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    die(json_encode(['success' => false, 'message' => 'غير مصرح']));
}

// Log received data
error_log("Received POST data: " . print_r($_POST, true));

// Check if message ID is provided
if (!isset($_POST['id'])) {
    die(json_encode(['success' => false, 'message' => 'معرف الرسالة مطلوب']));
}

$id = intval($_POST['id']);
error_log("Attempting to delete message ID: " . $id);

try {
    // First check if message exists
    $check_stmt = $conn->prepare("SELECT id FROM messages WHERE id = ?");
    $check_stmt->execute([$id]);
    
    if (!$check_stmt->fetch()) {
        error_log("Message not found with ID: " . $id);
        echo json_encode(['success' => false, 'message' => 'الرسالة غير موجودة']);
        exit();
    }

    // Delete the message
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($result) {
        error_log("Successfully deleted message ID: " . $id);
        echo json_encode(['success' => true]);
    } else {
        error_log("Failed to delete message ID: " . $id);
        echo json_encode(['success' => false, 'message' => 'فشل الحذف']);
    }
} catch(PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات']);
} 