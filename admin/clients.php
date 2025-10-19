<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get all clients
$clients = $conn->query("SELECT * FROM clients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get unread messages count
$messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();

// Set page title
$page_title = 'العملاء';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>العملاء | لوحة تحكم سندباد</title>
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

            <!-- Clients Table -->
            <section class="data-table">
                <div class="table-header">
                    <h2>قائمة العملاء</h2>
                    <a href="add-client.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        <span>إضافة عميل جديد</span>
                    </a>
                </div>
                <div class="table-content">
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم الكامل</th>
                                <th>رقم الهاتف</th>
                                <th>الولاية</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($client['name']); ?></td>
                                <td dir="ltr" class="phone-number"><?php echo htmlspecialchars($client['phone']); ?></td>
                                <td><?php echo htmlspecialchars($client['state']); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="edit-client.php?id=<?php echo $client['id']; ?>" class="action-btn" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a class="action-btn whatsapp-btn" title="تواصل واتساب" href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $client['phone']); ?>" target="_blank">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <button class="action-btn text-danger" title="حذف" onclick="deleteClient(<?php echo $client['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="js/admin.js"></script>
    <script>
    function deleteClient(clientId) {
        if (confirm('هل أنت متأكد من حذف هذا العميل؟')) {
            fetch('functions/delete_client.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ client_id: clientId })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert(data.message || 'تم حذف العميل بنجاح');
                    window.location.reload();
                } else {
                    alert(data.message || 'حدث خطأ أثناء حذف العميل');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء حذف العميل. يرجى المحاولة مرة أخرى.');
            });
        }
    }
    </script>
</body>
</html> 