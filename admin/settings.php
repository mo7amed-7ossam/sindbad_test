<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get admin info
$admin_id = $_SESSION['admin_id'];
$admin_query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$admin_query->execute([$admin_id]);
$admin = $admin_query->fetch(PDO::FETCH_ASSOC);

// Get unread messages count
$messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();

// Set page title
$page_title = 'الإعدادات';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات | لوحة تحكم سندباد</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .settings-section {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
            margin: 20px;
        }
        .settings-header {
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .settings-header h2 {
            color: #333;
            font-size: 1.5rem;
            margin: 0;
        }
        .settings-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .form-actions {
            margin-top: 30px;
            text-align: left;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }
        .btn-primary:hover {
            background-color: #45a049;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 4px;
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }
        .notification.show {
            opacity: 1;
            transform: translateY(0);
        }
        .notification.success {
            background-color: #4CAF50;
        }
        .notification.error {
            background-color: #f44336;
        }
        .notification i {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <?php include 'includes/header.php'; ?>

            <!-- Settings Section -->
            <section class="settings-section">
                <div class="settings-header">
                    <h2>إعدادات الحساب</h2>
                </div>
                <div class="settings-content">
                    <!-- Verification Form -->
                    <form class="settings-form" id="verificationForm">
                        <div class="form-group">
                            <label for="currentUsername">اسم المستخدم الحالي</label>
                            <input type="text" id="currentUsername" name="currentUsername" required>
                        </div>
                        <div class="form-group">
                            <label for="currentPassword">كلمة المرور الحالية</label>
                            <input type="password" id="currentPassword" name="currentPassword" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">تحقق</button>
                        </div>
                    </form>

                    <!-- Update Form (Hidden by default) -->
                    <form class="settings-form" id="updateForm" style="display: none;">
                        <div class="form-group">
                            <label for="newUsername">اسم المستخدم الجديد</label>
                            <input type="text" id="newUsername" name="newUsername" required>
                        </div>
                        <div class="form-group">
                            <label for="newPassword">كلمة المرور الجديدة</label>
                            <input type="password" id="newPassword" name="newPassword">
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" id="confirmPassword" name="confirmPassword">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="js/admin.js"></script>
    <script>
    // Handle verification form submission
    document.getElementById('verificationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('functions/verify_credentials.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show update form and hide verification form
                document.getElementById('verificationForm').style.display = 'none';
                document.getElementById('updateForm').style.display = 'block';
                showNotification('success', 'تم التحقق بنجاح');
            } else {
                showNotification('error', data.message || 'فشل التحقق');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'حدث خطأ أثناء التحقق');
        });
    });

    // Handle update form submission
    document.getElementById('updateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('functions/update_settings.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('success', 'تم تحديث الإعدادات بنجاح');
                // Reset forms and show verification form again
                document.getElementById('verificationForm').reset();
                document.getElementById('updateForm').reset();
                document.getElementById('verificationForm').style.display = 'block';
                document.getElementById('updateForm').style.display = 'none';
            } else {
                showNotification('error', data.message || 'حدث خطأ أثناء تحديث الإعدادات');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'حدث خطأ أثناء تحديث الإعدادات');
        });
    });

    function showNotification(type, message) {
        // Remove any existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        // Create new notification
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // Hide and remove notification
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    </script>
</body>
</html> 