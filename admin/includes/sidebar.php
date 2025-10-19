<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="imgs/logo.svg" alt="Sindbad Logo" class="logo">
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <a href="index.php">
                    <i class="fas fa-home"></i>
                    <span>الرئيسية</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'clients.php' ? 'active' : ''; ?>">
                <a href="clients.php">
                    <i class="fas fa-users"></i>
                    <span>العملاء</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'consultations.php' ? 'active' : ''; ?>">
                <a href="consultations.php">
                    <i class="fas fa-comments"></i>
                    <span>الاستشارات</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'messages.php' ? 'active' : ''; ?>">
                <a href="messages.php">
                    <i class="fas fa-envelope"></i>
                    <span>الرسائل</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <a href="settings.php">
                    <i class="fas fa-cog"></i>
                    <span>الإعدادات</span>
                </a>
            </li>
        </ul>
    </nav>
</aside> 