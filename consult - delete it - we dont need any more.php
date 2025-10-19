<?php
require_once 'admin/functions/config.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب استشارة - السندباد</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        *{
            font-family: 'Cairo', sans-serif  ;
        }
    </style>
</head>
<body>
    <!-- Header/Navbar -->
    <header>
        <nav class="navbar">
            <div class="container nav-flex">
                <a href="index.php" class="logo">
                    <img src="assets/imgs/logo.svg" alt="شعار السندباد" class="logo-img">
                </a>
                <button class="nav-toggle" aria-label="فتح القائمة">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-links">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="index.php#about">من نحن</a></li>
                    <li><a href="index.php#kitchen-models">تصاميمنا</a></li>
                    <li><a href="index.php#steps">كيف نعمل</a></li>
                    <li><a href="index.php#why-us">لماذا نحن</a></li>
                    <li><a href="index.php#contact">تواصل معنا</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="consult.php" class="btn btn-primary">أحجز موعدك الأن</a>
                </div>
            </div>
        </nav>
        <div class="nav-overlay"></div>
    </header>

    <!-- Consultation Form Section -->
    <section class="consultation-form">
        <div class="container">
            <div class="form-grid">
                <div class="form-content">
                    <h1>طلب استشارة مجانية</h1>
                    <p>نقدم لك استشارة مجانية من خبرائنا لتصميم مطبخك المثالي. املأ النموذج وسنتواصل معك في أقرب وقت.</p>
                    <div class="form-features">
                        <div class="feature">
                            <i class="fas fa-check-circle"></i>
                            <span>استشارة مجانية</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-clock"></i>
                            <span>رد سريع خلال 24 ساعة</span>
                        </div>
                    </div>
                </div>
                <div class="form-container">
                    <div id="form-status"></div>
                    <form id="consultationForm">
                        <div class="form-step active" data-step="1">
                            <div class="form-group">
                                <label for="name">الاسم</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" required>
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
                                    <optgroup label="محافظة شمال الباطنة">
                                        <option value="صحار">صحار</option>
                                        <option value="لوى">لوى</option>
                                        <option value="شناص">شناص</option>
                                        <option value="الخابورة">الخابورة</option>
                                        <option value="السويق">السويق</option>
                                        <option value="العوابي">العوابي</option>
                                    </optgroup>
                                    <optgroup label="محافظة جنوب الباطنة">
                                        <option value="نخل">نخل</option>
                                        <option value="وادي المعاول">وادي المعاول</option>
                                        <option value="الرستاق">الرستاق</option>
                                        <option value="العقيق">العقيق</option>
                                    </optgroup>
                                    <optgroup label="محافظة الداخلية">
                                        <option value="نزوى">نزوى</option>
                                        <option value="بهلاء">بهلاء</option>
                                        <option value="الحمراء">الحمراء</option>
                                        <option value="منح">منح</option>
                                        <option value="أدم">أدم</option>
                                        <option value="إزكي">إزكي</option>
                                        <option value="سمائل">سمائل</option>
                                        <option value="بدبد">بدبد</option>
                                    </optgroup>
                                    <optgroup label="محافظة شمال الشرقية">
                                        <option value="المضيبي">المضيبي</option>
                                        <option value="القابل">القابل</option>
                                        <option value="وادي بني خالد">وادي بني خالد</option>
                                        <option value="بدية">بدية</option>
                                        <option value="دماء والطائيين">دماء والطائيين</option>
                                    </optgroup>
                                    <optgroup label="محافظة جنوب الشرقية">
                                        <option value="صور">صور</option>
                                        <option value="الكامل والوافي">الكامل والوافي</option>
                                        <option value="جعلان بني بو علي">جعلان بني بو علي</option>
                                        <option value="جعلان بني بو حسن">جعلان بني بو حسن</option>
                                        <option value="مصيرة">مصيرة</option>
                                    </optgroup>
                                    <optgroup label="محافظة ظفار">
                                        <option value="صلالة">صلالة</option>
                                        <option value="طاقة">طاقة</option>
                                        <option value="مرباط">مرباط</option>
                                        <option value="رخيوت">رخيوت</option>
                                        <option value="ضلكوت">ضلكوت</option>
                                        <option value="مقشن">مقشن</option>
                                        <option value="شليم وجزر الحلانيات">شليم وجزر الحلانيات</option>
                                        <option value="ثادق">ثادق</option>
                                    </optgroup>
                                    <optgroup label="محافظة الظاهرة">
                                        <option value="عبري">عبري</option>
                                        <option value="ينقل">ينقل</option>
                                    </optgroup>
                                    <optgroup label="محافظة البريمي">
                                        <option value="البريمي">البريمي</option>
                                        <option value="محضة">محضة</option>
                                        <option value="السنينة">السنينة</option>
                                    </optgroup>
                                    <optgroup label="محافظة مسندم">
                                        <option value="دبا">دبا</option>
                                        <option value="مدحاء">مدحاء</option>
                                        <option value="خصب">خصب</option>
                                        <option value="بخا">بخا</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="branch">أقرب فرع</label>
                                <select id="branch" name="branch" required>
                                    <option value="">اختر الفرع</option>
                                    <option value="فرع مسقط">المعبيلة - مسقط</option>
                                    <option value="فرع عبري">عبري</option>
                                    <option value="فرع ابراء">ابراء</option>
                                    <option value="فرع صلالة">صلالة</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Budget">الميزانية المتوقعة</label>
                                <select id="Budget" name="Budget" required>
                                    <option value="">اختر الميزانية</option>
                                    <option value="من 2500 إلى 3500 ريال عماني">من 2500 إلى 3500 ريال عماني</option>
                                    <option value="من 3500 إلى 5500 ريال عماني">من 3500 إلى 5500 ريال عماني</option>
                                    <option value="من 5500 إلى 10000 ريال عماني">من 5500 إلى 10000 ريال عماني</option>
                                    <option value="أكثر من 10000 ريال عماني">أكثر من 10000 ريال عماني</option>
                                </select>
                            </div>
                            <div class="form-navigation">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i>
                                    إرسال الطلب
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Popup -->
    <div class="success-popup" id="successPopup">
        <div class="popup-content">
            <i class="fas fa-check-circle"></i>
            <h3>تم إرسال طلبك بنجاح!</h3>
            <p>سنتواصل معك في أقرب وقت</p>
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/96871155500" class="whatsapp-float" target="_blank" title="تواصل عبر واتساب">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer data-aos="fade-up">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <img src="assets/imgs/logo.svg" alt="شعار السندباد" class="logo-img">
                    <p>نحن نقدم أفضل تصاميم المطابخ بأحدث المواصفات العالمية، مع ضمان الجودة والخدمة المتميزة لعملائنا الكرام.</p>
                    <div class="social-links">
                        <a href="#" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="تويتر"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="انستغرام"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="لينكد إن"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <div class="footer-column">
                        <h4>روابط سريعة</h4>
                        <ul>
                            <li><a href="index.php">الرئيسية</a></li>
                            <li><a href="index.php#about">من نحن</a></li>
                            <li><a href="index.php#kitchen-models">تصاميمنا</a></li>
                            <li><a href="index.php#steps">كيف نعمل</a></li>
                            <li><a href="index.php#why-us">لماذا نحن</a></li>
                            <li><a href="index.php#contact">تواصل معنا</a></li>
                            <li><a href="consult.php">احجز استشارة</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>تواصل معنا</h4>
                        <ul>
                            <li>
                                <a href="tel:+96871155500">
                                    <i class="fas fa-phone"></i>
                                    <span dir="ltr">+968 7115 5500</span>
                                </a>
                            </li>
                            <li>
                                <a href="mailto:info@sindbad.om">
                                    <i class="fas fa-envelope"></i>
                                    info@sindbad.om
                                </a>
                            </li>
                            <li>
                                <a href="https://maps.google.com/?q=المعبيلة+السابعة+مسقط" target="_blank">
                                    <i class="fas fa-map-marker-alt"></i>
                                    المعبيلة - عبري - ابراء - صلالة
                                </a>
                            </li>
                            <li>
                                <a href="https://wa.me/96871155500" target="_blank">
                                    <i class="fab fa-whatsapp"></i>
                                    تواصل عبر واتساب
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 السندباد – الوكيل الحصري لـ أوپين | جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <script>
    // Navbar Toggle
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    const navOverlay = document.querySelector('.nav-overlay');
    const body = document.body;

    function toggleMenu() {
        navToggle.classList.toggle('active');
        navLinks.classList.toggle('open');
        navOverlay.classList.toggle('active');
        body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
    }

    navToggle.addEventListener('click', toggleMenu);
    navOverlay.addEventListener('click', toggleMenu);

    // Consultation Form AJAX
    document.getElementById('consultationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const statusDiv = document.getElementById('form-status');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        // تعطيل زر الإرسال
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        
        fetch('admin/functions/send_consultation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                statusDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                this.reset();
                document.getElementById('successPopup').classList.add('active');
                setTimeout(() => {
                    document.getElementById('successPopup').classList.remove('active');
                }, 3000);
            } else {
                statusDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        })
        .catch(error => {
            statusDiv.innerHTML = '<div class="alert alert-danger">حدث خطأ أثناء إرسال الطلب</div>';
        })
        .finally(() => {
            // إعادة تفعيل زر الإرسال
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> إرسال الطلب';
        });
    });
    </script>

    <style>
        /* Form Status Styles */
        #form-status {
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Success Popup Styles */
        .success-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.2);
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .success-popup.active {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, -50%) scale(1);
        }

        .success-popup i {
            font-size: 50px;
            color: #28a745;
            margin-bottom: 20px;
        }

        .success-popup h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .success-popup p {
            color: #666;
            font-size: 16px;
        }

        /* Form Loading State */
        button[type="submit"]:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</body>
</html> 