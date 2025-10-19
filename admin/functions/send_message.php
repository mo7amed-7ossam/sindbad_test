<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);
    $time_date = date('Y-m-d H:i:s');
    
    // التحقق من البيانات
    if (empty($name) || empty($phone) || empty($message)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'جميع الحقول مطلوبة'
        ]);
        exit;
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO messages (name, phone, Message, time_date, opened) VALUES (?, ?, ?, ?, 0)");
        $stmt->execute([$name, $phone, $message, $time_date]);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'تم إرسال رسالتك بنجاح'
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'حدث خطأ أثناء إرسال الرسالة'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'طريقة طلب غير صحيحة'
    ]);
}
?> 