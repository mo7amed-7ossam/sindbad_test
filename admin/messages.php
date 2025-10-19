<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get all messages with proper error handling
try {
    $stmt = $conn->prepare("SELECT * FROM messages ORDER BY id DESC");
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get unread messages count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM messages WHERE opened = 0");
    $stmt->execute();
    $messages_count = $stmt->fetchColumn();
} catch(PDOException $e) {
    // Log error and show user-friendly message
    error_log("Database Error: " . $e->getMessage());
    $error_message = "حدث خطأ أثناء جلب البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
}

// Set page title
$page_title = 'الرسائل';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرسائل | لوحة تحكم سندباد</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .action-btn {
            background-color: #f8f9fa;
            color: #2c3e50;
            border: 1px solid #e9ecef;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
            margin-right: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            background-color: #e9ecef;
            color: #1a252f;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .action-btn i {
            font-size: 14px;
        }

        .table-actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-badge.unread {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .status-badge.read {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: #fff;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .close-modal:hover {
            color: #333;
        }

        .message-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            line-height: 1.6;
        }

        .unread-row {
            background-color: #f8f9fa;
        }

        /* Delete Confirmation Modal Styles */
        .delete-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .delete-modal.active {
            display: flex;
        }

        .delete-modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .delete-modal-title {
            margin-bottom: 20px;
            color: #dc3545;
        }

        .delete-modal-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .delete-modal-btn {
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .delete-modal-btn.cancel {
            background-color: #6c757d;
            color: white;
        }

        .delete-modal-btn.delete {
            background-color: #dc3545;
            color: white;
        }

        .delete-modal-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <?php include 'includes/header.php'; ?>

            <!-- Messages Table -->
            <section class="data-table">
                <div class="table-header">
                    <h2>قائمة الرسائل</h2>
                </div>
                <div class="table-content">
                    <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (empty($messages)): ?>
                    <div class="text-center">لا توجد رسائل</div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>رقم الهاتف</th>
                                <th>الرسالة</th>
                                <th>التاريخ</th>
                                <th>الحالة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $message): ?>
                            <tr class="<?php echo $message['opened'] ? '' : 'unread-row'; ?>" data-message-id="<?php echo $message['id']; ?>">
                                <td><?php echo htmlspecialchars($message['name']); ?></td>
                                <td dir="ltr" class="phone-number"><?php echo htmlspecialchars($message['phone']); ?></td>
                                <td>
                                    <?php 
                                    $message_text = htmlspecialchars($message['Message']);
                                    echo strlen($message_text) > 50 ? substr($message_text, 0, 50) . '...' : $message_text;
                                    ?>
                                </td>
                                <td><?php echo date('Y/m/d - H:i', strtotime($message['time_date'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $message['opened'] ? 'read' : 'unread'; ?>" data-message-id="<?php echo $message['id']; ?>">
                                        <?php echo $message['opened'] ? 'مقروءة' : 'غير مقروءة'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="?view=<?php echo $message['id']; ?>" class="action-btn view-btn" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a class="action-btn whatsapp-btn" title="تواصل واتساب" 
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $message['phone']); ?>" 
                                            target="_blank">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <button type="button" class="action-btn text-danger delete-btn" title="حذف" 
                                            data-id="<?php echo $message['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <?php
    // Handle message viewing
    if (isset($_GET['view'])) {
        $message_id = intval($_GET['view']);
        $stmt = $conn->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$message_id]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($message) {
            // Mark message as read
            $update_stmt = $conn->prepare("UPDATE messages SET opened = 1 WHERE id = ?");
            $update_stmt->execute([$message_id]);
    ?>
    <!-- Modal for full message -->
    <div class="modal active" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>تفاصيل الرسالة</h3>
                <a href="messages.php" class="close-modal">&times;</a>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 18px;">
                    <strong>الاسم:</strong> <span><?php echo htmlspecialchars($message['name']); ?></span>
                </div>
                <div style="margin-bottom: 18px;">
                    <strong>رقم الهاتف:</strong> <span dir="ltr"><?php echo htmlspecialchars($message['phone']); ?></span>
                </div>
                <div style="margin-bottom: 18px;">
                    <strong>الرسالة:</strong>
                    <div class="message-content"><?php echo htmlspecialchars($message['Message']); ?></div>
                </div>
                <div style="margin-bottom: 18px;">
                    <strong>الوقت والتاريخ:</strong> <span><?php echo date('Y/m/d - H:i', strtotime($message['time_date'])); ?></span>
                </div>
                <div>
                    <strong>الحالة:</strong> <span class="status-badge read">مقروءة</span>
                </div>
            </div>
        </div>
    </div>
    <?php
        }
    }

    // Handle message deletion
    if (isset($_GET['delete'])) {
        $message_id = intval($_GET['delete']);
        try {
            $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
            $stmt->execute([$message_id]);
            header("Location: messages.php");
            exit();
        } catch(PDOException $e) {
            error_log("Database Error: " . $e->getMessage());
            $error_message = "حدث خطأ أثناء حذف الرسالة";
        }
    }
    ?>

    <!-- Delete Confirmation Modal -->
    <div class="delete-modal" id="deleteModal">
        <div class="delete-modal-content">
            <h3 class="delete-modal-title">تأكيد الحذف</h3>
            <p>هل أنت متأكد من حذف هذه الرسالة؟</p>
            <div class="delete-modal-buttons">
                <button type="button" class="delete-modal-btn cancel" id="cancelDelete">إلغاء</button>
                <button type="button" class="delete-modal-btn delete" id="confirmDelete">حذف</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        let messageToDelete = null;
        let rowToDelete = null;

        // Show delete confirmation modal
        $('.delete-btn').on('click', function() {
            messageToDelete = $(this).data('id');
            rowToDelete = $(this).closest('tr');
            $('#deleteModal').addClass('active');
        });

        // Handle cancel button
        $('#cancelDelete').on('click', function() {
            $('#deleteModal').removeClass('active');
            messageToDelete = null;
            rowToDelete = null;
        });

        // Handle confirm delete button
        $('#confirmDelete').on('click', function() {
            if (messageToDelete && rowToDelete) {
                $.post('functions/delete_message.php', {
                    id: messageToDelete
                }, function(response) {
                    if (response.success) {
                        rowToDelete.fadeOut(300, function() {
                            $(this).remove();
                            if ($('tbody tr').length === 0) {
                                $('.table-content').html('<div class="text-center">لا توجد رسائل</div>');
                            }
                        });
                    } else {
                        alert(response.message || 'حدث خطأ');
                    }
                }, 'json').fail(function() {
                    alert('حدث خطأ');
                }).always(function() {
                    $('#deleteModal').removeClass('active');
                    messageToDelete = null;
                    rowToDelete = null;
                });
            }
        });

        // Close modal when clicking outside
        $(document).on('click', function(e) {
            if ($(e.target).closest('.delete-modal-content').length === 0 && 
                $(e.target).closest('.delete-btn').length === 0) {
                $('#deleteModal').removeClass('active');
                messageToDelete = null;
                rowToDelete = null;
            }
        });

        // Close modal when pressing ESC key
        $(document).keyup(function(e) {
            if (e.key === "Escape") {
                $('#deleteModal').removeClass('active');
                messageToDelete = null;
                rowToDelete = null;
            }
        });
    });
    </script>
</body>
</html> 