<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEV CBK - احترافية البرمجة والتصميم</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0a192f;
            --secondary: #64ffda;
            --accent: #172a45;
            --light: #f8f9fa;
            --dark: #0d1117;
            --text: #8892b0;
            --heading: #ccd6f6;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--primary);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 0;
            background: rgba(10, 25, 47, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 15px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: var(--secondary);
            text-decoration: none;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-left: 10px;
            font-size: 28px;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-right: 30px;
        }

        nav ul li a {
            color: var(--heading);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        nav ul li a:hover {
            color: var(--secondary);
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: width 0.3s ease;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .cta-button {
            background: var(--gradient);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(100, 255, 218, 0.1) 0%, rgba(10, 25, 47, 0) 70%);
            z-index: -1;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 56px;
            font-weight: 900;
            color: var(--heading);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-text h1 span {
            color: var(--secondary);
        }

        .hero-text p {
            font-size: 20px;
            margin-bottom: 30px;
            max-width: 90%;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .primary-btn {
            background: var(--gradient);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .primary-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        .secondary-btn {
            background: transparent;
            color: var(--secondary);
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            border: 2px solid var(--secondary);
            transition: all 0.3s ease;
            display: inline-block;
        }

        .secondary-btn:hover {
            background: var(--secondary);
            color: var(--primary);
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .hero-badge {
            position: absolute;
            bottom: -30px;
            left: -30px;
            background: var(--gradient);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        /* Services Section */
        .services {
            padding: 100px 0;
            background: var(--accent);
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-header h2 {
            font-size: 42px;
            font-weight: 900;
            color: var(--heading);
            margin-bottom: 15px;
        }

        .section-header p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: var(--primary);
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            border-color: var(--secondary);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 30px;
            color: white;
        }

        .service-card h3 {
            font-size: 24px;
            font-weight: 800;
            color: var(--heading);
            margin-bottom: 15px;
        }

        .service-card p {
            margin-bottom: 20px;
        }

        .service-link {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .service-link:hover {
            margin-left: 5px;
        }

        /* Portfolio Section */
        .portfolio {
            padding: 100px 0;
        }

        .portfolio-filter {
            display: flex;
            justify-content: center;
            margin-bottom: 50px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-btn {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--secondary);
            padding: 10px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--secondary);
            color: var(--primary);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .portfolio-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .portfolio-item:hover {
            transform: translateY(-10px);
        }

        .portfolio-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 25, 47, 0.85);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: all 0.3s ease;
            padding: 20px;
            text-align: center;
        }

        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }

        .portfolio-item:hover img {
            transform: scale(1.1);
        }

        .portfolio-overlay h3 {
            font-size: 24px;
            font-weight: 800;
            color: var(--heading);
            margin-bottom: 10px;
        }

        .portfolio-overlay p {
            margin-bottom: 20px;
            color: var(--text);
        }

        .portfolio-link {
            background: var(--gradient);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .portfolio-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* About Section */
        .about {
            padding: 100px 0;
            background: var(--accent);
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text h2 {
            font-size: 42px;
            font-weight: 900;
            color: var(--heading);
            margin-bottom: 20px;
        }

        .about-text p {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .about-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 900;
            color: var(--secondary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 16px;
            color: var(--text);
        }

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .experience-badge {
            position: absolute;
            top: -30px;
            right: -30px;
            background: var(--gradient);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .experience-badge h3 {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .experience-badge p {
            font-size: 16px;
        }

        /* Testimonials Section */
        .testimonials {
            padding: 100px 0;
        }

        .testimonials-slider {
            position: relative;
            overflow: hidden;
        }

        .testimonial-card {
            background: var(--accent);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            margin: 0 15px;
        }

        .testimonial-text {
            font-size: 18px;
            font-style: italic;
            margin-bottom: 30px;
            position: relative;
        }

        .testimonial-text::before {
            content: '"';
            font-size: 80px;
            position: absolute;
            top: -40px;
            right: 0;
            color: rgba(100, 255, 218, 0.2);
        }

        .client-info {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .client-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-left: 15px;
            object-fit: cover;
        }

        .client-details h4 {
            font-size: 18px;
            font-weight: 800;
            color: var(--heading);
            margin-bottom: 5px;
        }

        .client-details p {
            color: var(--text);
            font-size: 14px;
        }

        /* Contact Section */
        .contact {
            padding: 100px 0;
            background: var(--accent);
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .contact-info h2 {
            font-size: 42px;
            font-weight: 900;
            color: var(--heading);
            margin-bottom: 20px;
        }

        .contact-info p {
            margin-bottom: 30px;
            font-size: 18px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 20px;
            color: white;
            font-size: 20px;
        }

        .contact-text h4 {
            font-size: 18px;
            font-weight: 800;
            color: var(--heading);
            margin-bottom: 5px;
        }

        .contact-text p {
            margin: 0;
        }

        .social-links {
            display: flex;
            margin-top: 30px;
        }

        .social-link {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 15px;
            color: var(--secondary);
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--gradient);
            color: white;
            transform: translateY(-5px);
        }

        .contact-form {
            background: var(--primary);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: var(--heading);
        }

        .form-control {
            width: 100%;
            padding: 15px;
            border: 1px solid rgba(100, 255, 218, 0.2);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(100, 255, 218, 0.1);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .form-button {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        /* Footer */
        footer {
            background: var(--dark);
            padding: 50px 0 20px;
            text-align: center;
        }

        .footer-content {
            margin-bottom: 30px;
        }

        .footer-logo {
            font-size: 28px;
            font-weight: 900;
            color: var(--secondary);
            margin-bottom: 20px;
            display: inline-block;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--text);
            text-decoration: none;
            margin: 0 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--secondary);
        }

        .copyright {
            color: var(--text);
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-content,
            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .hero-text h1 {
                font-size: 42px;
            }
            
            .section-header h2,
            .about-text h2,
            .contact-info h2 {
                font-size: 36px;
            }
            
            .hero-image {
                order: -1;
            }
            
            .about-image {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            nav ul {
                display: none;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .hero-text p {
                font-size: 18px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .portfolio-grid {
                grid-template-columns: 1fr;
            }
            
            .about-stats {
                flex-direction: column;
                gap: 20px;
            }
            
            .contact-form {
                padding: 30px 20px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.8s ease forwards;
        }

        /* Scroll Animation */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header id="header">
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo">
                    <i class="fas fa-code"></i>
                    DEV CBK
                </a>
                <nav>
                    <ul>
                        <li><a href="#home">الرئيسية</a></li>
                        <li><a href="#services">الخدمات</a></li>
                        <li><a href="#portfolio">أعمالنا</a></li>
                        <li><a href="#about">من نحن</a></li>
                        <li><a href="#testimonials">آراء العملاء</a></li>
                        <li><a href="#contact">تواصل معنا</a></li>
                    </ul>
                </nav>
                <a href="#contact" class="cta-button">اطلب عرض سعر</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text animate-fade-in">
                    <h1>نصمم لك <span>مواقع احترافية</span> تليق بعلامتك التجارية</h1>
                    <p>نحن في DEV CBK نقدم حلول برمجية مبتكرة وتصاميم عصرية تناسب احتياجات عملك وتضمن لك تفوقاً رقمياً في السوق</p>
                    <div class="hero-buttons">
                        <a href="#portfolio" class="primary-btn">شاهد أعمالنا</a>
                        <a href="#contact" class="secondary-btn">تواصل معنا</a>
                    </div>
                </div>
                <div class="hero-image animate-fade-in">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Web Development">
                    <div class="hero-badge">
                        <i class="fas fa-award"></i> أفضل شركة برمجة 2023
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header scroll-reveal">
                <h2>خدماتنا الاحترافية</h2>
                <p>نقدم مجموعة شاملة من خدمات البرمجة والتصميم لتلبية جميع احتياجاتك الرقمية</p>
            </div>
            <div class="services-grid">
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>تطوير المواقع</h3>
                    <p>نصمم ونطور مواقع ويب احترافية وسريعة الاستجابة باستخدام أحدث التقنيات</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>تطبيقات الموبايل</h3>
                    <p>نطور تطبيقات موبايل مبتكرة تعمل على جميع المنصات بتجربة مستخدم فريدة</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>متاجر إلكترونية</h3>
                    <p>نصمم متاجر إلكترونية متكاملة مع أنظمة دفع آمنة وإدارة سهلة</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>التصميم الجرافيكي</h3>
                    <p>نقدم تصاميم إبداعية تعكس هوية علامتك التجارية وتجذب عملاءك</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>تحسين محركات البحث</h3>
                    <p>نحسن ظهور موقعك في نتائج البحث لزيادة زوارك وتحقيق أهدافك</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
                <div class="service-card scroll-reveal">
                    <div class="service-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>الدعم الفني</h3>
                    <p>نقدم دعماً فنياً متكاملاً لضمان استمرارية عمل موقعك دون توقف</p>
                    <a href="#" class="service-link">اكتشف المزيد <i class="fas fa-arrow-left"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="portfolio" id="portfolio">
        <div class="container">
            <div class="section-header scroll-reveal">
                <h2>أحدث أعمالنا</h2>
                <p>نفتخر بما حققناه من مشاريع ناجحة لعملائنا في مختلف المجالات</p>
            </div>
            <div class="portfolio-filter scroll-reveal">
                <button class="filter-btn active" data-filter="all">الكل</button>
                <button class="filter-btn" data-filter="web">مواقع ويب</button>
                <button class="filter-btn" data-filter="mobile">تطبيقات موبايل</button>
                <button class="filter-btn" data-filter="ecommerce">متاجر إلكترونية</button>
            </div>
            <div class="portfolio-grid">
                <div class="portfolio-item scroll-reveal" data-category="web">
                    <img src="https://images.unsplash.com/photo-1556740738-b6a63e27c4df?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 1">
                    <div class="portfolio-overlay">
                        <h3>موقع شركة التقنية</h3>
                        <p>تصميم وتطوير موقع احترافي لشركة تقنية رائدة</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
                <div class="portfolio-item scroll-reveal" data-category="mobile">
                    <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 2">
                    <div class="portfolio-overlay">
                        <h3>تطبيق تواصل اجتماعي</h3>
                        <p>تطبيق موبايل مبتكر للتواصل الاجتماعي</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
                <div class="portfolio-item scroll-reveal" data-category="ecommerce">
                    <img src="https://images.unsplash.com/photo-1522199755839-a2bacb67c546?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 3">
                    <div class="portfolio-overlay">
                        <h3>متجر أزياء إلكتروني</h3>
                        <p>منصة تجارة إلكترونية متكاملة لعلامة أزياء مشهورة</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
                <div class="portfolio-item scroll-reveal" data-category="web">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 4">
                    <div class="portfolio-overlay">
                        <h3>بوابة حكومية</h3>
                        <p>منصة رقمية متكاملة لخدمات حكومية متعددة</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
                <div class="portfolio-item scroll-reveal" data-category="mobile">
                    <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 5">
                    <div class="portfolio-overlay">
                        <h3>تطبيق طعام</h3>
                        <p>تطبيق طلبات طعام مع نظام تتبع مباشر</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
                <div class="portfolio-item scroll-reveal" data-category="ecommerce">
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Project 6">
                    <div class="portfolio-overlay">
                        <h3>سوق إلكتروني</h3>
                        <p>منصة متعددة البائعين للمنتجات الرقمية</p>
                        <a href="#" class="portfolio-link">عرض المشروع</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text scroll-reveal">
                    <h2>من نحن في DEV CBK</h2>
                    <p>نحن فريق من المطورين والمصممين المحترفين شغوفون بالتكنولوجيا والابتكار. نؤمن بأن التكنولوجيا يجب أن تكون في خدمة الإنسان وتسهيل حياته.</p>
                    <p>منذ تأسيسنا في عام 2015، عملنا على تحويل رؤى عملائنا إلى واقع رقمي ملموس، وساعدنا أكثر من 500 شركة على تحقيق أهدافها الرقمية.</p>
                    <p>نلتزم بأعلى معايير الجودة والأمان في كل مشروع نقوم به، ونستخدم أحدث التقنيات لضمان تقديم حلول مبتكرة ومستدامة.</p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">عميل سعيد</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">800+</div>
                            <div class="stat-label">مشروع مكتمل</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">فريق متخصص</div>
                        </div>
                    </div>
                </div>
                <div class="about-image scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Our Team">
                    <div class="experience-badge">
                        <h3>8+</h3>
                        <p>سنوات خبرة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header scroll-reveal">
                <h2>ماذا يقول عملاؤنا</h2>
                <p>آراء العملاء هي أصدق دليل على جودة خدماتنا</p>
            </div>
            <div class="testimonials-slider scroll-reveal">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "تعاملت مع عدة شركات برمجة من قبل، لكن DEV CBK كانوا الأفضل على الإطلاق. فهموا احتياجاتي بدقة وقدموا حلولاً تجاوزت توقعاتي. أنصح بشدة بالتعامل معهم."
                    </div>
                    <div class="client-info">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Client" class="client-image">
                        <div class="client-details">
                            <h4>أحمد محمد</h4>
                            <p>المدير التنفيذي - شركة التقنية المتقدمة</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info scroll-reveal">
                    <h2>تواصل معنا اليوم</h2>
                    <p>هل أنت مستعد لتحويل فكرتك إلى واقع رقمي؟ تواصل معنا الآن واحصل على استشارة مجانية من فريق الخبراء لدينا.</p>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>العنوان</h4>
                            <p>شارع الملك فهد، الرياض، المملكة العربية السعودية</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>الهاتف</h4>
                            <p>+966 50 123 4567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>البريد الإلكتروني</h4>
                            <p>info@devcbk.com</p>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="contact-form scroll-reveal">
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">الاسم الكامل</label>
                            <input type="text" id="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" id="phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="service">الخدمة المطلوبة</label>
                            <select id="service" class="form-control" required>
                                <option value="">اختر الخدمة</option>
                                <option value="web">تطوير المواقع</option>
                                <option value="mobile">تطبيقات الموبايل</option>
                                <option value="ecommerce">متاجر إلكترونية</option>
                                <option value="design">التصميم الجرافيكي</option>
                                <option value="seo">تحسين محركات البحث</option>
                                <option value="support">الدعم الفني</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">رسالتك</label>
                            <textarea id="message" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="form-button">إرسال الرسالة</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <a href="#" class="footer-logo">DEV CBK</a>
                <div class="footer-links">
                    <a href="#home">الرئيسية</a>
                    <a href="#services">الخدمات</a>
                    <a href="#portfolio">أعمالنا</a>
                    <a href="#about">من نحن</a>
                    <a href="#contact">تواصل معنا</a>
                </div>
            </div>
            <div class="copyright">
                &copy; 2023 DEV CBK. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Portfolio filtering
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 100);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Scroll reveal animation
        const revealElements = document.querySelectorAll('.scroll-reveal');
        
        function revealOnScroll() {
            revealElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementTop < windowHeight - 100) {
                    element.classList.add('active');
                }
            });
        }
        
        window.addEventListener('scroll', revealOnScroll);
        revealOnScroll(); // Run once on load

        // Contact form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const service = document.getElementById('service').value;
            const message = document.getElementById('message').value;
            
            // Here you would normally send the data to a server
            // For this example, we'll just show a success message
            
            // Create success message
            const successMessage = document.createElement('div');
            successMessage.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
                z-index: 10000;
                text-align: center;
                max-width: 400px;
            `;
            successMessage.innerHTML = `
                <h3 style="margin-bottom: 15px; font-size: 24px;">شكراً لتواصلك معنا!</h3>
                <p>تم إرسال رسالتك بنجاح، سنتواصل معك في أقرب وقت ممكن.</p>
                <button id="closeMessage" style="
                    margin-top: 20px;
                    padding: 10px 25px;
                    background: white;
                    color: #667eea;
                    border: none;
                    border-radius: 50px;
                    font-weight: 700;
                    cursor: pointer;
                ">إغلاق</button>
            `;
            
            document.body.appendChild(successMessage);
            
            // Reset form
            this.reset();
            
            // Close message when button is clicked
            document.getElementById('closeMessage').addEventListener('click', function() {
                successMessage.remove();
            });
            
            // Auto close after 5 seconds
            setTimeout(() => {
                successMessage.remove();
            }, 5000);
        });
    </script>
</body>
</html>
