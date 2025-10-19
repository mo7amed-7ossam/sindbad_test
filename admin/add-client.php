<?php
require_once 'functions/config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get unread messages count
$messages_count = $conn->query("SELECT COUNT(*) FROM messages WHERE opened = 0")->fetchColumn();

// Set page title
$page_title = 'إضافة عميل جديد';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة عميل جديد | لوحة تحكم سندباد</title>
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

            <!-- Add Client Form -->
            <section class="add-client-section">
                <div class="section-header">
                    <h2>إضافة عميل جديد</h2>
                </div>
                <div class="form-container">
                    <form id="addClientForm" class="add-client-form">
                        <div class="form-group">
                            <label for="name">الاسم الكامل</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" id="phone" name="phone" required dir="ltr">
                        </div>
                        <div class="form-group">
                            <label for="state">الولاية</label>
                            <select id="state" name="state" required>
                                <option value="">اختر الولاية</option>
                                <optgroup label="محافظة مسقط">
                                    <option value="مسقط">مسقط</option>
                                    <option value="مطرح">مطرح</option>
                                    <option value="بوشر">بوشر</option>
                                    <option value="السيب">السيب</option>
                                    <option value="العامرات">العامرات</option>
                                    <option value="قريات">قريات</option>
                                </optgroup>
                                <optgroup label="محافظة ظفار">
                                    <option value="صلالة">صلالة</option>
                                    <option value="طاقة">طاقة</option>
                                    <option value="مرباط">مرباط</option>
                                    <option value="رخيوت">رخيوت</option>
                                    <option value="ثادق">ثادق</option>
                                    <option value="مقشن">مقشن</option>
                                    <option value="شليم وجزر الحلانيات">شليم وجزر الحلانيات</option>
                                </optgroup>
                                <optgroup label="محافظة مسندم">
                                    <option value="خصب">خصب</option>
                                    <option value="بخا">بخا</option>
                                    <option value="دبا البيعة">دبا البيعة</option>
                                    <option value="مدحاء">مدحاء</option>
                                </optgroup>
                                <optgroup label="محافظة البريمي">
                                    <option value="البريمي">البريمي</option>
                                    <option value="المحرمة">المحرمة</option>
                                    <option value="السنينة">السنينة</option>
                                </optgroup>
                                <optgroup label="محافظة الظاهرة">
                                    <option value="بهلاء">بهلاء</option>
                                    <option value="الرستاق">الرستاق</option>
                                    <option value="العوابي">العوابي</option>
                                    <option value="نخل">نخل</option>
                                    <option value="وادي المعاول">وادي المعاول</option>
                                    <option value="العبري">العبري</option>
                                    <option value="ينقل">ينقل</option>
                                </optgroup>
                                <optgroup label="محافظة الداخلية">
                                    <option value="نزوى">نزوى</option>
                                    <option value="سمائل">سمائل</option>
                                    <option value="بدبد">بدبد</option>
                                    <option value="المنزف">المنزف</option>
                                    <option value="الحمراء">الحمراء</option>
                                    <option value="آدم">آدم</option>
                                    <option value="منح">منح</option>
                                    <option value="بهلاء">بهلاء</option>
                                </optgroup>
                                <optgroup label="محافظة شمال الباطنة">
                                    <option value="صحار">صحار</option>
                                    <option value="شناص">شناص</option>
                                    <option value="لوى">لوى</option>
                                    <option value="صحم">صحم</option>
                                    <option value="الخابورة">الخابورة</option>
                                    <option value="السويق">السويق</option>
                                </optgroup>
                                <optgroup label="محافظة جنوب الباطنة">
                                    <option value="الرستاق">الرستاق</option>
                                    <option value="العوابي">العوابي</option>
                                    <option value="نخل">نخل</option>
                                    <option value="وادي المعاول">وادي المعاول</option>
                                    <option value="المصنعة">المصنعة</option>
                                    <option value="بركاء">بركاء</option>
                                </optgroup>
                                <optgroup label="محافظة شمال الشرقية">
                                    <option value="إبراء">إبراء</option>
                                    <option value="المضيبي">المضيبي</option>
                                    <option value="بدية">بدية</option>
                                    <option value="القابل">القابل</option>
                                    <option value="وادي بني خالد">وادي بني خالد</option>
                                    <option value="دماء والطائيين">دماء والطائيين</option>
                                </optgroup>
                                <optgroup label="محافظة جنوب الشرقية">
                                    <option value="صور">صور</option>
                                    <option value="الكامل والوافي">الكامل والوافي</option>
                                    <option value="جعلان بني بو علي">جعلان بني بو علي</option>
                                    <option value="جعلان بني بو حسن">جعلان بني بو حسن</option>
                                    <option value="مصيرة">مصيرة</option>
                                </optgroup>
                                <optgroup label="محافظة الوسطى">
                                    <option value="هيما">هيما</option>
                                    <option value="محوت">محوت</option>
                                    <option value="الدقم">الدقم</option>
                                    <option value="الجازر">الجازر</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">إضافة العميل</button>
                            <a href="clients.php" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </div>

    <script src="js/admin.js"></script>
    <script>
    document.getElementById('addClientForm').addEventListener('submit', function(e) {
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
        submitButton.textContent = 'جاري الإضافة...';
        
        fetch('functions/add_client.php', {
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
                alert(data.message || 'تم إضافة العميل بنجاح');
                window.location.href = 'clients.php';
            } else {
                alert(data.message || 'حدث خطأ أثناء إضافة العميل');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ أثناء إضافة العميل. يرجى المحاولة مرة أخرى.');
        })
        .finally(() => {
            // Re-enable submit button
            submitButton.disabled = false;
            submitButton.textContent = 'إضافة العميل';
        });
    });
    </script>
</body>
</html> 