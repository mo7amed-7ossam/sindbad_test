<?php
    require_once 'admin/functions/config.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>السندباد – الوكيل الحصري لـ Oppein</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <link rel="icon" href="assets/imgs/logo-square.jpg">
    <link rel="stylesheet" href="css/edit_csss.css">
    <style>
        *{
            font-family: 'Cairo', sans-serif  ;
        }
        /* Responsive Styles */
        @media (max-width: 1200px) {
            .container {
                padding: 0 20px;
            }
            
            .hero-content {
                gap: 40px;
            }
        }

        @media (max-width: 992px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
            }

            .hero-images {
                width: 100%;
            }

            .about-flex {
                flex-direction: column;
                gap: 40px;
            }

            .about-content {
                width: 100%;
            }

            .about-imgs {
                width: 100%;
            }

            .models-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 80px;
                right: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: #fff;
                flex-direction: column;
                padding: 40px 20px;
                transition: 0.3s;
            }

            .nav-links.open {
                right: 0;
            }

            .nav-toggle {
                display: block;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .models-grid {
                grid-template-columns: 1fr;
            }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                flex-direction: column;
                gap: 40px;
            }

            .footer-links {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .hero-text h1 {
                font-size: 2rem;
            }

            .hero-actions {
                flex-direction: column;
                gap: 15px;
            }

            .hero-actions .btn {
                width: 100%;
            }

            .about-features-grid {
                grid-template-columns: 1fr;
            }

            .consultation-content {
                text-align: center;
            }

            .consultation-btn {
                width: 100%;
            }

            .footer-column {
                width: 100%;
            }
        }

        /* Navbar Responsive Styles */
        .nav-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 10px;
            z-index: 1000;
        }

        .nav-toggle span {
            display: block;
            width: 25px;
            height: 2px;
            background: #333;
            margin: 5px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        .nav-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .nav-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .nav-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        @media (max-width: 992px) {
            .nav-flex {
                position: relative;
            }

            .nav-toggle {
                display: block;
                order: 3;
            }

            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 80%;
                max-width: 400px;
                height: 100vh;
                background: #fff;
                flex-direction: column;
                padding: 80px 20px 20px;
                transition: 0.3s ease-in-out;
                box-shadow: -5px 0 15px rgba(0,0,0,0.1);
                z-index: 999;
            }

            .nav-links.open {
                right: 0;
            }

            .nav-links li {
                width: 100%;
                text-align: right;
                margin: 10px 0;
            }

            .nav-links li a {
                display: block;
                padding: 10px 0;
                font-size: 18px;
                border-bottom: 1px solid #eee;
            }

            .nav-actions {
                margin-right: auto;
                margin-left: 20px;
            }

            .nav-actions .btn {
                padding: 8px 15px;
                font-size: 14px;
            }

            /* Overlay when menu is open */
            .nav-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 998;
            }

            .nav-overlay.active {
                display: block;
            }
        }

        @media (max-width: 576px) {
            .nav-links {
                width: 100%;
                max-width: none;
            }

            .nav-actions {
                display: none;
            }

            .nav-links .btn {
                display: block;
                width: 100%;
                margin-top: 20px;
                text-align: center;
            }
        }

        /* Swiper Responsive Styles */
        .testimonials-swiper {
            padding: 20px 0;
        }

        .testimonials-swiper .swiper-slide {
            height: auto;
        }

        .testimonials-swiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .testimonials-swiper .swiper-button-next,
            .testimonials-swiper .swiper-button-prev {
                display: none;
            }
        }

        /* Redesigned About Images Responsive Styles */
        .about-imgs {
            width: 45%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            height: 100%;
        }
        .about-main-img {
            width: 100%;
            max-width: 500px;
            height: 450px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            transition: transform 0.3s ease;
        }
        .about-main-img:hover {
            transform: translateY(-5px);
        }
        .about-collage {
            display: flex;
            justify-content: center;
            gap: 15px;
            width: 100%;
            max-width: 500px;
        }
        .about-collage-img {
            flex: 1 1 0;
            min-width: 0;
            height: 160px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .about-collage-img:hover {
            transform: translateY(-3px);
        }
        @media (max-width: 992px) {
            .about-imgs {
                width: 80%;
            }
            .about-main-img, .about-collage {
                max-width: 100%;
            }
            .about-main-img {
                height: 380px;
            }
            .about-collage-img {
                height: 140px;
            }
        }
        @media (max-width: 576px) {
            .about-imgs {
                width: 100%;
                gap: 15px;
            }
            .about-main-img {
                height: 280px;
                border-radius: 15px;
            }
            .about-collage {
                gap: 10px;
            }
            .about-collage-img {
                height: 90px;
                border-radius: 10px;
            }
        }

        /* Kitchen Model Modals Styles */
        .model-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .model-modal.active {
            opacity: 1;
        }

        .modal-content {
            position: relative;
            width: 90%;
            max-width: 1200px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            transform: translateY(20px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .model-modal.active .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .modal-header h3 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 10px;
        }

        .modal-header p {
            color: #666;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 30px;
            color: #333;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .close-modal:hover {
            background: #f5f5f5;
            color: #e74c3c;
            transform: rotate(90deg);
        }

        .swiper {
            width: 100%;
            height: 600px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .swiper-slide img:hover {
            transform: scale(1.02);
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #fff;
            background: rgba(0, 0, 0, 0.5);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            background: rgba(0, 0, 0, 0.8);
            transform: scale(1.1);
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 20px;
        }

        .swiper-pagination-bullet {
            width: 12px;
            height: 12px;
            background: #fff;
            opacity: 0.5;
            transition: all 0.3s ease;
        }

        .swiper-pagination-bullet-active {
            opacity: 1;
            background: #fff;
            transform: scale(1.2);
        }

        @media (max-width: 992px) {
            .modal-content {
                padding: 30px;
            }

            .modal-header h3 {
                font-size: 1.8rem;
            }

            .swiper {
                height: 500px;
            }
        }

        @media (max-width: 768px) {
            .modal-content {
                padding: 20px;
            }

            .modal-header h3 {
                font-size: 1.5rem;
            }

            .swiper {
                height: 400px;
            }

            .swiper-button-next,
            .swiper-button-prev {
                width: 40px;
                height: 40px;
            }

            .swiper-button-next:after,
            .swiper-button-prev:after {
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .modal-content {
                padding: 15px;
            }

            .modal-header {
                margin-bottom: 20px;
            }

            .modal-header h3 {
                font-size: 1.3rem;
            }

            .modal-header p {
                font-size: 0.9rem;
            }

            .swiper {
                height: 300px;
            }

            .close-modal {
                top: 10px;
                right: 10px;
                font-size: 24px;
            }
        }

        /* Message Status Styles */
        #message-status {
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
                <!-- <ul class="nav-links">
                    <li><a href="#contact">احجز موعدك الآن</a></li>
                </ul> -->
                <div class="nav-actions">
                    <a href="#contact" class="btn btn-primary">أحجز موعدك الأن</a>
                </div>
            </div>
        </nav>
        <div class="nav-overlay"></div>
    </header>
    <!-- marquee -->
    <marquee direction="right">السندباد الوكيل الحصري في عُمان لأكبر مُصنّع للمطابخ في العالم  OPPEIN</marquee>
    <!-- Hero Section -->
    <section class="hero" id="home" data-aos="fade-up">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>مطبخ أحلامك يبدأ من هنا</h1>
                    <p class="hero-desc">أفضل تصاميم المطابخ بأحدث المواصفات العالمية، مع ضمان الجودة والخدمة المتميزة</p>
                    <div class="hero-actions">
                        <a href="#contact" class="btn btn-secondary hero-btn">
                            <i class="fas fa-calendar-alt"></i>
                            أحجز موعدك الأن
                        </a>
                    </div>
                </div>
                <div class="hero-images">
                    <div class="hero-image-main">
                        <img src="https://images.unsplash.com/photo-1556911220-bff31c812dba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="مطبخ عصري كبير">
                    </div>
                    <div class="hero-image-overlay">
                        <div class="overlay-content">
                            <div class="overlay-item">
                                <i class="fas fa-medal"></i>
                                <span>جودة أوروبية</span>
                            </div>
                            <div class="overlay-item">
                                <i class="fas fa-paint-brush"></i>
                                <span>تصاميم عصرية</span>
                            </div>
                            <div class="overlay-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>ضمان 10 سنوات</span>
                            </div>
                            <div class="overlay-item">
                                <i class="fas fa-headset"></i>
                                <span>خدمة مابعد البيع</span>
                            </div>
                            <div class="overlay-item">
                                <i class="fas fa-truck"></i>
                                <span>التوصيل والتركيب مجاناً</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-us" id="about" data-aos="fade-up">
        <div class="container about-flex">
            <div class="about-content">
                <div class="about-features-grid">
                    <div class="about-feature">
                        <i class="fas fa-award"></i>
                        <div class="num">20</div>
                        <span>سنة خبرة</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-project-diagram"></i>
                        <div class="num">15,000</div>
                        <span> مشروع في أنحاء السلطنة</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section -->
    <section class="contact" id="contact" data-aos="fade-up">
        <video src="assets/imgs/sindbad_vid.mp4" muted autoplay loop></video>
        <div class="container">
            <div class="contact-grid">
                <div class="contact-form">
                    <div id="message-status"></div>
                    <form id="consultationForm">
                        <div class="form-step active" data-step="1">
                            <div class="form-group">
                                <label for="name">الاسم</label>
                                <input type="text" id="name" name="name" required="">
                            </div>
                            <div class="form-group">
                                <label for="phone">رقم الهاتف</label>
                                <input type="tel" id="phone" name="phone" required="">
                            </div>
                            <div class="form-group">
                                <label for="branch">أقرب فرع</label>
                                <select id="branch" name="branch" required="">
                                    <option value="" hidden>اختر الفرع</option>
                                    <option value="فرع مسقط">المعبيلة السابعة</option>
                                    <option value="فرع مسقط">العذيبة</option>
                                    <option value="فرع عبري">عبري</option>
                                    <option value="فرع ابراء">ابراء</option>
                                    <option value="فرع صلالة">صلالة</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Budget">الميزانية المتوقعة</label>
                                <select id="Budget" name="Budget" required="">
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
                                    سجل الآن
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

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
                        <a href="https://www.facebook.com/profile.php?id=100093349582761" target="_blank" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.snapchat.com/@sindbad_oppein" target="_blank" title="سناب شات"><i class="fab fa-snapchat"></i></a>
                        <a href="https://www.tiktok.com/@sindbad.oppein" target="_blank" title="تيك توك"><i class="fab fa-tiktok"></i></a>
                        <a href="https://www.instagram.com/sindbad.oppein/" target="_blank" title="انستغرام"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/sindbad-oman/" target="_blank" title="لينكد إن"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <div class="footer-column">
                        <h4>روابط سريعة</h4>
                        <ul>
                            <li><a href="consult.php">احجز موعدك الآن</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>تواصل معنا</h4>
                        <ul>
                            <li>
                                <a href="tel:+96871155500" >
                                    <i class="fas fa-phone"></i>
                                    <span dir="ltr">+968 7115 5500</span>
                                </a>
                            </li>
                            <li>
                                <a href="tel:+96871155577" >
                                    <i class="fas fa-phone"></i>
                                    <span dir="ltr">+968 7115 5577</span>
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
                                    المعبيلة – العذيبة - عبري - ابراء - صلالة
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
    // Improved Navbar Toggle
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

    // Close menu when clicking on a link
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            if (navLinks.classList.contains('open')) {
                toggleMenu();
            }
        });
    });

    // Close menu on window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992 && navLinks.classList.contains('open')) {
            toggleMenu();
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Kitchen Models Modal and Swiper
    document.addEventListener('DOMContentLoaded', function() {
        const modelCards = document.querySelectorAll('.model-card');
        const modals = document.querySelectorAll('.model-modal');
        const closeButtons = document.querySelectorAll('.close-modal');

        // Initialize Swipers
        const swipers = {
            kitchen1: new Swiper('.kitchen1-swiper', {
                loop: true,
                effect: 'slide',
                speed: 800,
                grabCursor: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }
            }),
            kitchen2: new Swiper('.kitchen2-swiper', {
                loop: true,
                effect: 'slide',
                speed: 800,
                grabCursor: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }
            }),
            kitchen3: new Swiper('.kitchen3-swiper', {
                loop: true,
                effect: 'slide',
                speed: 800,
                grabCursor: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }
            })
        };

        // Open modal when clicking on a card
        modelCards.forEach(card => {
            card.addEventListener('click', () => {
                const modelType = card.getAttribute('data-model');
                const modal = document.getElementById(`${modelType}-modal`);
                if (modal) {
                    modal.style.display = 'flex';
                    // Trigger reflow
                    modal.offsetHeight;
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    // Update the swiper when modal opens
                    swipers[modelType].update();
                }
            });
        });

        // Close modal when clicking close button or outside modal
        closeButtons.forEach(button => {
            button.addEventListener('click', () => {
                const modal = button.closest('.model-modal');
                modal.classList.remove('active');
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }, 300);
            });
        });

        modals.forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.remove('active');
                    setTimeout(() => {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }, 300);
                }
            });
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const activeModal = document.querySelector('.model-modal.active');
                if (activeModal) {
                    activeModal.classList.remove('active');
                    setTimeout(() => {
                        activeModal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }, 300);
                }
            }
        });
    });

    AOS.init({
        duration: 900,
        once: true,
        offset: 60
    });

    // Contact Form AJAX
    document.getElementById('contact-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const messageStatus = document.getElementById('message-status');
        
        // تعطيل زر الإرسال
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        
        fetch('admin/functions/send_message.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                messageStatus.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                this.reset();
            } else {
                messageStatus.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        })
        .catch(error => {
            messageStatus.innerHTML = '<div class="alert alert-danger">حدث خطأ أثناء إرسال الرسالة</div>';
        })
        .finally(() => {
            // إعادة تفعيل زر الإرسال
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> إرسال';
        });
    });
    </script>
</body>
</html>

