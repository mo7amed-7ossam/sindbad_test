<?php
require_once 'config.php';

header('Content-Type: application/json');

// Function to format phone number
function formatPhoneNumber($phone) {
    // Remove any spaces or special characters
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // If number starts with 968, return as is with +
    // if (substr($phone, 0, 3) === '968') {
    //     return '+' . $phone;
    // }
    
    // // If number starts with 0, remove it
    // if (substr($phone, 0, 1) === '0') {
    //     $phone = substr($phone, 1);
    // }
    
    // // Add Oman country code if not present
    // if (substr($phone, 0, 3) !== '968') {
    //     $phone = '968' . $phone;
    // }
    
    return  $phone;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = formatPhoneNumber($_POST['phone'] ?? '');
    $state = $_POST['state'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $budget = $_POST['Budget'] ?? '';

    if (empty($name) || empty($phone) || empty($state) || empty($branch) || empty($budget)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'جميع الحقول مطلوبة'
        ]);
        exit;
    }

    try {
        // Start transaction
        $conn->beginTransaction();

        // First, check if client exists
        $stmt = $conn->prepare("SELECT id FROM clients WHERE phone = ?");
        $stmt->execute([$phone]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$client) {
            // Insert new client
            $stmt = $conn->prepare("INSERT INTO clients (name, phone, state) VALUES (?, ?, ?)");
            $stmt->execute([$name, $phone, $state]);
        }

        // Insert consultation request
        $stmt = $conn->prepare("INSERT INTO consultations (name, phone, state, branch, Budget) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $state, $branch, $budget]);

        // Commit transaction
        $conn->commit();

        echo json_encode([
            'status' => 'success',
            'message' => 'تم إرسال طلب الاستشارة بنجاح'
        ]);

    } catch (PDOException $e) {
        // Rollback transaction on error
        $conn->rollBack();
        
        echo json_encode([
            'status' => 'error',
            'message' => 'حدث خطأ أثناء حفظ البيانات'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'طريقة طلب غير صحيحة'
    ]);
}
?> 