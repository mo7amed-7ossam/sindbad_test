<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get statistics
$clients_count = $conn->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$consultations_count = $conn->query("SELECT COUNT(*) FROM consultations")->fetchColumn();
$messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();

// Get recent consultations
$recent_consultations = $conn->query("SELECT * FROM consultations ORDER BY id DESC LIMIT 7")->fetchAll(PDO::FETCH_ASSOC);

// Set page title
$page_title = 'لوحة التحكم';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم سندباد | Sindbad Dashboard</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <?php include 'includes/header.php'; ?>

            <!-- Dashboard Stats -->
            <div class="dashboard-stats">
                <div class="stat-card clients">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>إجمالي العملاء</h3>
                        <p><?php echo $clients_count; ?></p>
                    </div>
                </div>
                <div class="stat-card consultations">
                    <div class="stat-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-info">
                        <h3>طلبات الاستشارات</h3>
                        <p><?php echo $consultations_count; ?></p>
                    </div>
                </div>
                <div class="stat-card messages">
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3>الرسائل الجديدة</h3>
                        <p><?php echo $messages_count; ?></p>
                    </div>
                </div>
            </div>

            <!-- Recent Consultations -->
            <div class="data-table">
                <div class="table-header">
                    <h2>آخر طلبات الاستشارات</h2>
                </div>
                <div class="table-content">
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم الكامل</th>
                                <th>رقم الهاتف</th>
                                <th>الولاية</th>
                                <th>الفرع</th>
                                <th>الميزانية المتوقعة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_consultations as $consultation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($consultation['name']); ?></td>
                                <td dir="ltr" class="phone-number"><?php echo htmlspecialchars($consultation['phone']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['state']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['branch']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['Budget']); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="action-btn whatsapp-btn" title="تواصل واتساب" href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $consultation['phone']); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                                        <button class="action-btn text-danger" title="حذف" onclick="deleteConsultation(<?php echo $consultation['id']; ?>)"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="js/admin.js"></script>
    <script>
    function deleteConsultation(id) {
        if (confirm('هل أنت متأكد من حذف هذه الاستشارة؟')) {
            fetch('functions/delete_consultation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'حدث خطأ أثناء حذف الاستشارة');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء حذف الاستشارة');
            });
        }
    }
    </script>
</body>
</html> 