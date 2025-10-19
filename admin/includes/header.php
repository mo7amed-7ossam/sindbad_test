<?php
// Get unread messages count if not already set
if (!isset($messages_count)) {
    $messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();
}

// Get admin info
$admin_id = $_SESSION['admin_id'];
$admin_query = $conn->prepare("SELECT user_name FROM admins WHERE id = ?");
$admin_query->execute([$admin_id]);
$admin = $admin_query->fetch(PDO::FETCH_ASSOC);
?>
<!-- Header -->
<header class="content-header">
    <div class="header-title">
        <h1><?php echo $page_title ?? 'لوحة التحكم'; ?></h1>
    </div>
    <div class="header-actions">
        <div class="notifications">
            <i class="fas fa-bell"></i>
            <?php if ($messages_count > 0): ?>
            <span class="badge"><?php echo $messages_count; ?></span>
            <?php endif; ?>
            <div class="notifications-dropdown">
                <div class="notifications-header">
                    <h3>الإشعارات</h3>
                    <?php if ($messages_count > 0): ?>
                    <button class="mark-all-read" onclick="markAllAsRead()">تعيين الكل كمقروء</button>
                    <?php endif; ?>
                </div>
                <div class="notifications-list">
                    <?php
                    $notifications = $conn->query("SELECT * FROM messages WHERE opened = 0 ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
                    if (empty($notifications)) {
                        echo '<div class="no-notifications">لا توجد إشعارات جديدة</div>';
                    } else {
                        foreach ($notifications as $notification) {
                            // تحديد نوع الإشعار والرابط المناسب
                            $link = '';
                            if (strpos($notification['Message'], 'استشارة') !== false) {
                                $link = 'consultations.php';
                            } else {
                                $link = 'messages.php';
                            }
                            
                            echo '<div class="notification-item unread" data-id="' . $notification['id'] . '">
                                <div class="notification-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="notification-content">
                                    <p>رسالة جديدة من ' . htmlspecialchars($notification['name']) . '</p>
                                    <span class="notification-time">' . $notification['time_date'] . '</span>
                                </div>
                                <a href="' . $link . '" class="view-link">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="mark-read" onclick="markAsRead(' . $notification['id'] . ')">
                                    <i class="fas fa-check"></i>
                                </button>
                            </div>';
                        }
                    }
                    ?>
                </div>
                <div class="notifications-footer">
                    <a href="messages.php">عرض كل الإشعارات</a>
                </div>
            </div>
        </div>
        <div class="user-menu">
            <i class="fas fa-user"></i>
            <span class="username">  <?php echo htmlspecialchars($admin['user_name']); ?></span>
            <div class="user-dropdown">
                <div class="user-info">
                    <div class="user-details">
                        <h3><?php echo htmlspecialchars($admin['user_name']); ?></h3>
                    </div>
                </div>
                <div class="dropdown-menu">
                    <a href="" class="menu-item">
                        <i class="fas fa-user"></i>
                        <span>الملف الشخصي</span>
                    </a>
                    <a href="settings.php" class="menu-item">
                        <i class="fas fa-cog"></i>
                        <span>الإعدادات</span>
                    </a>
                    <div class="menu-divider"></div>
                    <a href="functions/logout.php" class="menu-item text-danger">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>تسجيل الخروج</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
.content-header {
    background: #fff;
    padding: 15px 25px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-title h1 {
    margin: 0;
    font-size: 24px;
    color: #2c3e50;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* Notifications Styles */
.notifications {
    position: relative;
    cursor: pointer;
}

.notifications i {
    font-size: 20px;
    color: #4BA3B3;
}

.badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #e74c3c;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
}

.notifications-dropdown {
    position: absolute;
    top: 100%;
    width: 320px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 10px;
    display: none;
    z-index: 1000;
}

.notifications:hover .notifications-dropdown {
    display: block;
}

.notifications-header {
    padding: 15px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notifications-header h3 {
    margin: 0;
    font-size: 16px;
}

.mark-all-read {
    background: none;
    border: none;
    /* color: #3498db; */
    cursor: pointer;
    font-size: 14px;
}

.notifications-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    padding: 12px 15px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-icon {
    width: 40px;
    height: 40px;
    background: #e3f2fd;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notification-icon i {
    color: #4BA3B3;
    font-size: 18px;
}

.notification-content {
    flex: 1;
}

.notification-content p {
    margin: 0 0 4px;
    color: #2c3e50;
}

.notification-time {
    font-size: 12px;
    color: #7f8c8d;
}

.view-link, .mark-read {
    background: none;
    border: none;
    padding: 5px;
    cursor: pointer;
    color: #7f8c8d;
}

.view-link:hover {
    color: #3498db;
}

.mark-read:hover {
    color: #27ae60;
}

.notifications-footer {
    padding: 12px 15px;
    text-align: center;
    border-top: 1px solid #e0e0e0;
}

.notifications-footer a {
    color: #3498db;
    text-decoration: none;
}

/* User Menu Styles */
.user-menu {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 15px;
    border-radius: 6px;
    transition: background-color 0.3s;
}

.user-menu:hover {
    background-color: #f8f9fa;
}

.username {
    color: #4BA3B3;
    font-size: 14px;
    font-weight: 500;
}

.user-dropdown {
    position: absolute;
    top: 100%;
    width: 280px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-top: 10px;
    display: none;
    z-index: 1000;
}

.user-menu:hover .user-dropdown {
    display: block;
}

.user-info {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.user-details h3 {
    margin: 0;
    font-size: 16px;
    color: #2c3e50;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #2c3e50;
    text-decoration: none;
}

.menu-item:hover {
    background: #f8f9fa;
}

.menu-item i {
    width: 20px;
    text-align: center;
    color: #7f8c8d;
}

.menu-divider {
    height: 1px;
    background: #e0e0e0;
    margin: 5px 0;
}

.menu-item.text-danger {
    color: #e74c3c;
}

.menu-item.text-danger i {
    color: #e74c3c;
}
</style>

<script>
// Mark single notification as read
function markAsRead(messageId) {
    fetch('functions/mark_read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'message_id=' + messageId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notification = document.querySelector(`.notification-item[data-id="${messageId}"]`);
            if (notification) {
                notification.classList.remove('unread');
                notification.querySelector('.mark-read').style.display = 'none';
                updateNotificationCount();
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// Mark all notifications as read
function markAllAsRead() {
    fetch('functions/mark_all_read.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.notification-item.unread').forEach(item => {
                item.classList.remove('unread');
                item.querySelector('.mark-read').style.display = 'none';
            });
            document.querySelector('.mark-all-read').style.display = 'none';
            updateNotificationCount();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update notification count
function updateNotificationCount() {
    fetch('functions/get_notification_count.php')
    .then(response => response.json())
    .then(data => {
        const badge = document.querySelector('.notifications .badge');
        if (data.count > 0) {
            if (badge) {
                badge.textContent = data.count;
            } else {
                const newBadge = document.createElement('span');
                newBadge.className = 'badge';
                newBadge.textContent = data.count;
                document.querySelector('.notifications i').after(newBadge);
            }
        } else {
            if (badge) badge.remove();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update notifications every 30 seconds
setInterval(updateNotificationCount, 30000);
</script> 