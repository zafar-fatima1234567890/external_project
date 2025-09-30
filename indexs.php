<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-translate="title">MoneyWise - Personal Finance Manager</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset & Variables */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0047AB; /* Navy Blue for headers, buttons */
            --primary-dark: #003366; /* Dark Blue for deeper accents */
            --secondary: #228B22; /* Forest Green for positive actions */
            --accent: #4cc9f0; /* Light Blue for highlights */
            --success: #43e97b; /* Lime Green for success indicators */
            --warning: #f4a261; /* Soft Orange for warnings */
            --danger: #e63946; /* Soft Red for expenses */
            --light: rgba(255, 255, 255, 0.1); /* Glass effect background */
            --dark: rgba(0, 0, 0, 0.2); /* Dark glass overlay */
            --glass-bg: rgba(255, 255, 255, 0.1); /* Glass background */
            --glass-border: rgba(255, 255, 255, 0.2); /* Glass border */
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, var(--primary), var(--primary-dark), var(--secondary), var(--accent), var(--success));
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            color: #fff;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(120deg); }
            66% { transform: translateY(20px) rotate(240deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Glassmorphism Utility */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            border-radius: 15px;
        }

        /* Header */
        header {
            position: fixed;
            top: 20px;
            left: 20px;
            right: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            z-index: 1000;
            transition: var(--transition);
        }

        header:hover {
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo i {
            font-size: 2.5rem;
            background: linear-gradient(45deg, var(--accent), var(--success));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        .logo h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 12px;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: var(--transition);
        }

        nav a:hover::before {
            left: 100%;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        /* Language Selector */
        .language-selector {
            position: relative;
        }

        .language-selector select {
            appearance: none;
            padding: 10px 40px 10px 15px;
            border-radius: 12px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            transition: var(--transition);
            width: 200px;
        }

        .language-selector select:hover {
            border-color: var(--accent);
            box-shadow: 0 0 15px rgba(76, 201, 240, 0.6);
            background: rgba(255, 255, 255, 0.15);
        }

        .language-selector select:focus {
            border-color: var(--success);
            box-shadow: 0 0 20px rgba(67, 233, 123, 0.6);
        }

        .language-selector::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #fff;
            pointer-events: none;
        }

        .language-selector select option {
            background: var(--primary-dark);
            color: #fff;
            padding: 10px;
            font-size: 0.95rem;
        }

        /* Hero Slider */
        .hero-slider {
            height: 100vh;
            position: relative;
            overflow: hidden;
            margin-top: 100px;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover !important;
            background-position: center !important;
            display: flex;
            align-items: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out, transform 1.5s ease-in-out;
            transform: scale(1.2) rotate(2deg);
            filter: brightness(0.7) contrast(1.2);
        }

        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            opacity: 0.3;
            z-index: 1;
        }

        .slide.active {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }

        .slide-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            animation: slideIn 1s ease-out;
        }

        @keyframes slideIn {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .slide-content h2 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(76, 201, 240, 0.5);
        }

        .slide-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            transition: var(--transition);
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: var(--transition);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-register {
            background: linear-gradient(45deg, var(--secondary), var(--success));
            box-shadow: 0 0 30px rgba(67, 233, 123, 0.5);
        }

        .btn-register:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 50px rgba(67, 233, 123, 0.8);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            text-align: center;
        }

        .section-title h2 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 30px;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, var(--accent), var(--success));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: rotate(360deg);
        }

        .feature-icon i {
            font-size: 2rem;
            color: #fff;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #fff;
        }

        /* About Section */
        .about {
            padding: 100px 0;
            text-align: center;
        }

        .about-content {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            transition: var(--transition);
        }

        .about-content:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        }

        .about-content p {
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.9;
            color: #fff;
        }

        /* Contact Section */
        .contact {
            padding: 100px 0;
            text-align: center;
        }

        .contact-form {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 10px rgba(76, 201, 240, 0.5);
        }

        .contact-form button {
            padding: 12px 30px;
            border-radius: 12px;
            background: linear-gradient(45deg, var(--secondary), var(--success));
            color: #fff;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--transition);
        }

        .contact-form button:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 50px rgba(67, 233, 123, 0.8);
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            text-align: center;
            background: radial-gradient(ellipse at center, var(--primary), transparent 70%);
        }

        .cta-content h2 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cta-btn {
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.2rem;
            text-transform: uppercase;
            background: linear-gradient(45deg, var(--secondary), var(--success));
            color: #fff;
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
        }

        .cta-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(67, 233, 123, 0.8);
        }

        /* Animation for auto-transition */
        #landingContent {
            opacity: 1;
            transition: opacity 1s ease;
        }

        #landingContent.fade-out {
            opacity: 0;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--glass-bg);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            border: 1px solid var(--glass-border);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-direction: column;
                gap: 10px;
            }

            .language-selector select {
                width: 100%;
                font-size: 1rem;
                padding: 12px 40px 12px 15px;
            }

            .slide-content h2 {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-title h2,
            .cta-content h2 {
                font-size: 2rem;
            }

            .about-content,
            .contact-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-wallet"></i>
                    <h1 data-translate="title">MoneyWise</h1>
                </div>
                <nav>
                    <!-- <ul>
                        <li><a href="#features" data-translate="nav_features">Features</a></li>
                        <li><a href="#about" data-translate="nav_about">About</a></li>
                        <li><a href="#contact" data-translate="nav_contact">Contact</a></li>
                    </ul> -->
                </nav>
                <div class="language-selector">
                    <select id="languageSelect" aria-label="Select language">
                        <option value="en">🇺🇸 English (US)</option>
                        <option value="es">🇪🇸 Español (Spain)</option>
                        <option value="fr">🇫🇷 Français (France)</option>
                        <option value="de">🇩🇪 Deutsch (Germany)</option>
                        <option value="zh">🇨🇳 中文 (China)</option>
                        <option value="hi">🇮🇳 हिंदी (India)</option>
                        <option value="ur">🇵🇰 اردو (Pakistan)</option>
                        <option value="ar">🇸🇦 العربية (Saudi Arabia)</option>
                        <option value="pt">🇧🇷 Português (Brazil)</option>
                        <option value="ru">🇷🇺 Русский (Russia)</option>
                        <option value="ja">🇯🇵 日本語 (Japan)</option>
                        <option value="ko">🇰🇷 한국어 (South Korea)</option>
                        <option value="it">🇮🇹 Italiano (Italy)</option>
                        <option value="nl">🇳🇱 Nederlands (Netherlands)</option>
                        <option value="sv">🇸🇪 Svenska (Sweden)</option>
                        <option value="tr">🇹🇷 Türkçe (Turkey)</option>
                        <option value="pl">🇵🇱 Polski (Poland)</option>
                        <option value="id">🇮🇩 Bahasa Indonesia (Indonesia)</option>
                        <option value="bn">🇧🇩 বাংলা (Bangladesh)</option>
                        <option value="th">🇹🇭 ไทย (Thailand)</option>
                    </select>
                </div>
            </div>
        </div>
    </header>

    <div id="landingContent">
        <section class="hero-slider">
            <div class="slide active" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1611&q=80');">
                <div class="container">
                    <div class="slide-content">
                        <h2 data-translate="hero1_title">Take Control of Your <span style="color: var(--forest-green);">Finances</span></h2>
                        <p data-translate="hero1_text">MoneyWise empowers you to track expenses, create budgets, and achieve financial freedom.</p>
                        <a href="register.html" class="btn btn-register" data-translate="get_started">Get Started Free</a>
                    </div>
                </div>
            </div>
            <div class="slide" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');">
                <div class="container">
                    <div class="slide-content">
                        <h2 data-translate="hero2_title">Smart <span style="color: var(--forest-green);">Budgeting</span></h2>
                        <p data-translate="hero2_text">Create budgets, monitor spending, and stay on track with ease.</p>
                        <a href="register.html" class="btn btn-register" data-translate="get_started">Get Started Free</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="container">
                <div class="section-title">
                    <h2 data-translate="features_title">Powerful Features</h2>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 data-translate="feature1_title">Income & Expense Tracking</h3>
                        <p data-translate="feature1_text">Monitor your cash flow effortlessly with our intuitive system.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h3 data-translate="feature2_title">Detailed Reports</h3>
                        <p data-translate="feature2_text">Gain insights into your financial habits with in-depth reports.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h3 data-translate="feature3_title">Smart Alerts</h3>
                        <p data-translate="feature3_text">Stay informed with timely notifications and reminders.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="about">
            <div class="container">
                <div class="section-title">
                    <h2 data-translate="about_title">About MoneyWise</h2>
                </div>
                <div class="about-content">
                    <p data-translate="about_text">MoneyWise is your trusted partner in achieving financial independence. Our mission is to provide intuitive tools that simplify budgeting, expense tracking, and financial planning. With a focus on user experience, we combine cutting-edge technology with a sleek, modern design to empower users worldwide to take control of their finances.</p>
                </div>
            </div>
        </section>

        <section id="contact" class="contact">
            <div class="container">
                <div class="section-title">
                    <h2 data-translate="contact_title">Contact Us</h2>
                </div>
                <form class="contact-form">
                    <input type="text" placeholder="Your Name" data-translate-placeholder="name_placeholder" required>
                    <input type="email" placeholder="Your Email" data-translate-placeholder="email_placeholder" required>
                    <textarea placeholder="Your Message" data-translate-placeholder="message_placeholder" rows="5" required></textarea>
                    <button type="submit" data-translate="submit">Send Message</button>
                </form>
            </div>
        </section>

        <section class="cta-section">
            <div class="container">
                <div class="cta-content">
                    <h2 data-translate="cta_title">Ready to Master Your Finances?</h2>
                    <p data-translate="cta_text">Join thousands of users saving more and achieving their financial goals with MoneyWise.</p>
                    <br>
                    <br>
                    <br>
                    <a href="register.php" class="cta-btn" data-translate="get_started">Get Started - It's Free!</a>
                </div>
            </div>
        </section>
    </div>

    <script>
        const translations = {
            en: {
                title: "MoneyWise - Personal Finance Manager",
                nav_features: "Features",
                nav_about: "About",
                nav_contact: "Contact",
                hero1_title: "Take Control of Your Finances",
                hero1_text: "MoneyWise empowers you to track expenses, create budgets, and achieve financial freedom.",
                hero2_title: "Smart Budgeting",
                hero2_text: "Create budgets, monitor spending, and stay on track with ease.",
                features_title: "Powerful Features",
                feature1_title: "Income & Expense Tracking",
                feature1_text: "Monitor your cash flow effortlessly with our intuitive system.",
                feature2_title: "Detailed Reports",
                feature2_text: "Gain insights into your financial habits with in-depth reports.",
                feature3_title: "Smart Alerts",
                feature3_text: "Stay informed with timely notifications and reminders.",
                about_title: "About MoneyWise",
                about_text: "MoneyWise is your trusted partner in achieving financial independence. Our mission is to provide intuitive tools that simplify budgeting, expense tracking, and financial planning. With a focus on user experience, we combine cutting-edge technology with a sleek, modern design to empower users worldwide to take control of their finances.",
                contact_title: "Contact Us",
                name_placeholder: "Your Name",
                email_placeholder: "Your Email",
                message_placeholder: "Your Message",
                submit: "Send Message",
                cta_title: "Ready to Master Your Finances?",
                cta_text: "Join thousands of users saving more and achieving their financial goals with MoneyWise.",
                get_started: "Get Started Free"
            },
            es: {
                title: "MoneyWise - Gestor Financiero Personal",
                nav_features: "Funciones",
                nav_about: "Acerca de",
                nav_contact: "Contacto",
                hero1_title: "Toma el Control de Tus Finanzas",
                hero1_text: "MoneyWise te permite rastrear gastos, crear presupuestos y alcanzar la libertad financiera.",
                hero2_title: "Presupuestos Inteligentes",
                hero2_text: "Crea presupuestos, monitorea gastos y mantente en el camino fácilmente.",
                features_title: "Funciones Poderosas",
                feature1_title: "Seguimiento de Ingresos y Gastos",
                feature1_text: "Monitorea tu flujo de efectivo fácilmente con nuestro sistema intuitivo.",
                feature2_title: "Reportes Detallados",
                feature2_text: "Obtén información sobre tus hábitos financieros con reportes detallados.",
                feature3_title: "Alertas Inteligentes",
                feature3_text: "Mantente informado con notificaciones y recordatorios oportunos.",
                about_title: "Acerca de MoneyWise",
                about_text: "MoneyWise es tu aliado confiable para alcanzar la independencia financiera. Nuestra misión es proporcionar herramientas intuitivas que simplifiquen la presupuestación, el seguimiento de gastos y la planificación financiera. Con un enfoque en la experiencia del usuario, combinamos tecnología de vanguardia con un diseño moderno y elegante para empoderar a usuarios de todo el mundo a tomar el control de sus finanzas.",
                contact_title: "Contáctanos",
                name_placeholder: "Tu Nombre",
                email_placeholder: "Tu Correo Electrónico",
                message_placeholder: "Tu Mensaje",
                submit: "Enviar Mensaje",
                cta_title: "¿Listo para Dominar Tus Finanzas?",
                cta_text: "Únete a miles de usuarios que ahorran más y alcanzan sus metas financieras con MoneyWise.",
                get_started: "Comienza Gratis"
            },
            fr: {
                title: "MoneyWise - Gestionnaire Financier Personnel",
                nav_features: "Fonctionnalités",
                nav_about: "À Propos",
                nav_contact: "Contact",
                hero1_title: "Prenez le Contrôle de Vos Finances",
                hero1_text: "MoneyWise vous permet de suivre vos dépenses, créer des budgets et atteindre la liberté financière.",
                hero2_title: "Budgétisation Intelligente",
                hero2_text: "Créez des budgets, suivez vos dépenses et restez sur la bonne voie facilement.",
                features_title: "Fonctionnalités Puissantes",
                feature1_title: "Suivi des Revenus et Dépenses",
                feature1_text: "Surveillez votre flux de trésorerie facilement avec notre système intuitif.",
                feature2_title: "Rapports Détaillés",
                feature2_text: "Obtenez des informations sur vos habitudes financières avec des rapports détaillés.",
                feature3_title: "Alertes Intelligentes",
                feature3_text: "Restez informé avec des notifications et rappels opportuns.",
                about_title: "À Propos de MoneyWise",
                about_text: "MoneyWise est votre partenaire de confiance pour atteindre l'indépendance financière. Notre mission est de fournir des outils intuitifs qui simplifient la budgétisation, le suivi des dépenses et la planification financière. En mettant l'accent sur l'expérience utilisateur, nous combinons une technologie de pointe avec un design moderne et élégant pour permettre aux utilisateurs du monde entier de prendre le contrôle de leurs finances.",
                contact_title: "Contactez-Nous",
                name_placeholder: "Votre Nom",
                email_placeholder: "Votre Email",
                message_placeholder: "Votre Message",
                submit: "Envoyer le Message",
                cta_title: "Prêt à Maîtriser Vos Finances ?",
                cta_text: "Rejoignez des milliers d'utilisateurs qui économisent plus et atteignent leurs objectifs financiers avec MoneyWise.",
                get_started: "Commencez Gratuitement"
            },
            de: {
                title: "MoneyWise - Persönlicher Finanzmanager",
                nav_features: "Funktionen",
                nav_about: "Über Uns",
                nav_contact: "Kontakt",
                hero1_title: "Übernimm die Kontrolle über deine Finanzen",
                hero1_text: "MoneyWise befähigt dich, Ausgaben zu verfolgen, Budgets zu erstellen und finanzielle Freiheit zu erreichen.",
                hero2_title: "Intelligentes Budgetieren",
                hero2_text: "Erstelle Budgets, überwache Ausgaben und bleibe mühelos auf Kurs.",
                features_title: "Leistungsstarke Funktionen",
                feature1_title: "Einnahmen- und Ausgabenverfolgung",
                feature1_text: "Überwache deinen Cashflow mühelos mit unserem intuitiven System.",
                feature2_title: "Detaillierte Berichte",
                feature2_text: "Erhalte Einblicke in deine finanziellen Gewohnheiten mit detaillierten Berichten.",
                feature3_title: "Intelligente Benachrichtigungen",
                feature3_text: "Bleibe mit rechtzeitigen Benachrichtigungen und Erinnerungen informiert.",
                about_title: "Über MoneyWise",
                about_text: "MoneyWise ist dein vertrauenswürdiger Partner, um finanzielle Unabhängigkeit zu erreichen. Unsere Mission ist es, intuitive Tools bereitzustellen, die Budgetierung, Ausgabenverfolgung und Finanzplanung vereinfachen. Mit Fokus auf Benutzererfahrung kombinieren wir modernste Technologie mit einem schlanken, modernen Design, um Nutzer weltweit zu befähigen, die Kontrolle über ihre Finanzen zu übernehmen.",
                contact_title: "Kontaktiere Uns",
                name_placeholder: "Dein Name",
                email_placeholder: "Deine E-Mail",
                message_placeholder: "Deine Nachricht",
                submit: "Nachricht Senden",
                cta_title: "Bereit, deine Finanzen zu meistern?",
                cta_text: "Schließe dich Tausenden von Nutzern an, die mehr sparen und ihre finanziellen Ziele mit MoneyWise erreichen.",
                get_started: "Kostenlos starten"
            },
            zh: {
                title: "MoneyWise - 个人财务管理",
                nav_features: "功能",
                nav_about: "关于",
                nav_contact: "联系我们",
                hero1_title: "掌控你的财务",
                hero1_text: "MoneyWise 帮助你追踪支出、创建预算并实现财务自由。",
                hero2_title: "智能预算",
                hero2_text: "创建预算，监控支出，轻松保持正轨。",
                features_title: "强大功能",
                feature1_title: "收入与支出追踪",
                feature1_text: "通过我们直观的系统轻松监控你的现金流。",
                feature2_title: "详细报告",
                feature2_text: "通过详细报告了解你的财务习惯。",
                feature3_title: "智能提醒",
                feature3_text: "通过及时的通知和提醒保持信息更新。",
                about_title: "关于 MoneyWise",
                about_text: "MoneyWise 是你实现财务独立的可靠伙伴。我们的使命是提供直观的工具，简化预算、支出追踪和财务规划。我们注重用户体验，结合尖端技术和时尚的现代设计，赋能全球用户掌控他们的财务。",
                contact_title: "联系我们",
                name_placeholder: "你的名字",
                email_placeholder: "你的邮箱",
                message_placeholder: "你的消息",
                submit: "发送消息",
                cta_title: "准备好掌控你的财务了吗？",
                cta_text: "加入数千名用户，通过 MoneyWise 节省更多并实现财务目标。",
                get_started: "免费开始"
            },
            hi: {
                title: "मनीवाइज - व्यक्तिगत वित्त प्रबंधक",
                nav_features: "विशेषताएँ",
                nav_about: "हमारे बारे में",
                nav_contact: "संपर्क करें",
                hero1_title: "अपने वित्त पर नियंत्रण रखें",
                hero1_text: "मनीवाइज आपको खर्चों को ट्रैक करने, बजट बनाने और वित्तीय स्वतंत्रता प्राप्त करने की शक्ति देता है।",
                hero2_title: "स्मार्ट बजटिंग",
                hero2_text: "बजट बनाएं, खर्चों की निगरानी करें और आसानी से सही रास्ते पर रहें।",
                features_title: "शक्तिशाली विशेषताएँ",
                feature1_title: "आय और व्यय ट्रैकिंग",
                feature1_text: "हमारे सहज प्रणाली के साथ आसानी से अपने नकदी प्रवाह की निगरानी करें।",
                feature2_title: "विस्तृत रिपोर्ट",
                feature2_text: "विस्तृत रिपोर्ट के साथ अपनी वित्तीय आदतों में अंतर्दृष्टि प्राप्त करें।",
                feature3_title: "स्मार्ट अलर्ट",
                feature3_text: "समय पर सूचनाओं और रिमाइंडर के साथ सूचित रहें।",
                about_title: "मनीवाइज के बारे में",
                about_text: "मनीवाइज वित्तीय स्वतंत्रता प्राप्त करने के लिए आपका विश्वसनीय साथी है। हमारा मिशन सहज उपकरण प्रदान करना है जो बजटिंग, व्यय ट्रैकिंग और वित्तीय नियोजन को सरल बनाते हैं। उपयोगकर्ता अनुभव पर ध्यान केंद्रित करते हुए, हम अत्याधुनिक तकनीक को आकर्षक, आधुनिक डिज़ाइन के साथ जोड़ते हैं ताकि दुनिया भर के उपयोगकर्ता अपने वित्त पर नियंत्रण रख सकें।",
                contact_title: "हमसे संपर्क करें",
                name_placeholder: "आपका नाम",
                email_placeholder: "आपका ईमेल",
                message_placeholder: "आपका संदेश",
                submit: "संदेश भेजें",
                cta_title: "क्या आप अपने वित्त को मास्टर करने के लिए तैयार हैं?",
                cta_text: "हजारों उपयोगकर्ताओं के साथ शामिल हों जो मनीवाइज के साथ अधिक बचत कर रहे हैं और अपने वित्तीय लक्ष्यों को प्राप्त कर रहे हैं।",
                get_started: "मुफ्त शुरू करें"
            },
            ur: {
                title: "مانی وائز - ذاتی مالیاتی مینیجر",
                nav_features: "خصوصیات",
                nav_about: "ہمارے بارے میں",
                nav_contact: "رابطہ کریں",
                hero1_title: "اپنے مالیات پر قابو پائیں",
                hero1_text: "مانی وائز آپ کو اخراجات کو ٹریک کرنے، بجٹ بنانے اور مالی آزادی حاصل کرنے کی طاقت دیتا ہے۔",
                hero2_title: "سمارٹ بجٹنگ",
                hero2_text: "بجٹ بنائیں، اخراجات کی نگرانی کریں اور آسانی سے درست راستے پر رہیں۔",
                features_title: "طاقتور خصوصیات",
                feature1_title: "آمدنی اور اخراجات کی ٹریکنگ",
                feature1_text: "ہمارے بدیہی نظام کے ساتھ اپنے نقد بہاؤ کی آسانی سے نگرانی کریں۔",
                feature2_title: "تفصیلی رپورٹس",
                feature2_text: "تفصیلی رپورٹس کے ساتھ اپنی مالیاتی عادات کے بارے میں بصیرت حاصل کریں۔",
                feature3_title: "سمارٹ الرٹس",
                feature3_text: "بروقت اطلاعات اور یاد دہانیوں کے ساتھ باخبر رہیں۔",
                about_title: "مانی وائز کے بارے میں",
                about_text: "مانی وائز مالیاتی آزادی حاصل کرنے کے لیے آپ کا قابل اعتماد پارٹنر ہے۔ ہمارا مشن بدیہی ٹولز فراہم کرنا ہے جو بجٹنگ، اخراجات کی ٹریکنگ اور مالیاتی منصوبہ بندی کو آسان بناتے ہیں۔ صارف کے تجربے پر توجہ دیتے ہوئے، ہم جدید ٹیکنالوجی کو چیکنا، جدید ڈیزائن کے ساتھ ملاتے ہیں تاکہ دنیا بھر کے صارفین اپنے مالیات پر قابو پا سکیں۔",
                contact_title: "ہم سے رابطہ کریں",
                name_placeholder: "آپ کا نام",
                email_placeholder: "آپ کا ای میل",
                message_placeholder: "آپ کا پیغام",
                submit: "پیغام بھیجیں",
                cta_title: "کیا آپ اپنے مالیات پر عبور حاصل کرنے کے لیے تیار ہیں؟",
                cta_text: "ہزاروں صارفین کے ساتھ شامل ہوں جو مانی وائز کے ساتھ زیادہ بچت کر رہے ہیں اور اپنے مالیاتی اہداف حاصل کر رہے ہیں۔",
                get_started: "مفت شروع کریں"
            },
            ar: {
                title: "MoneyWise - مدير الشؤون المالية الشخصية",
                nav_features: "الميزات",
                nav_about: "معلومات عنا",
                nav_contact: "اتصل بنا",
                hero1_title: "تحكم في أموالك",
                hero1_text: "MoneyWise يمكّنك من تتبع النفقات، إنشاء الميزانيات، وتحقيق الحرية المالية.",
                hero2_title: "إعداد الميزانية الذكية",
                hero2_text: "أنشئ ميزانيات، راقب الإنفاق، وابقَ على المسار الصحيح بسهولة.",
                features_title: "ميزات قوية",
                feature1_title: "تتبع الدخل والنفقات",
                feature1_text: "راقب تدفقاتك النقدية بسهولة مع نظامنا البديهي.",
                feature2_title: "تقارير مفصلة",
                feature2_text: "احصل على رؤى حول عاداتك المالية مع تقارير مفصلة.",
                feature3_title: "تنبيهات ذكية",
                feature3_text: "ابقَ على اطلاع مع الإشعارات والتذكيرات في الوقت المناسب.",
                about_title: "عن MoneyWise",
                about_text: "MoneyWise هو شريكك الموثوق لتحقيق الاستقلال المالي. مهمتنا هي توفير أدوات بديهية تبسط إعداد الميزانية، تتبع النفقات، والتخطيط المالي. مع التركيز على تجربة المستخدم، نحن نجمع بين التكنولوجيا المتطورة والتصميم العصري الأنيق لتمكين المستخدمين في جميع أنحاء العالم من التحكم في أموالهم.",
                contact_title: "اتصل بنا",
                name_placeholder: "اسمك",
                email_placeholder: "بريدك الإلكتروني",
                message_placeholder: "رسالتك",
                submit: "إرسال الرسالة",
                cta_title: "هل أنت جاهز لإتقان أموالك؟",
                cta_text: "انضم إلى آلاف المستخدمين الذين يوفرون أكثر ويحققون أهدافهم المالية مع MoneyWise.",
                get_started: "ابدأ مجانًا"
            },
            pt: {
                title: "MoneyWise - Gerenciador Financeiro Pessoal",
                nav_features: "Funcionalidades",
                nav_about: "Sobre",
                nav_contact: "Contato",
                hero1_title: "Assuma o Controle de Suas Finanças",
                hero1_text: "O MoneyWise permite rastrear despesas, criar orçamentos e alcançar a liberdade financeira.",
                hero2_title: "Orçamento Inteligente",
                hero2_text: "Crie orçamentos, monitore gastos e mantenha-se no caminho com facilidade.",
                features_title: "Funcionalidades Poderosas",
                feature1_title: "Rastreamento de Receitas e Despesas",
                feature1_text: "Monitore seu fluxo de caixa sem esforço com nosso sistema intuitivo.",
                feature2_title: "Relatórios Detalhados",
                feature2_text: "Obtenha insights sobre seus hábitos financeiros com relatórios detalhados.",
                feature3_title: "Alertas Inteligentes",
                feature3_text: "Mantenha-se informado com notificações e lembretes oportunos.",
                about_title: "Sobre o MoneyWise",
                about_text: "O MoneyWise é seu parceiro confiável para alcançar a independência financeira. Nossa missão é fornecer ferramentas intuitivas que simplifiquem a elaboração de orçamentos, o rastreamento de despesas e o planejamento financeiro. Com foco na experiência do usuário, combinamos tecnologia de ponta com um design moderno e elegante para capacitar usuários em todo o mundo a assumir o controle de suas finanças.",
                contact_title: "Contate-Nos",
                name_placeholder: "Seu Nome",
                email_placeholder: "Seu E-mail",
                message_placeholder: "Sua Mensagem",
                submit: "Enviar Mensagem",
                cta_title: "Pronto para Dominar Suas Finanças?",
                cta_text: "Junte-se a milhares de usuários que estão economizando mais e alcançando seus objetivos financeiros com o MoneyWise.",
                get_started: "Comece Grátis"
            },
            ru: {
                title: "MoneyWise - Персональный Финансовый Менеджер",
                nav_features: "Функции",
                nav_about: "О нас",
                nav_contact: "Связаться с нами",
                hero1_title: "Возьмите под контроль свои финансы",
                hero1_text: "MoneyWise помогает отслеживать расходы, создавать бюджеты и достигать финансовой свободы.",
                hero2_title: "Умное Бюджетирование",
                hero2_text: "Создавайте бюджеты, следите за расходами и легко оставайтесь на правильном пути.",
                features_title: "Мощные Функции",
                feature1_title: "Отслеживание Доходов и Расходов",
                feature1_text: "Легко отслеживайте денежный поток с помощью нашей интуитивно понятной системы.",
                feature2_title: "Детализированные Отчеты",
                feature2_text: "Получите представление о своих финансовых привычках с помощью подробных отчетов.",
                feature3_title: "Умные Оповещения",
                feature3_text: "Оставайтесь в курсе с своевременными уведомлениями и напоминаниями.",
                about_title: "О MoneyWise",
                about_text: "MoneyWise — ваш надежный партнер в достижении финансовой независимости. Наша миссия — предоставить интуитивно понятные инструменты, которые упрощают составление бюджета, отслеживание расходов и финансовое планирование. Сосредоточившись на пользовательском опыте, мы сочетаем передовые технологии с элегантным современным дизайном, чтобы помочь пользователям по всему миру взять под контроль свои финансы.",
                contact_title: "Свяжитесь с нами",
                name_placeholder: "Ваше Имя",
                email_placeholder: "Ваш Email",
                message_placeholder: "Ваше Сообщение",
                submit: "Отправить Сообщение",
                cta_title: "Готовы овладеть своими финансами?",
                cta_text: "Присоединяйтесь к тысячам пользователей, которые экономят больше и достигают своих финансовых целей с MoneyWise.",
                get_started: "Начать Бесплатно"
            },
            ja: {
                title: "MoneyWise - 個人財務マネージャー",
                nav_features: "機能",
                nav_about: "概要",
                nav_contact: "お問い合わせ",
                hero1_title: "あなたの財務をコントロール",
                hero1_text: "MoneyWiseは、支出の追跡、予算の作成、財務の自由を達成する力を与えます。",
                hero2_title: "スマートな予算編成",
                hero2_text: "予算を作成し、支出を監視し、簡単に軌道に乗ります。",
                features_title: "強力な機能",
                feature1_title: "収入と支出の追跡",
                feature1_text: "直感的なシステムでキャッシュフローを簡単に監視します。",
                feature2_title: "詳細なレポート",
                feature2_text: "詳細なレポートであなたの財務習慣に関する洞察を得ます。",
                feature3_title: "スマートアラート",
                feature3_text: "タイムリーな通知とリマインダーで常に情報を得ます。",
                about_title: "MoneyWiseについて",
                about_text: "MoneyWiseは、財務の独立を達成するための信頼できるパートナーです。私たちの使命は、予算編成、支出追跡、財務計画を簡素化する直感的なツールを提供することです。ユーザーエクスペリエンスに重点を置き、最新のテクノロジーと洗練されたモダンなデザインを組み合わせて、世界中のユーザーが自分の財務をコントロールできるようにします。",
                contact_title: "お問い合わせ",
                name_placeholder: "お名前",
                email_placeholder: "あなたのメール",
                message_placeholder: "あなたのメッセージ",
                submit: "メッセージを送信",
                cta_title: "財務をマスターする準備はできていますか？",
                cta_text: "MoneyWiseでより多くを節約し、財務目標を達成している何千ものユーザーに加わりましょう。",
                get_started: "無料で始める"
            },
            ko: {
                title: "MoneyWise - 개인 재무 관리자",
                nav_features: "기능",
                nav_about: "소개",
                nav_contact: "문의하기",
                hero1_title: "재정을 장악하세요",
                hero1_text: "MoneyWise는 지출 추적, 예산 작성, 재정 자유 달성을 가능하게 합니다.",
                hero2_title: "스마트 예산 관리",
                hero2_text: "예산을 작성하고, 지출을 모니터링하며, 쉽게 올바른 길을 유지하세요.",
                features_title: "강력한 기능",
                feature1_title: "수입 및 지출 추적",
                feature1_text: "직관적인 시스템으로 현금 흐름을 쉽게 모니터링하세요.",
                feature2_title: "상세 보고서",
                feature2_text: "상세 보고서를 통해 재정 습관에 대한 통찰력을 얻으세요。",
                feature3_title: "스마트 알림",
                feature3_text: "적시의 알림과 리마인더로 정보를 유지하세요。",
                about_title: "MoneyWise 소개",
                about_text: "MoneyWise는 재정 독립을 달성하기 위한 신뢰할 수 있는 파트너입니다. 우리의 사명은 예산 편성, 지출 추적, 재정 계획을 단순화하는 직관적인 도구를 제공하는 것입니다. 사용자 경험에 중점을 두고 최첨단 기술과 세련된 현대적인 디자인을 결합하여 전 세계 사용자가 자신의 재정을 장악할 수 있도록 합니다.",
                contact_title: "문의하기",
                name_placeholder: "이름",
                email_placeholder: "이메일",
                message_placeholder: "메시지",
                submit: "메시지 보내기",
                cta_title: "재정을 마스터할 준비가 되셨나요?",
                cta_text: "MoneyWise로 더 많이 절약하고 재정 목표를 달성하는 수천 명의 사용자와 함께하세요.",
                get_started: "무료로 시작하기"
            },
            it: {
                title: "MoneyWise - Gestore Finanziario Personale",
                nav_features: "Funzionalità",
                nav_about: "Chi Siamo",
                nav_contact: "Contattaci",
                hero1_title: "Prendi il Controllo delle Tue Finanze",
                hero1_text: "MoneyWise ti consente di tracciare le spese, creare budget e raggiungere la libertà finanziaria.",
                hero2_title: "Budgeting Intelligente",
                hero2_text: "Crea budget, monitora le spese e mantieniti sulla strada giusta con facilità.",
                features_title: "Funzionalità Potenti",
                feature1_title: "Tracciamento di Entrate e Uscite",
                feature1_text: "Monitora il tuo flusso di cassa senza sforzo con il nostro sistema intuitivo.",
                feature2_title: "Report Dettagliati",
                feature2_text: "Ottieni informazioni sulle tue abitudini finanziarie con report dettagliati.",
                feature3_title: "Avvisi Intelligenti",
                feature3_text: "Rimani informato con notifiche e promemoria tempestivi.",
                about_title: "Chi è MoneyWise",
                about_text: "MoneyWise è il tuo partner di fiducia per raggiungere l'indipendenza finanziaria. La nostra missione è fornire strumenti intuitivi che semplificano la creazione di budget, il monitoraggio delle spese e la pianificazione finanziaria. Con un focus sull'esperienza utente, combiniamo tecnologia all'avanguardia con un design moderno ed elegante per consentire agli utenti di tutto il mondo di prendere il controllo delle proprie finanze.",
                contact_title: "Contattaci",
                name_placeholder: "Il Tuo Nome",
                email_placeholder: "La Tua Email",
                message_placeholder: "Il Tuo Messaggio",
                submit: "Invia Messaggio",
                cta_title: "Pronto a Dominare le Tue Finanze?",
                cta_text: "Unisciti a migliaia di utenti che risparmiano di più e raggiungono i loro obiettivi finanziari con MoneyWise.",
                get_started: "Inizia Gratis"
            },
            nl: {
                title: "MoneyWise - Persoonlijke Financiële Manager",
                nav_features: "Functies",
                nav_about: "Over Ons",
                nav_contact: "Contact",
                hero1_title: "Neem Controle over je Financiën",
                hero1_text: "MoneyWise stelt je in staat om uitgaven te volgen, budgetten te maken en financiële vrijheid te bereiken.",
                hero2_title: "Slim Budgetteren",
                hero2_text: "Maak budgetten, volg uitgaven en blijf moeiteloos op koers.",
                features_title: "Krachtige Functies",
                feature1_title: "Inkomsten- en Uitgavenregistratie",
                feature1_text: "Volg je cashflow moeiteloos met ons intuïtieve systeem.",
                feature2_title: "Gedetailleerde Rapporten",
                feature2_text: "Krijg inzicht in je financiële gewoonten met gedetailleerde rapporten.",
                feature3_title: "Slimme Meldingen",
                feature3_text: "Blijf geïnformeerd met tijdige meldingen en herinneringen.",
                about_title: "Over MoneyWise",
                about_text: "MoneyWise is je vertrouwde partner om financiële onafhankelijkheid te bereiken. Onze missie is om intuïtieve tools te bieden die budgetteren, uitgaven volgen en financiële planning vereenvoudigen. Met een focus op gebruikerservaring combineren we geavanceerde technologie met een strak, modern design om gebruikers wereldwijd in staat te stellen controle over hun financiën te krijgen.",
                contact_title: "Neem Contact Op",
                name_placeholder: "Je Naam",
                email_placeholder: "Je E-mail",
                message_placeholder: "Je Bericht",
                submit: "Bericht Versturen",
                cta_title: "Klaar om je Financiën te Beheersen?",
                cta_text: "Sluit je aan bij duizenden gebruikers die meer sparen en hun financiële doelen bereiken met MoneyWise.",
                get_started: "Gratis Beginnen"
            },
            sv: {
                title: "MoneyWise - Personlig Finansiell Förvaltare",
                nav_features: "Funktioner",
                nav_about: "Om Oss",
                nav_contact: "Kontakta Oss",
                hero1_title: "Ta Kontroll över din Ekonomi",
                hero1_text: "MoneyWise gör det möjligt för dig att spåra utgifter, skapa budgetar och uppnå ekonomisk frihet.",
                hero2_title: "Smart Budgetering",
                hero2_text: "Skapa budgetar, övervaka utgifter och håll dig på rätt spår med lätthet.",
                features_title: "Kraftfulla Funktioner",
                feature1_title: "Inkomst- och Utgiftsspårning",
                feature1_text: "Övervaka ditt kassaflöde utan ansträngning med vårt intuitiva system.",
                feature2_title: "Detaljerade Rapporter",
                feature2_text: "Få insikter om dina ekonomiska vanor med detaljerade rapporter.",
                feature3_title: "Smarta Aviseringar",
                feature3_text: "Håll dig informerad med snabba aviseringar och påminnelser.",
                about_title: "Om MoneyWise",
                about_text: "MoneyWise är din pålitliga partner för att uppnå ekonomiskt oberoende. Vårt uppdrag är att tillhandahålla intuitiva verktyg som förenklar budgetering, spårning av utgifter och ekonomisk planering. Med fokus på användarupplevelse kombinerar vi toppmodern teknik med en elegant, modern design för att ge användare världen över möjlighet att ta kontroll över sin ekonomi.",
                contact_title: "Kontakta Oss",
                name_placeholder: "Ditt Namn",
                email_placeholder: "Din E-post",
                message_placeholder: "Ditt Meddelande",
                submit: "Skicka Meddelande",
                cta_title: "Redo att Bemästra din Ekonomi?",
                cta_text: "Gå med tusentals användare som sparar mer och uppnår sina ekonomiska mål med MoneyWise.",
                get_started: "Börja Gratis"
            },
            tr: {
                title: "MoneyWise - Kişisel Finans Yöneticisi",
                nav_features: "Özellikler",
                nav_about: "Hakkımızda",
                nav_contact: "İletişim",
                hero1_title: "Finanslarınızı Kontrol Altına Alın",
                hero1_text: "MoneyWise, harcamaları takip etmenize, bütçe oluşturmanıza ve finansal özgürlüğe ulaşmanıza olanak tanır.",
                hero2_title: "Akıllı Bütçeleme",
                hero2_text: "Bütçe oluşturun, harcamaları izleyin ve kolayca doğru yolda kalın.",
                features_title: "Güçlü Özellikler",
                feature1_title: "Gelir ve Gider Takibi",
                feature1_text: "Sezgisel sistemimizle nakit akışınızı zahmetsizce izleyin.",
                feature2_title: "Ayrıntılı Raporlar",
                feature2_text: "Ayrıntılı raporlarla finansal alışkanlıklarınız hakkında bilgi edinin.",
                feature3_title: "Akıllı Uyarılar",
                feature3_text: "Zamanında bildirimler ve hatırlatıcılarla bilgili kalın.",
                about_title: "MoneyWise Hakkında",
                about_text: "MoneyWise, finansal bağımsızlık elde etmek için güvenilir ortağınızdır. Misyonumuz, bütçeleme, harcama takibi ve finansal planlamayı basitleştiren sezgisel araçlar sağlamaktır. Kullanıcı deneyimine odaklanarak, en son teknolojiyi şık ve modern bir tasarımla birleştirerek dünya çapındaki kullanıcıların finanslarını kontrol altına almasını sağlıyoruz.",
                contact_title: "Bize Ulaşın",
                name_placeholder: "Adınız",
                email_placeholder: "E-postanız",
                message_placeholder: "Mesajınız",
                submit: "Mesaj Gönder",
                cta_title: "Finanslarınızı Yönetmeye Hazır mısınız?",
                cta_text: "MoneyWise ile daha fazla tasarruf eden ve finansal hedeflerine ulaşan binlerce kullanıcıya katılın.",
                get_started: "Ücretsiz Başlayın"
            },
            pl: {
                title: "MoneyWise - Osobisty Menedżer Finansów",
                nav_features: "Funkcje",
                nav_about: "O Nas",
                nav_contact: "Kontakt",
                hero1_title: "Przejmij Kontrolę nad Swoimi Finansami",
                hero1_text: "MoneyWise umożliwia śledzenie wydatków, tworzenie budżetów i osiąganie wolności finansowej.",
                hero2_title: "Inteligentne Budżetowanie",
                hero2_text: "Twórz budżety, monitoruj wydatki i z łatwością trzymaj się właściwej ścieżki.",
                features_title: "Potężne Funkcje",
                feature1_title: "Śledzenie Dochodów i Wydatków",
                feature1_text: "Z łatwością monitoruj przepływ gotówki dzięki naszemu intuicyjnemu systemowi.",
                feature2_title: "Szczegółowe Raporty",
                feature2_text: "Zdobądź wgląd w swoje nawyki finansowe dzięki szczegółowym raportom.",
                feature3_title: "Inteligentne Powiadomienia",
                feature3_text: "Bądź na bieżąco dzięki szybkim powiadomieniom i przypomnieniom.",
                about_title: "O MoneyWise",
                about_text: "MoneyWise to twój zaufany partner w osiąganiu niezależności finansowej. Naszą misją jest dostarczanie intuicyjnych narzędzi, które upraszczają budżetowanie, śledzenie wydatków i planowanie finansowe. Skupiając się na doświadczeniu użytkownika, łączymy najnowocześniejszą technologię z eleganckim, nowoczesnym designem, aby umożliwić użytkownikom na całym świecie przejęcie kontroli nad swoimi finansami.",
                contact_title: "Skontaktuj się z Nami",
                name_placeholder: "Twoje Imię",
                email_placeholder: "Twój E-mail",
                message_placeholder: "Twoja Wiadomość",
                submit: "Wyślij Wiadomość",
                cta_title: "Gotowy, by Zapanować nad Swoimi Finansami?",
                cta_text: "Dołącz do tysięcy użytkowników, którzy oszczędzają więcej i osiągają swoje cele finansowe z MoneyWise.",
                get_started: "Zacznij Za Darmo"
            },
            id: {
                title: "MoneyWise - Pengelola Keuangan Pribadi",
                nav_features: "Fitur",
                nav_about: "Tentang Kami",
                nav_contact: "Hubungi Kami",
                hero1_title: "Kendalikan Keuangan Anda",
                hero1_text: "MoneyWise memberdayakan Anda untuk melacak pengeluaran, membuat anggaran, dan mencapai kebebasan finansial.",
                hero2_title: "Penganggaran Cerdas",
                hero2_text: "Buat anggaran, pantau pengeluaran, dan tetap berada di jalur dengan mudah.",
                features_title: "Fitur Kuat",
                feature1_title: "Pelacakan Pendapatan dan Pengeluaran",
                feature1_text: "Pantau arus kas Anda dengan mudah menggunakan sistem intuitif kami.",
                feature2_title: "Laporan Terperinci",
                feature2_text: "Dapatkan wawasan tentang kebiasaan keuangan Anda dengan laporan terperinci.",
                feature3_title: "Peringatan Cerdas",
                feature3_text: "Tetap terinformasi dengan pemberitahuan dan pengingat tepat waktu.",
                about_title: "Tentang MoneyWise",
                about_text: "MoneyWise adalah mitra tepercaya Anda untuk mencapai kemandirian finansial. Misi kami adalah menyediakan alat intuitif yang menyederhanakan penganggaran, pelacakan pengeluaran, dan perencanaan keuangan. Dengan fokus pada pengalaman pengguna, kami menggabungkan teknologi mutakhir dengan desain modern yang elegan untuk memberdayakan pengguna di seluruh dunia untuk mengendalikan keuangan mereka.",
                contact_title: "Hubungi Kami",
                name_placeholder: "Nama Anda",
                email_placeholder: "Email Anda",
                message_placeholder: "Pesan Anda",
                submit: "Kirim Pesan",
                cta_title: "Siap Menguasai Keuangan Anda?",
                cta_text: "Bergabunglah dengan ribuan pengguna yang menghemat lebih banyak dan mencapai tujuan keuangan mereka dengan MoneyWise.",
                get_started: "Mulai Gratis"
            },
            bn: {
                title: "মানিওয়াইজ - ব্যক্তিগত আর্থিক ব্যবস্থাপক",
                nav_features: "বৈশিষ্ট্য",
                nav_about: "আমাদের সম্পর্কে",
                nav_contact: "যোগাযোগ",
                hero1_title: "আপনার আর্থিক নিয়ন্ত্রণ নিন",
                hero1_text: "মানিওয়াইজ আপনাকে খরচ ট্র্যাক করতে, বাজেট তৈরি করতে এবং আর্থিক স্বাধীনতা অর্জন করতে সক্ষম করে।",
                hero2_title: "স্মার্ট বাজেটিং",
                hero2_text: "বাজেট তৈরি করুন, খরচ পর্যবেক্ষণ করুন এবং সহজে সঠিক পথে থাকুন।",
                features_title: "শক্তিশালী বৈশিষ্ট্য",
                feature1_title: "আয় এবং ব্যয় ট্র্যাকিং",
                feature1_text: "আমাদের স্বজ্ঞাত সিস্টেমের সাথে সহজে আপনার নগদ প্রবাহ পর্যবেক্ষণ করুন।",
                feature2_title: "বিস্তারিত রিপোর্ট",
                feature2_text: "বিস্তারিত রিপোর্টের মাধ্যমে আপনার আর্থিক অভ্যাস সম্পর্কে অন্তর্দৃষ্টি পান।",
                feature3_title: "স্মার্ট সতর্কতা",
                feature3_text: "সময়োপযোগী বিজ্ঞপ্তি এবং অনুস্মারক সহ অবগত থাকুন।",
                about_title: "মানিওয়াইজ সম্পর্কে",
                about_text: "মানিওয়াইজ আর্থিক স্বাধীনতা অর্জনের জন্য আপনার বিশ্বস্ত সঙ্গী। আমাদের লক্ষ্য হল স্বজ্ঞাত সরঞ্জাম সরবরাহ করা যা বাজেটিং, খরচ ট্র্যাকিং এবং আর্থিক পরিকল্পনাকে সহজ করে। ব্যবহারকারীর অভিজ্ঞতার উপর ফোকাস করে, আমরা অত্যাধুনিক প্রযুক্তির সাথে মসৃণ, আধুনিক ডিজাইনের সমন্বয় করে বিশ্বজুড়ে ব্যবহারকারীদের তাদের আর্থিক নিয়ন্ত্রণে রাখতে সক্ষম করি।",
                contact_title: "যোগাযোগ করুন",
                name_placeholder: "আপনার নাম",
                email_placeholder: "আপনার ইমেল",
                message_placeholder: "আপনার বার্তা",
                submit: "বার্তা পাঠান",
                cta_title: "আপনার আর্থিক নিয়ন্ত্রণে নিতে প্রস্তুত?",
                cta_text: "মানিওয়াইজের সাথে আরও বেশি সঞ্চয় করছে এবং তাদের আর্থিক লক্ষ্য অর্জন করছে এমন হাজার হাজার ব্যবহারকারীর সাথে যোগ দিন।",
                get_started: "বিনামূল্যে শুরু করুন"
            },
            th: {
                title: "MoneyWise - ผู้จัดการการเงินส่วนบุคคล",
                nav_features: "คุณสมบัติ",
                nav_about: "เกี่ยวกับเรา",
                nav_contact: "ติดต่อเรา",
                hero1_title: "ควบคุมการเงินของคุณ",
                hero1_text: "MoneyWise ช่วยให้คุณติดตามค่าใช้จ่าย สร้างงบประมาณ และบรรลุอิสรภาพทางการเงิน",
                hero2_title: "การจัดทำงบประมาณอัจฉริยะ",
                hero2_text: "สร้างงบประมาณ ติดตามการใช้จ่าย และอยู่ในเส้นทางที่ถูกต้องได้อย่างง่ายดาย",
                features_title: "คุณสมบัติอันทรงพลัง",
                feature1_title: "การติดตามรายได้และค่าใช้จ่าย",
                feature1_text: "ตรวจสอบกระแสเงินสดของคุณได้อย่างง่ายดายด้วยระบบที่ใช้งานง่ายของเรา",
                feature2_title: "รายงานโดยละเอียด",
                feature2_text: "รับข้อมูลเชิงลึกเกี่ยวกับนิสัยทางการเงินของคุณด้วยรายงานโดยละเอียด",
                feature3_title: "การแจ้งเตือนอัจฉริยะ",
                feature3_text: "รับข้อมูลทันท่วงทีด้วยการแจ้งเตือนและการเตือนความจำ",
                about_title: "เกี่ยวกับ MoneyWise",
                about_text: "MoneyWise เป็นพันธมิตรที่เชื่อถือได้ของคุณในการบรรลุอิสรภาพทางการเงิน ภารกิจของเราคือการจัดหาเครื่องมือที่ใช้งานง่ายซึ่งทำให้การจัดทำงบประมาณ การติดตามค่าใช้จ่าย และการวางแผนทางการเงินง่ายขึ้น ด้วยการมุ่งเน้นไปที่ประสบการณ์ผู้ใช้ เราได้รวมเทคโนโลยีล้ำสมัยเข้ากับการออกแบบที่ทันสมัยและมีสไตล์เพื่อให้ผู้ใช้ทั่วโลกสามารถควบคุมการเงินของตนได้",
                contact_title: "ติดต่อเรา",
                name_placeholder: "ชื่อของคุณ",
                email_placeholder: "อีเมลของคุณ",
                message_placeholder: "ข้อความของคุณ",
                submit: "ส่งข้อความ",
                cta_title: "พร้อมที่จะควบคุมการเงินของคุณแล้วหรือยัง?",
                cta_text: "เข้าร่วมกับผู้ใช้หลายพันคนที่ประหยัดมากขึ้นและบรรลุเป้าหมายทางการเงินของพวกเขาด้วย MoneyWise",
                get_started: "เริ่มต้นฟรี"
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            let currentSlide = 0;

            function showSlide(n) {
                slides.forEach(slide => slide.classList.remove('active'));
                currentSlide = (n + slides.length) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            // Auto-play slides and transition to register page
            // const slideInterval = setInterval(() => {
            //     nextSlide();
            //     if (currentSlide === slides.length - 1) {
            //         setTimeout(() => {
            //             document.getElementById('landingContent').classList.add('fade-out');
            //             setTimeout(() => {
            //                 window.location.href = 'register.php';
            //             }, 1000);
            //         }, 3000);
            //     }
            // }, 5000);

            // Language translation
            const languageSelect = document.getElementById('languageSelect');
            languageSelect.addEventListener('change', function() {
                const lang = this.value;
                document.querySelectorAll('[data-translate]').forEach(element => {
                    const key = element.getAttribute('data-translate');
                    element.textContent = translations[lang][key] || element.textContent;
                    if (element.tagName === 'H2' && key.includes('hero')) {
                        const span = document.createElement('span');
                        span.style.color = 'var(--forest-green)';
                        span.textContent = translations[lang][key].split(' ').pop();
                        element.innerHTML = translations[lang][key].replace(span.textContent, '') + span.outerHTML;
                    }
                });
                document.querySelectorAll('[data-translate-placeholder]').forEach(element => {
                    const key = element.getAttribute('data-translate-placeholder');
                    element.placeholder = translations[lang][key] || element.placeholder;
                });
                document.documentElement.lang = lang;
                localStorage.setItem('language', lang);
            });

            // Initialize with default language
            languageSelect.value = localStorage.getItem('language') || 'en';
            languageSelect.dispatchEvent(new Event('change'));

            // Contact form submission
            const contactForm = document.querySelector('.contact-form');
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Message sent successfully!'); // Placeholder for actual submission logic
                contactForm.reset();
            });
        });
    </script>
</body>
</html>