<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get client ID from URL
$client_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$client_id) {
    header("Location: clients.php");
    exit();
}

// Get client data
try {
    $stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$client_id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$client) {
        header("Location: clients.php");
        exit();
    }
} catch(PDOException $e) {
    header("Location: clients.php");
    exit();
}

// Get unread messages count
$messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();

// Set page title
$page_title = 'تعديل بيانات العميل';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات العميل | لوحة تحكم سندباد</title>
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

            <!-- Edit Client Form -->
            <section class="edit-client-section">
                <div class="section-header">
                    <h2>تعديل بيانات العميل</h2>
                </div>
                <div class="form-container">
                    <form id="editClientForm" class="edit-client-form">
                        <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">
                        <div class="form-group">
                            <label for="name">الاسم الكامل</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($client['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($client['phone']); ?>" required dir="ltr">
                        </div>
                        <div class="form-group">
                            <label for="state">الولاية</label>
                            <select id="state" name="state" required>
                                <option value="">اختر الولاية</option>
                                <optgroup label="محافظة مسقط">
                                    <option value="مسقط" <?php echo $client['state'] == 'مسقط' ? 'selected' : ''; ?>>مسقط</option>
                                    <option value="مطرح" <?php echo $client['state'] == 'مطرح' ? 'selected' : ''; ?>>مطرح</option>
                                    <option value="بوشر" <?php echo $client['state'] == 'بوشر' ? 'selected' : ''; ?>>بوشر</option>
                                    <option value="السيب" <?php echo $client['state'] == 'السيب' ? 'selected' : ''; ?>>السيب</option>
                                    <option value="العامرات" <?php echo $client['state'] == 'العامرات' ? 'selected' : ''; ?>>العامرات</option>
                                    <option value="قريات" <?php echo $client['state'] == 'قريات' ? 'selected' : ''; ?>>قريات</option>
                                </optgroup>
                                <optgroup label="محافظة ظفار">
                                    <option value="صلالة" <?php echo $client['state'] == 'صلالة' ? 'selected' : ''; ?>>صلالة</option>
                                    <option value="طاقة" <?php echo $client['state'] == 'طاقة' ? 'selected' : ''; ?>>طاقة</option>
                                    <option value="مرباط" <?php echo $client['state'] == 'مرباط' ? 'selected' : ''; ?>>مرباط</option>
                                    <option value="رخيوت" <?php echo $client['state'] == 'رخيوت' ? 'selected' : ''; ?>>رخيوت</option>
                                    <option value="ثادق" <?php echo $client['state'] == 'ثادق' ? 'selected' : ''; ?>>ثادق</option>
                                    <option value="مقشن" <?php echo $client['state'] == 'مقشن' ? 'selected' : ''; ?>>مقشن</option>
                                    <option value="شليم وجزر الحلانيات" <?php echo $client['state'] == 'شليم وجزر الحلانيات' ? 'selected' : ''; ?>>شليم وجزر الحلانيات</option>
                                </optgroup>
                                <optgroup label="محافظة مسندم">
                                    <option value="خصب" <?php echo $client['state'] == 'خصب' ? 'selected' : ''; ?>>خصب</option>
                                    <option value="بخا" <?php echo $client['state'] == 'بخا' ? 'selected' : ''; ?>>بخا</option>
                                    <option value="دبا البيعة" <?php echo $client['state'] == 'دبا البيعة' ? 'selected' : ''; ?>>دبا البيعة</option>
                                    <option value="مدحاء" <?php echo $client['state'] == 'مدحاء' ? 'selected' : ''; ?>>مدحاء</option>
                                </optgroup>
                                <optgroup label="محافظة البريمي">
                                    <option value="البريمي" <?php echo $client['state'] == 'البريمي' ? 'selected' : ''; ?>>البريمي</option>
                                    <option value="المحرمة" <?php echo $client['state'] == 'المحرمة' ? 'selected' : ''; ?>>المحرمة</option>
                                    <option value="السنينة" <?php echo $client['state'] == 'السنينة' ? 'selected' : ''; ?>>السنينة</option>
                                </optgroup>
                                <optgroup label="محافظة الظاهرة">
                                    <option value="بهلاء" <?php echo $client['state'] == 'بهلاء' ? 'selected' : ''; ?>>بهلاء</option>
                                    <option value="الرستاق" <?php echo $client['state'] == 'الرستاق' ? 'selected' : ''; ?>>الرستاق</option>
                                    <option value="العوابي" <?php echo $client['state'] == 'العوابي' ? 'selected' : ''; ?>>العوابي</option>
                                    <option value="نخل" <?php echo $client['state'] == 'نخل' ? 'selected' : ''; ?>>نخل</option>
                                    <option value="وادي المعاول" <?php echo $client['state'] == 'وادي المعاول' ? 'selected' : ''; ?>>وادي المعاول</option>
                                    <option value="العبري" <?php echo $client['state'] == 'العبري' ? 'selected' : ''; ?>>العبري</option>
                                    <option value="ينقل" <?php echo $client['state'] == 'ينقل' ? 'selected' : ''; ?>>ينقل</option>
                                </optgroup>
                                <optgroup label="محافظة الداخلية">
                                    <option value="نزوى" <?php echo $client['state'] == 'نزوى' ? 'selected' : ''; ?>>نزوى</option>
                                    <option value="سمائل" <?php echo $client['state'] == 'سمائل' ? 'selected' : ''; ?>>سمائل</option>
                                    <option value="بدبد" <?php echo $client['state'] == 'بدبد' ? 'selected' : ''; ?>>بدبد</option>
                                    <option value="المنزف" <?php echo $client['state'] == 'المنزف' ? 'selected' : ''; ?>>المنزف</option>
                                    <option value="الحمراء" <?php echo $client['state'] == 'الحمراء' ? 'selected' : ''; ?>>الحمراء</option>
                                    <option value="آدم" <?php echo $client['state'] == 'آدم' ? 'selected' : ''; ?>>آدم</option>
                                    <option value="منح" <?php echo $client['state'] == 'منح' ? 'selected' : ''; ?>>منح</option>
                                </optgroup>
                                <optgroup label="محافظة شمال الباطنة">
                                    <option value="صحار" <?php echo $client['state'] == 'صحار' ? 'selected' : ''; ?>>صحار</option>
                                    <option value="شناص" <?php echo $client['state'] == 'شناص' ? 'selected' : ''; ?>>شناص</option>
                                    <option value="لوى" <?php echo $client['state'] == 'لوى' ? 'selected' : ''; ?>>لوى</option>
                                    <option value="صحم" <?php echo $client['state'] == 'صحم' ? 'selected' : ''; ?>>صحم</option>
                                    <option value="الخابورة" <?php echo $client['state'] == 'الخابورة' ? 'selected' : ''; ?>>الخابورة</option>
                                    <option value="السويق" <?php echo $client['state'] == 'السويق' ? 'selected' : ''; ?>>السويق</option>
                                </optgroup>
                                <optgroup label="محافظة جنوب الباطنة">
                                    <option value="الرستاق" <?php echo $client['state'] == 'الرستاق' ? 'selected' : ''; ?>>الرستاق</option>
                                    <option value="العوابي" <?php echo $client['state'] == 'العوابي' ? 'selected' : ''; ?>>العوابي</option>
                                    <option value="نخل" <?php echo $client['state'] == 'نخل' ? 'selected' : ''; ?>>نخل</option>
                                    <option value="وادي المعاول" <?php echo $client['state'] == 'وادي المعاول' ? 'selected' : ''; ?>>وادي المعاول</option>
                                    <option value="المصنعة" <?php echo $client['state'] == 'المصنعة' ? 'selected' : ''; ?>>المصنعة</option>
                                    <option value="بركاء" <?php echo $client['state'] == 'بركاء' ? 'selected' : ''; ?>>بركاء</option>
                                </optgroup>
                                <optgroup label="محافظة شمال الشرقية">
                                    <option value="إبراء" <?php echo $client['state'] == 'إبراء' ? 'selected' : ''; ?>>إبراء</option>
                                    <option value="المضيبي" <?php echo $client['state'] == 'المضيبي' ? 'selected' : ''; ?>>المضيبي</option>
                                    <option value="بدية" <?php echo $client['state'] == 'بدية' ? 'selected' : ''; ?>>بدية</option>
                                    <option value="القابل" <?php echo $client['state'] == 'القابل' ? 'selected' : ''; ?>>القابل</option>
                                    <option value="وادي بني خالد" <?php echo $client['state'] == 'وادي بني خالد' ? 'selected' : ''; ?>>وادي بني خالد</option>
                                    <option value="دماء والطائيين" <?php echo $client['state'] == 'دماء والطائيين' ? 'selected' : ''; ?>>دماء والطائيين</option>
                                </optgroup>
                                <optgroup label="محافظة جنوب الشرقية">
                                    <option value="صور" <?php echo $client['state'] == 'صور' ? 'selected' : ''; ?>>صور</option>
                                    <option value="الكامل والوافي" <?php echo $client['state'] == 'الكامل والوافي' ? 'selected' : ''; ?>>الكامل والوافي</option>
                                    <option value="جعلان بني بو علي" <?php echo $client['state'] == 'جعلان بني بو علي' ? 'selected' : ''; ?>>جعلان بني بو علي</option>
                                    <option value="جعلان بني بو حسن" <?php echo $client['state'] == 'جعلان بني بو حسن' ? 'selected' : ''; ?>>جعلان بني بو حسن</option>
                                    <option value="مصيرة" <?php echo $client['state'] == 'مصيرة' ? 'selected' : ''; ?>>مصيرة</option>
                                </optgroup>
                                <optgroup label="محافظة الوسطى">
                                    <option value="هيما" <?php echo $client['state'] == 'هيما' ? 'selected' : ''; ?>>هيما</option>
                                    <option value="محوت" <?php echo $client['state'] == 'محوت' ? 'selected' : ''; ?>>محوت</option>
                                    <option value="الدقم" <?php echo $client['state'] == 'الدقم' ? 'selected' : ''; ?>>الدقم</option>
                                    <option value="الجازر" <?php echo $client['state'] == 'الجازر' ? 'selected' : ''; ?>>الجازر</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                            <a href="clients.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="js/admin.js"></script>
    <script>
    document.getElementById('editClientForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        
        // Validate phone number format
        const phoneRegex = /^[+]?[0-9\s-]{8,}$/;
        if (!phoneRegex.test(data.phone)) {
            alert('صيغة رقم الهاتف غير صحيحة');
            return;
        }

        // Disable submit button
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.textContent = 'جاري الحفظ...';
        
        fetch('functions/edit_client.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message || 'تم تحديث بيانات العميل بنجاح');
                window.location.href = 'clients.php';
            } else {
                alert(data.message || 'حدث خطأ أثناء تحديث بيانات العميل');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء تحديث بيانات العميل. يرجى المحاولة مرة أخرى.');
        })
        .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = 'حفظ التغييرات';
        });
    });
    </script>
</body>
</html> 