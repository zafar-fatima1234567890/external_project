<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinFlow - Modern Financial Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #0fbcf9;
            --secondary: #4bcffa;
            --accent: #ff6b6b;
            --dark: #1a1a2e;
            --darker: #16213e;
            --light: #f8f9fa;
            --white: #ffffff;
            --text: #dfe6e9;
            --light-text: #b2bec3;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: rgba(0, 0, 0, 0.2);
            --gradient: linear-gradient(135deg, #0fbcf9, #4bcffa);
        }

        body {
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            background: var(--darker);
        }

        /* Animated Background with Glassmorphism */
        .glass-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            z-index: -2;
        }

        .animated-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #1a1a2e);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            z-index: -3;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Elements */
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: var(--glass-bg);
            backdrop-filter: blur(5px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .floating-element:nth-child(1) {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 5%;
            animation-duration: 25s;
        }

        .floating-element:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 60%;
            left: 80%;
            animation-duration: 20s;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 400px;
            height: 400px;
            top: 40%;
            left: 60%;
            animation-duration: 30s;
            animation-delay: 5s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(50px, 50px) rotate(90deg); }
            50% { transform: translate(0, 100px) rotate(180deg); }
            75% { transform: translate(-50px, 50px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            padding: 20px 0;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
        }

        header.scrolled {
            background: rgba(26, 26, 46, 0.8);
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            color: var(--white);
        }

        .logo i {
            color: var(--primary);
            margin-right: 10px;
            font-size: 32px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .language-selector {
            position: relative;
            margin-left: 20px;
        }

        .language-selector select {
            appearance: none;
            padding: 8px 40px 8px 15px;
            border-radius: 30px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            color: var(--text);
            font-weight: 500;
            cursor: pointer;
            outline: none;
            transition: all 0.3s;
            min-width: 150px;
        }

        .language-selector select:hover {
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(76, 201, 240, 0.6);
            background: rgba(255, 255, 255, 0.15);
        }

        .language-selector select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(76, 201, 240, 0.6);
        }

        .language-selector::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            pointer-events: none;
        }

        .language-selector select option {
            background: var(--dark);
            color: #fff;
            padding: 10px;
        }

        .cta-button {
            background: var(--gradient);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(15, 188, 249, 0.3);
            position: relative;
            overflow: hidden;
            margin-left: 20px;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(15, 188, 249, 0.4);
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--primary);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 100px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .hero-text {
            flex: 1;
            max-width: 600px;
            z-index: 2;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            position: relative;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
            background: linear-gradient(to right, #fff, #0fbcf9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: var(--light-text);
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .secondary-button {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            color: var(--white);
            border: 2px solid var(--glass-border);
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .secondary-button:hover {
            background: rgba(15, 188, 249, 0.1);
            border-color: var(--primary);
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: transform 0.5s, box-shadow 0.5s;
            animation: floatCard 6s ease-in-out infinite;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .glass-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .stats-card {
            width: 400px; /* Increased width */
            height: 450px; /* Increased height */
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stats-card img {
            width: 100%;
            height: 250px; /* Increased image height */
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .stats-card p {
            font-size: 1rem;
            color: var(--light-text);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(to right, #fff, #0fbcf9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            color: var(--light-text);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-card {
            text-align: center;
            padding: 40px 30px;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 188, 249, 0.1), rgba(75, 207, 250, 0.1));
            z-index: -1;
            transform: scale(0);
            transition: transform 0.5s;
            border-radius: 20px;
        }

        .feature-card:hover::before {
            transform: scale(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: var(--primary);
            transition: all 0.3s;
            border: 1px solid var(--glass-border);
        }

        .feature-card:hover .feature-icon {
            background: var(--primary);
            color: var(--white);
            transform: rotateY(180deg);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--white);
        }

        .feature-card p {
            color: var(--light-text);
            line-height: 1.6;
        }

        /* Image Gallery Section */
        .gallery-section {
            padding: 100px 0;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            height: 250px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 15px;
            transform: translateY(100%);
            transition: transform 0.3s;
            border-top: 1px solid var(--glass-border);
        }

        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
        }

        .gallery-caption h3 {
            color: var(--white);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .gallery-caption p {
            color: var(--light-text);
            font-size: 0.9rem;
        }

        /* Testimonials */
        .testimonials {
            padding: 100px 0;
            background: rgba(15, 188, 249, 0.05);
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            padding: 30px;
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 10px;
            left: 20px;
            font-size: 5rem;
            color: var(--primary);
            opacity: 0.3;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
            color: var(--text);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            border: 2px solid var(--primary);
        }

        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--white);
        }

        .author-info p {
            font-size: 0.9rem;
            color: var(--light-text);
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            text-align: center;
        }

        .cta-card {
            max-width: 700px;
            margin: 0 auto;
            padding: 50px;
            position: relative;
            overflow: hidden;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .cta-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent, 
                rgba(15, 188, 249, 0.3), 
                transparent 30%
            );
            animation: rotate 10s linear infinite;
            z-index: -1;
        }

        @keyframes rotate {
            100% {
                transform: rotate(360deg);
            }
        }

        .cta-card h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            background: linear-gradient(to right, #fff, #0fbcf9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cta-card p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: var(--light-text);
        }

        /* Footer */
        footer {
            background: var(--dark);
            padding: 60px 0 30px;
            color: var(--white);
            border-top: 1px solid var(--glass-border);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
            color: var(--white);
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--light-text);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .footer-links a i {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--glass-border);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
            }

            .hero-text {
                margin-bottom: 50px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .stats-card {
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
                height: auto;
            }

            .gallery-item {
                height: 200px;
            }
        }

        /* Custom Cursor */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary);
            pointer-events: none;
            z-index: 9999;
            mix-blend-mode: difference;
            transition: transform 0.2s;
        }

        .cursor-follower {
            position: fixed;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid rgba(15, 188, 249, 0.5);
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.6s;
        }

        /* Glowing Text Effect */
        .glow-text {
            text-shadow: 0 0 10px rgba(15, 188, 249, 0.7),
                         0 0 20px rgba(15, 188, 249, 0.5),
                         0 0 30px rgba(15, 188, 249, 0.3);
        }

        /* Particle Background */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* RTL Support */
        html[dir="rtl"] .navbar {
            direction: rtl;
        }
        
        html[dir="rtl"] .nav-links li {
            margin-left: 0;
            margin-right: 30px;
        }
        
        html[dir="rtl"] .language-selector {
            margin-left: 0;
            margin-right: 20px;
        }
        
        html[dir="rtl"] .cta-button {
            margin-left: 0;
            margin-right: 20px;
        }
        
        html[dir="rtl"] .footer-links a i {
            margin-left: 8px;
            margin-right: 0;
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="glass-bg"></div>
    <div class="animated-gradient"></div>
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    <div id="particles-js"></div>

    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Header -->
    <header id="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-chart-line"></i>
                    <span data-translate="finflow">FinFlow</span>
                </div>
                <ul class="nav-links">
                    <li><a href="#" data-translate="home">Home</a></li>
                    <li><a href="#" data-translate="services">Services</a></li>
                    <li><a href="#" data-translate="features">Features</a></li>
                    <li><a href="#" data-translate="pricing">Pricing</a></li>
                    <li><a href="#" data-translate="about">About</a></li>
                    <li class="language-selector">
                        <select id="languageSelect" aria-label="Select language">
                            <option value="en">🇺🇸 English (US)</option>
                            <option value="es">🇪🇸 Español (Spain)</option>
                            <option value="fr">🇫🇷 Français (France)</option>
                            <option value="de">🇩🇪 Deutsch (Germany)</option>
                            <option value="zh">🇨🇳 中文 (China)</option>
                            <option value="hi">🇮🇳 हिंदी (India)</option>
                            <option value="ur">🇵🇰 اردو (Pakistan)</option>
                            <option value="ar">🇸🇦 العربية (Saudi Arabia)</option>
                        </select>
                    </li>
                </ul>
                <button class="cta-button" data-translate="get_started">Get Started</button>
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="glow-text" data-aos="fade-right" data-translate="hero_title">Smart Financial Solutions for Modern Businesses</h1>
                    <p data-aos="fade-right" data-aos-delay="200" data-translate="hero_subtitle">FinFlow provides cutting-edge financial tools and insights to help your business grow, optimize cash flow, and make data-driven decisions with confidence.</p>
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="400">
                        <button class="cta-button" data-translate="start_free_trial">Start Free Trial</button>
                        <button class="secondary-button" data-translate="view_demo">View Demo</button>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="glass-card stats-card" data-aos="fade-left" data-aos-delay="600">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Financial Dashboard">
                        <h3>98%</h3>
                        <p data-translate="client_satisfaction">Client Satisfaction Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="platform_title">Our Platform in Action</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="platform_subtitle">Explore the powerful features of FinFlow through these visual examples</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="0">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Financial Analytics">
                    <div class="gallery-caption">
                        <h3 data-translate="financial_analytics">Financial Analytics</h3>
                        <p data-translate="analytics_description">Deep insights into your financial data</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Investment Planning">
                    <div class="gallery-caption">
                        <h3 data-translate="investment_planning">Investment Planning</h3>
                        <p data-translate="investment_description">Smart tools for investment decisions</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Mobile Experience">
                    <div class="gallery-caption">
                        <h3 data-translate="mobile_experience">Mobile Experience</h3>
                        <p data-translate="mobile_description">Access your finances on the go</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="why_choose">Why Choose FinFlow?</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="why_choose_subtitle">Our platform offers comprehensive financial management tools designed to streamline your business operations.</p>
            </div>
            <div class="features-grid">
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 data-translate="advanced_analytics">Advanced Analytics</h3>
                    <p data-translate="analytics_text">Gain deep insights into your financial performance with our powerful analytics dashboard and reporting tools.</p>
                </div>
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 data-translate="security">Bank-Level Security</h3>
                    <p data-translate="security_text">Your financial data is protected with enterprise-grade security and encryption protocols.</p>
                </div>
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-sync"></i>
                    </div>
                    <h3 data-translate="realtime_sync">Real-Time Sync</h3>
                    <p data-translate="sync_text">Automatically sync your financial data across all platforms and devices in real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="testimonials_title">What Our Clients Say</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="testimonials_subtitle">Hear from businesses that have transformed their financial management with FinFlow.</p>
            </div>
            <div class="testimonial-grid">
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Mitchell">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial1">"FinFlow has revolutionized how we manage our finances. The insights we've gained have helped us increase profitability by 23% in just six months."</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <p data-translate="testimonial1_position">CEO, TechNova Solutions</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Robert Johnson">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial2">"The automation features have saved us countless hours of manual work. Our team can now focus on strategic decisions rather than data entry."</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Robert Johnson</h4>
                            <p data-translate="testimonial2_position">Finance Director, Global Retail Inc.</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily Watson">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial3">"Implementation was seamless, and the support team was incredibly helpful. We've seen a significant improvement in our cash flow management."</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Emily Watson</h4>
                            <p data-translate="testimonial3_position">Operations Manager, Swift Logistics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="glass-card cta-card" data-aos="zoom-in">
                <h2 data-translate="cta_title">Ready to Transform Your Financial Management?</h2>
                <p data-translate="cta_subtitle">Join thousands of businesses that trust FinFlow for their financial operations. Start your free trial today with no commitment.</p>
                <button class="cta-button" data-translate="get_started_now">Get Started Now</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3 data-translate="finflow">FinFlow</h3>
                    <p data-translate="footer_description">Modern financial solutions for forward-thinking businesses.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3 data-translate="products">Products</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="financial_analytics">Financial Analytics</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="cash_flow">Cash Flow Management</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="expense_tracking">Expense Tracking</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="investment_planning">Investment Planning</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="tax_optimization">Tax Optimization</span></a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3 data-translate="company">Company</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="about_us">About Us</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="careers">Careers</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="press">Press</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="partners">Partners</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="contact">Contact</span></a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3 data-translate="resources">Resources</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="blog">Blog</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="help_center">Help Center</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="webinars">Webinars</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="case_studies">Case Studies</span></a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> <span data-translate="api_documentation">API Documentation</span></a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 <span data-translate="finflow">FinFlow</span>. <span data-translate="all_rights_reserved">All rights reserved</span>.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Initialize Particles.js
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 80,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#0fbcf9"
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    }
                },
                "opacity": {
                    "value": 0.5,
                    "random": false,
                    "anim": {
                        "enable": false,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": false,
                        "speed": 40,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#0fbcf9",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 2,
                    "direction": "none",
                    "random": false,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": false,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 1
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 40,
                        "duration": 2,
                        "opacity": 8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 200,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 4
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });

        // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Translation System
        const translations = {
            en: {
                'finflow': 'FinFlow',
                'home': 'Home',
                'services': 'Services',
                'features': 'Features',
                'pricing': 'Pricing',
                'about': 'About',
                'get_started': 'Get Started',
                'hero_title': 'Smart Financial Solutions for Modern Businesses',
                'hero_subtitle': 'FinFlow provides cutting-edge financial tools and insights to help your business grow, optimize cash flow, and make data-driven decisions with confidence.',
                'start_free_trial': 'Start Free Trial',
                'view_demo': 'View Demo',
                'client_satisfaction': 'Client Satisfaction Rate',
                'platform_title': 'Our Platform in Action',
                'platform_subtitle': 'Explore the powerful features of FinFlow through these visual examples',
                'financial_analytics': 'Financial Analytics',
                'analytics_description': 'Deep insights into your financial data',
                'investment_planning': 'Investment Planning',
                'investment_description': 'Smart tools for investment decisions',
                'mobile_experience': 'Mobile Experience',
                'mobile_description': 'Access your finances on the go',
                'why_choose': 'Why Choose FinFlow?',
                'why_choose_subtitle': 'Our platform offers comprehensive financial management tools designed to streamline your business operations.',
                'advanced_analytics': 'Advanced Analytics',
                'analytics_text': 'Gain deep insights into your financial performance with our powerful analytics dashboard and reporting tools.',
                'security': 'Bank-Level Security',
                'security_text': 'Your financial data is protected with enterprise-grade security and encryption protocols.',
                'realtime_sync': 'Real-Time Sync',
                'sync_text': 'Automatically sync your financial data across all platforms and devices in real-time.',
                'testimonials_title': 'What Our Clients Say',
                'testimonials_subtitle': 'Hear from businesses that have transformed their financial management with FinFlow.',
                'testimonial1': '"FinFlow has revolutionized how we manage our finances. The insights we\'ve gained have helped us increase profitability by 23% in just six months."',
                'testimonial1_position': 'CEO, TechNova Solutions',
                'testimonial2': '"The automation features have saved us countless hours of manual work. Our team can now focus on strategic decisions rather than data entry."',
                'testimonial2_position': 'Finance Director, Global Retail Inc.',
                'testimonial3': '"Implementation was seamless, and the support team was incredibly helpful. We\'ve seen a significant improvement in our cash flow management."',
                'testimonial3_position': 'Operations Manager, Swift Logistics',
                'cta_title': 'Ready to Transform Your Financial Management?',
                'cta_subtitle': 'Join thousands of businesses that trust FinFlow for their financial operations. Start your free trial today with no commitment.',
                'get_started_now': 'Get Started Now',
                'footer_description': 'Modern financial solutions for forward-thinking businesses.',
                'products': 'Products',
                'cash_flow': 'Cash Flow Management',
                'expense_tracking': 'Expense Tracking',
                'tax_optimization': 'Tax Optimization',
                'company': 'Company',
                'about_us': 'About Us',
                'careers': 'Careers',
                'press': 'Press',
                'partners': 'Partners',
                'contact': 'Contact',
                'resources': 'Resources',
                'blog': 'Blog',
                'help_center': 'Help Center',
                'webinars': 'Webinars',
                'case_studies': 'Case Studies',
                'api_documentation': 'API Documentation',
                'all_rights_reserved': 'All rights reserved'
            },
            es: {
                'finflow': 'FinFlow',
                'home': 'Inicio',
                'services': 'Servicios',
                'features': 'Características',
                'pricing': 'Precios',
                'about': 'Acerca de',
                'get_started': 'Comenzar',
                'hero_title': 'Soluciones Financieras Inteligentes para Empresas Modernas',
                'hero_subtitle': 'FinFlow proporciona herramientas financieras de vanguardia y conocimientos para ayudar a su negocio a crecer, optimizar el flujo de caja y tomar decisiones basadas en datos con confianza.',
                'start_free_trial': 'Comenzar Prueba Gratuita',
                'view_demo': 'Ver Demostración',
                'client_satisfaction': 'Tasa de Satisfacción del Cliente',
                'platform_title': 'Nuestra Plataforma en Acción',
                'platform_subtitle': 'Explora las poderosas características de FinFlow a través de estos ejemplos visuales',
                'financial_analytics': 'Análisis Financiero',
                'analytics_description': 'Profundos conocimientos sobre sus datos financieros',
                'investment_planning': 'Planificación de Inversiones',
                'investment_description': 'Herramientas inteligentes para decisiones de inversión',
                'mobile_experience': 'Experiencia Móvil',
                'mobile_description': 'Acceda a sus finanzas sobre la marcha',
                'why_choose': '¿Por Qué Elegir FinFlow?',
                'why_choose_subtitle': 'Nuestra plataforma ofrece herramientas integrales de gestión financiera diseñadas para optimizar las operaciones de su negocio.',
                'advanced_analytics': 'Análisis Avanzado',
                'analytics_text': 'Obtenga información profunda sobre el rendimiento financiero de su empresa con nuestro potente panel de análisis y herramientas de informes.',
                'security': 'Seguridad de Nivel Bancario',
                'security_text': 'Sus datos financieros están protegidos con protocolos de seguridad y cifrado de grado empresarial.',
                'realtime_sync': 'Sincronización en Tiempo Real',
                'sync_text': 'Sincronice automáticamente sus datos financieros en todas las plataformas y dispositivos en tiempo real.',
                'testimonials_title': 'Qué Dicen Nuestros Clientes',
                'testimonials_subtitle': 'Escuche a las empresas que han transformado su gestión financiera con FinFlow.',
                'testimonial1': '"FinFlow ha revolucionado la forma en que gestionamos nuestras finanzas. Los conocimientos que hemos obtenido nos han ayudado a aumentar la rentabilidad en un 23% en solo seis meses."',
                'testimonial1_position': 'CEO, TechNova Solutions',
                'testimonial2': '"Las características de automatización nos han ahorrado innumerables horas de trabajo manual. Nuestro equipo ahora puede centrarse en decisiones estratégicas en lugar de la entrada de datos."',
                'testimonial2_position': 'Director de Finanzas, Global Retail Inc.',
                'testimonial3': '"La implementación fue perfecta y el equipo de apoyo fue increíblemente útil. Hemos visto una mejora significativa en nuestra gestión del flujo de caja."',
                'testimonial3_position': 'Gerente de Operaciones, Swift Logistics',
                'cta_title': '¿Listo para Transformar su Gestión Financiera?',
                'cta_subtitle': 'Únase a miles de empresas que confían en FinFlow para sus operaciones financieras. Comience su prueba gratuita hoy sin compromiso.',
                'get_started_now': 'Comenzar Ahora',
                'footer_description': 'Soluciones financieras modernas para empresas con visión de futuro.',
                'products': 'Productos',
                'cash_flow': 'Gestión de Flujo de Caja',
                'expense_tracking': 'Seguimiento de Gastos',
                'tax_optimization': 'Optimización Fiscal',
                'company': 'Empresa',
                'about_us': 'Sobre Nosotros',
                'careers': 'Carreras',
                'press': 'Prensa',
                'partners': 'Socios',
                'contact': 'Contacto',
                'resources': 'Recursos',
                'blog': 'Blog',
                'help_center': 'Centro de Ayuda',
                'webinars': 'Seminarios Web',
                'case_studies': 'Estudios de Caso',
                'api_documentation': 'Documentación de API',
                'all_rights_reserved': 'Todos los derechos reservados'
            },
            fr: {
                'finflow': 'FinFlow',
                'home': 'Accueil',
                'services': 'Services',
                'features': 'Fonctionnalités',
                'pricing': 'Tarifs',
                'about': 'À Propos',
                'get_started': 'Commencer',
                'hero_title': 'Solutions Financières Intelligentes pour Entreprises Modernes',
                'hero_subtitle': 'FinFlow fournit des outils financiers de pointe et des informations pour aider votre entreprise à croître, optimiser la trésorerie et prendre des décisions basées sur les données en toute confiance.',
                'start_free_trial': 'Commencer Essai Gratuit',
                'view_demo': 'Voir Démo',
                'client_satisfaction': 'Taux de Satisfaction Client',
                'platform_title': 'Notre Plateforme en Action',
                'platform_subtitle': 'Explorez les fonctionnalités puissantes de FinFlow à travers ces exemples visuels',
                'financial_analytics': 'Analyse Financière',
                'analytics_description': 'Informations approfondies sur vos données financières',
                'investment_planning': 'Planification d\'Investissement',
                'investment_description': 'Outils intelligents pour les décisions d\'investissement',
                'mobile_experience': 'Expérience Mobile',
                'mobile_description': 'Accédez à vos finances en déplacement',
                'why_choose': 'Pourquoi Choisir FinFlow?',
                'why_choose_subtitle': 'Notre plateforme offre des outils de gestion financière complets conçus pour rationaliser les opérations de votre entreprise.',
                'advanced_analytics': 'Analyse Avancée',
                'analytics_text': 'Obtenez des informations approfondies sur les performances financières de votre entreprise avec notre puissant tableau de bord d\'analyse et outils de reporting.',
                'security': 'Sécurité de Niveau Bancaire',
                'security_text': 'Vos données financières sont protégées par des protocoles de sécurité et de cryptage de niveau entreprise.',
                'realtime_sync': 'Synchronisation en Temps Réel',
                'sync_text': 'Synchronisez automatiquement vos données financières sur toutes les plateformes et appareils en temps réel.',
                'testimonials_title': 'Ce Que Disent Nos Clients',
                'testimonials_subtitle': 'Écoutez les entreprises qui ont transformé leur gestion financière avec FinFlow.',
                'testimonial1': '"FinFlow a révolutionné la façon dont nous gérons nos finances. Les informations que nous avons obtenues nous ont aidés à augmenter la rentabilité de 23% en seulement six mois."',
                'testimonial1_position': 'PDG, TechNova Solutions',
                'testimonial2': '"Les fonctionnalités d\'automatisation nous ont fait gagner d\'innombrables heures de travail manuel. Notre équipe peut maintenant se concentrer sur des décisions stratégiques plutôt que sur la saisie de données."',
                'testimonial2_position': 'Directeur Financier, Global Retail Inc.',
                'testimonial3': '"La mise en œuvre était transparente et l\'équipe de soutien était incroyablement utile. Nous avons constaté une amélioration significative de notre gestion de trésorerie."',
                'testimonial3_position': 'Directeur des Opérations, Swift Logistics',
                'cta_title': 'Prêt à Transformer Votre Gestion Financière?',
                'cta_subtitle': 'Rejoignez des milliers d\'entreprises qui font confiance à FinFlow pour leurs opérations financières. Commencez votre essai gratuit aujourd\'hui sans engagement.',
                'get_started_now': 'Commencer Maintenant',
                'footer_description': 'Solutions financières modernes pour les entreprises visionnaires.',
                'products': 'Produits',
                'cash_flow': 'Gestion de Trésorerie',
                'expense_tracking': 'Suivi des Dépenses',
                'tax_optimization': 'Optimisation Fiscale',
                'company': 'Entreprise',
                'about_us': 'À Propos de Nous',
                'careers': 'Carrières',
                'press': 'Presse',
                'partners': 'Partenaires',
                'contact': 'Contact',
                'resources': 'Ressources',
                'blog': 'Blog',
                'help_center': 'Centre d\'Aide',
                'webinars': 'Webinaires',
                'case_studies': 'Études de Cas',
                'api_documentation': 'Documentation API',
                'all_rights_reserved': 'Tous droits réservés'
            },
            de: {
                'finflow': 'FinFlow',
                'home': 'Startseite',
                'services': 'Dienstleistungen',
                'features': 'Funktionen',
                'pricing': 'Preise',
                'about': 'Über Uns',
                'get_started': 'Loslegen',
                'hero_title': 'Intelligente Finanzlösungen für moderne Unternehmen',
                'hero_subtitle': 'FinFlow bietet hochmoderne Finanztools und Einblicke, um Ihr Unternehmen zu unterstützen, den Cashflow zu optimieren und datengestützte Entscheidungen mit Vertrauen zu treffen.',
                'start_free_trial': 'Kostenlose Testversion Starten',
                'view_demo': 'Demo Anzeigen',
                'client_satisfaction': 'Kundenzufriedenheitsrate',
                'platform_title': 'Unsere Plattform in Aktion',
                'platform_subtitle': 'Entdecken Sie die leistungsstarken Funktionen von FinFlow anhand dieser visuellen Beispiele',
                'financial_analytics': 'Finanzanalyse',
                'analytics_description': 'Tiefgehende Einblicke in Ihre Finanzdaten',
                'investment_planning': 'Investitionsplanung',
                'investment_description': 'Intelligente Tools für Investitionsentscheidungen',
                'mobile_experience': 'Mobile Erfahrung',
                'mobile_description': 'Greifen Sie unterwegs auf Ihre Finanzen zu',
                'why_choose': 'Warum FinFlow Wählen?',
                'why_choose_subtitle': 'Unsere Plattform bietet umfassende Finanzmanagement-Tools, die darauf ausgelegt sind, Ihre Geschäftsabläufe zu optimieren.',
                'advanced_analytics': 'Erweiterte Analysen',
                'analytics_text': 'Gewinnen Sie tiefgehende Einblicke in Ihre Finanzleistung mit unserem leistungsstarken Analyse-Dashboard und Berichtstools.',
                'security': 'Bankensicherheit',
                'security_text': 'Ihre Finanzdaten sind durch unternehmensweite Sicherheits- und Verschlüsselungsprotokolle geschützt.',
                'realtime_sync': 'Echtzeit-Synchronisation',
                'sync_text': 'Synchronisieren Sie automatisch Ihre Finanzdaten über alle Plattformen und Geräte in Echtzeit.',
                'testimonials_title': 'Was Unsere Kunden Sagen',
                'testimonials_subtitle': 'Hören Sie von Unternehmen, die ihr Finanzmanagement mit FinFlow transformiert haben.',
                'testimonial1': '"FinFlow hat revolutioniert, wie wir unsere Finanzen verwalten. Die Einblicke, die wir gewonnen haben, haben uns geholfen, die Rentabilität in nur sechs Monaten um 23% zu steigern."',
                'testimonial1_position': 'CEO, TechNova Solutions',
                'testimonial2': '"Die Automatisierungsfunktionen haben uns unzählige Stunden manueller Arbeit erspart. Unser Team kann sich nun auf strategische Entscheidungen anstatt auf Dateneingabe konzentrieren."',
                'testimonial2_position': 'Finanzdirektor, Global Retail Inc.',
                'testimonial3': '"Die Implementierung war nahtlos und das Support-Team war unglaublich hilfreich. Wir haben eine signifikante Verbesserung unseres Cashflow-Managements festgestellt."',
                'testimonial3_position': 'Betriebsleiter, Swift Logistics',
                'cta_title': 'Bereit, Ihr Finanzmanagement zu Transformieren?',
                'cta_subtitle': 'Schließen Sie sich Tausenden von Unternehmen an, die FinFlow für ihre Finanzoperationen vertrauen. Beginnen Sie noch heute Ihre kostenlose Testversion ohne Verpflichtung.',
                'get_started_now': 'Jetzt Loslegen',
                'footer_description': 'Moderne Finanzlösungen für zukunftsorientierte Unternehmen.',
                'products': 'Produkte',
                'cash_flow': 'Cashflow-Management',
                'expense_tracking': 'Ausgabenverfolgung',
                'tax_optimization': 'Steueroptimierung',
                'company': 'Unternehmen',
                'about_us': 'Über Uns',
                'careers': 'Karriere',
                'press': 'Presse',
                'partners': 'Partner',
                'contact': 'Kontakt',
                'resources': 'Ressourcen',
                'blog': 'Blog',
                'help_center': 'Hilfezentrum',
                'webinars': 'Webinare',
                'case_studies': 'Fallstudien',
                'api_documentation': 'API-Dokumentation',
                'all_rights_reserved': 'Alle Rechte vorbehalten'
            },
            zh: {
                'finflow': 'FinFlow',
                'home': '首页',
                'services': '服务',
                'features': '功能',
                'pricing': '价格',
                'about': '关于',
                'get_started': '开始',
                'hero_title': '现代企业的智能金融解决方案',
                'hero_subtitle': 'FinFlow 提供尖端的金融工具和洞察力，帮助您的企业成长，优化现金流，并自信地做出数据驱动的决策。',
                'start_free_trial': '开始免费试用',
                'view_demo': '查看演示',
                'client_satisfaction': '客户满意度',
                'platform_title': '我们的平台在行动',
                'platform_subtitle': '通过这些视觉示例探索 FinFlow 的强大功能',
                'financial_analytics': '金融分析',
                'analytics_description': '深入了解您的财务数据',
                'investment_planning': '投资规划',
                'investment_description': '投资决策的智能工具',
                'mobile_experience': '移动体验',
                'mobile_description': '随时随地访问您的财务',
                'why_choose': '为什么选择 FinFlow？',
                'why_choose_subtitle': '我们的平台提供全面的财务管理工具，旨在简化您的业务运营。',
                'advanced_analytics': '高级分析',
                'analytics_text': '通过我们强大的分析仪表板和报告工具，深入了解您的财务绩效。',
                'security': '银行级安全',
                'security_text': '您的财务数据受到企业级安全和加密协议的保护。',
                'realtime_sync': '实时同步',
                'sync_text': '在所有平台和设备上实时自动同步您的财务数据。',
                'testimonials_title': '我们的客户说',
                'testimonials_subtitle': '听听那些通过 FinFlow 转变其财务管理的企业。',
                'testimonial1': '"FinFlow 彻底改变了我们管理财务的方式。我们获得的洞察力帮助我们在短短六个月内将盈利能力提高了 23%。"',
                'testimonial1_position': '首席执行官，TechNova Solutions',
                'testimonial2': '"自动化功能为我们节省了无数小时的手动工作。我们的团队现在可以专注于战略决策，而不是数据输入。"',
                'testimonial2_position': '财务总监，Global Retail Inc.',
                'testimonial3': '"实施是无缝的，支持团队非常有帮助。我们在现金流管理方面看到了显著的改善。"',
                'testimonial3_position': '运营经理，Swift Logistics',
                'cta_title': '准备好改变您的财务管理了吗？',
                'cta_subtitle': '加入成千上万信任 FinFlow 进行财务运营的企业。今天就开始您的免费试用，无需承诺。',
                'get_started_now': '立即开始',
                'footer_description': '为前瞻性企业提供现代金融解决方案。',
                'products': '产品',
                'cash_flow': '现金流管理',
                'expense_tracking': '费用跟踪',
                'tax_optimization': '税务优化',
                'company': '公司',
                'about_us': '关于我们',
                'careers': '职业',
                'press': '新闻',
                'partners': '合作伙伴',
                'contact': '联系',
                'resources': '资源',
                'blog': '博客',
                'help_center': '帮助中心',
                'webinars': '网络研讨会',
                'case_studies': '案例研究',
                'api_documentation': 'API 文档',
                'all_rights_reserved': '版权所有'
            },
            hi: {
                'finflow': 'फिनफ्लो',
                'home': 'होम',
                'services': 'सेवाएं',
                'features': 'विशेषताएं',
                'pricing': 'मूल्य निर्धारण',
                'about': 'हमारे बारे में',
                'get_started': 'शुरू करें',
                'hero_title': 'आधुनिक व्यवसायों के लिए स्मार्ट वित्तीय समाधान',
                'hero_subtitle': 'फिनफ्लो आपके व्यवसाय के विकास में मदद करने, कैश फ्लो का अनुकूलन करने और आत्मविश्वास के साथ डेटा-संचालित निर्णय लेने में मदद करने के लिए अत्याधुनिक वित्तीय उपकरण और अंतर्दृष्टि प्रदान करता है',
                'start_free_trial': 'निःशुल्क परीक्षण शुरू करें',
                'view_demo': 'डेमो देखें',
                'client_satisfaction': 'ग्राहक संतुष्टि दर',
                'platform_title': 'हमारा मंच कार्रवाई में',
                'platform_subtitle': 'इन दृश्य उदाहरणों के माध्यम से फिनफ्लो की शक्तिशाली विशेषताओं का अन्वेषण करें',
                'financial_analytics': 'वित्तीय विश्लेषण',
                'analytics_description': 'आपके वित्तीय डेटा में गहरी अंतर्दृष्टि',
                'investment_planning': 'निवेश योजना',
                'investment_description': 'निवेश निर्णयों के लिए स्मार्ट उपकरण',
                'mobile_experience': 'मोबाइल अनुभव',
                'mobile_description': 'चलते-फिरते अपने वित्त तक पहुंचें',
                'why_choose': 'फिनफ्लो क्यों चुनें?',
                'why_choose_subtitle': 'हमारा मंच व्यापक वित्तीय प्रबंधन उपकरण प्रदान करता है जो आपके व्यवसाय संचालन को सुव्यवस्थित करने के लिए डिज़ाइन किए गए हैं।',
                'advanced_analytics': 'उन्नत विश्लेषण',
                'analytics_text': 'हमारे शक्तिशाली विश्लेषण डैशबोर्ड और रिपोर्टिंग टूल के साथ अपने वित्तीय प्रदर्शन में गहरी अंतर्दृष्टि प्राप्त करें।',
                'security': 'बैंक-स्तर की सुरक्षा',
                'security_text': 'आपका वित्तीय डेटा एंटरप्राइज़-ग्रेड सुरक्षा और एन्क्रिप्शन प्रोटोकॉल के साथ सुरक्षित है।',
                'realtime_sync': 'रियल-टाइम सिंक',
                'sync_text': 'सभी प्लेटफार्म और डिवाइस पर रियल-टाइम में अपने वित्तीय डेटा को स्वचालित रूप से सिंक करें।',
                'testimonials_title': 'हमारे ग्राहक क्या कहते हैं',
                'testimonials_subtitle': 'उन व्यवसायों को सुनें जिन्होंने फिनफ्लो के साथ अपने वित्तीय प्रबंधन को बदल दिया है।',
                'testimonial1': '"फिनफ्लो ने हमारे वित्त प्रबंधन के तरीके को क्रांतिकारी बना दिया है हमने जो अंतर्दृष्टि प्राप्त की, उसने हमें केवल छह महीनों में लाभप्रदता 23% बढ़ाने में मदद की।"',
                'testimonial1_position': 'सीईओ, टेकनोवा सॉल्यूशंस',
                'testimonial2': '"स्वचालन सुविधाओं ने हमें अनगिनत घंटों के मैनुअल काम से बचाया है हमारी टीम अब डेटा एंट्री के बजाय रणनीतिक निर्णयों पर ध्यान केंद्रित कर सकती है।"',
                'testimonial2_position': 'वित्त निदेशक, ग्लोबल रिटेल इंक।',
                'testimonial3': '"कार्यान्वयन निर्बाध था और समर्थन टीम अविश्वसनीय रूप से सहायक था। हमने अपने कैश फ्लो प्रबंधन में एक महत्वपूर्ण सुधार देखा है।"',
                'testimonial3_position': 'संचालन प्रबंधक, स्विफ्ट लॉजिस्टिक्स',
                'cta_title': 'अपना वित्तीय प्रबंधन बदलने के लिए तैयार?',
                'cta_subtitle': 'उन हजारों व्यवसायों में शामिल हों जो अपने वित्तीय संचालन के लिए फिनफ्लो पर भरोसा करते हैं। आज ही अपना निःशुल्क परीक्षण बिना किसी प्रतिबद्धता के शुरू करें।',
                'get_started_now': 'अभी शुरू करें',
                'footer_description': 'भविष्यदृष्टि वाले व्यवसायों के लिए आधुनिक वित्तीय समाधान।',
                'products': 'उत्पादन',
                'cash_flow': 'कैश फ्लो प्रबंधन',
                'expense_tracking': 'व्यय ट्रैकिंग',
                'tax_optimization': 'कर अनुकूलन',
                'company': 'कंपनी',
                'about_us': 'हमारे बारे में',
                'careers': 'करियर',
                'press': 'प्रेस',
                'partners': 'साझेदार',
                'contact': 'संपर्क',
                'resources': 'संसाधन',
                'blog': 'ब्लॉग',
                'help_center': 'सहायता केंद्र',
                'webinars': 'वेबिनार',
                'case_studies': 'केस स्टडी',
                'api_documentation': 'एपीआई दस्तावेज़ीकरण',
                'all_rights_reserved': 'सभी अधिकार सुरक्षित'
            },
            ar: {
                'finflow': 'فينفلو',
                'home': 'الرئيسية',
                'services': 'الخدمات',
                'features': 'المميزات',
                'pricing': 'الأسعار',
                'about': 'حول',
                'get_started': 'ابدأ',
                'hero_title': 'حلول مالية ذكية للشركات الحديثة',
                'hero_subtitle': 'يقدم FinFlow أدوات مالية متطورة ورؤى لمساعدة عملك على النمو وتحسين التدفق النقدي واتخاذ قرارات مستندة إلى البيانات بثقة.',
                'start_free_trial': 'ابدأ التجربة المجانية',
                'view_demo': 'عرض العرض التوضيحي',
                'client_satisfaction': 'معدل رضا العملاء',
                'platform_title': 'منصتنا في العمل',
                'platform_subtitle': 'استكشف الميزات القوية لـ FinFlow من خلال هذه الأمثلة المرئية',
                'financial_analytics': 'التحليل المالي',
                'analytics_description': 'رؤى عميقة في بياناتك المالية',
                'investment_planning': 'تخطيط الاستثمار',
                'investment_description': 'أدوات ذكية لقرارات الاستثمار',
                'mobile_experience': 'التجربة المتنقلة',
                'mobile_description': 'وصول إلى أموالك أثناء التنقل',
                'why_choose': 'لماذا تختار FinFlow؟',
                'why_choose_subtitle': 'تقدم منصتنا أدوات إدارة مالية شاملة مصممة لتبسيط عمليات عملك.',
                'advanced_analytics': 'التحليل المتقدم',
                'analytics_text': 'احصل على رؤى عميقة في أدائك المالي من خلال لوحة تحليل قوية وأدوات تقارير.',
                'security': 'أمان على مستوى البنك',
                'security_text': 'بياناتك المالية محمية ببروتوكولات أمان وتشفير على مستوى المؤسسة.',
                'realtime_sync': 'المزامنة في الوقت الفعلي',
                'sync_text': 'مزامنة بياناتك المالية تلقائيًا عبر جميع المنصات والأجهزة في الوقت الفعلي.',
                'testimonials_title': 'ماذا يقول عملاؤنا',
                'testimonials_subtitle': 'استمع إلى الشركات التي حولت إدارتها المالية مع FinFlow.',
                'testimonial1': '"ثورة FinFlow في الطريقة التي ندير بها أموالنا. الرؤى التي اكتسبناها ساعدتنا في زيادة الربحية بنسبة 23٪ في ستة أشهر فقط."',
                'testimonial1_position': 'الرئيس التنفيذي، TechNova Solutions',
                'testimonial2': '"ميزات الأتمتة وفرتنا ساعات لا تحصى من العمل اليدوي. يمكن لفريقنا الآن التركيز على القرارات الاستراتيجية بدلاً من إدخال البيانات."',
                'testimonial2_position': 'مدير المالية، Global Retail Inc.',
                'testimonial3': '"كان التنفيذ سلسًا وكان فريق الدعم مفيدًا للغاية. لقد رأينا تحسنًا كبيرًا في إدارة التدفق النقدي لدينا."',
                'testimonial3_position': 'مدير العمليات، Swift Logistics',
                'cta_title': 'هل أنت مستعد لتحويل إدارة أموالك؟',
                'cta_subtitle': 'انضم إلى آلاف الشركات التي تثق بـ FinFlow لعملياتها المالية. ابدأ تجربتك المجانية اليوم بدون التزام.',
                'get_started_now': 'ابدأ الآن',
                'footer_description': 'حلول مالية حديثة للشركات ذات التفكير المستقبلي.',
                'products': 'المنتجات',
                'cash_flow': 'إدارة التدفق النقدي',
                'expense_tracking': 'تتبع النفقات',
                'tax_optimization': 'تحسين الضرائب',
                'company': 'الشركة',
                'about_us': 'من نحن',
                'careers': 'الوظائف',
                'press': 'الصحافة',
                'partners': 'الشركاء',
                'contact': 'اتصل بنا',
                'resources': 'الموارد',
                'blog': 'المدونة',
                'help_center': 'مركز المساعدة',
                'webinars': 'الندوات عبر الإنترنت',
                'case_studies': 'دراسات الحالة',
                'api_documentation': 'وثائق API',
                'all_rights_reserved': 'جميع الحقوق محفوظة'
            },
            ur: {
                'finflow': 'فن فلو',
                'home': 'ہوم',
                'services': 'سروسز',
                'features': 'خصوصیات',
                'pricing': 'قیمت',
                'about': 'ہمارے بارے میں',
                'get_started': 'شروع کریں',
                'hero_title': 'جدید کاروباروں کے لیے ذکی مالی حل',
                'hero_subtitle': 'فن فلو آپ کے کاروبار کی ترقی میں مدد کرنے، نقدی بہاؤ کو بہتر بنانے اور اعتماد کے ساتھ ڈیٹا سے چلائی جانے والی فیصلوں کو لینے کے لیے جدید مالی آلات اور بصارت فراہم کرتا ہے۔',
                'start_free_trial': 'مفت آزمائش شروع کریں',
                'view_demo': 'ڈیمو دیکھیں',
                'client_satisfaction': 'کلائنٹ مطمئن کی شرح',
                'platform_title': 'ہمارا پلیٹ فارم کارروائی میں',
                'platform_subtitle': 'ان بصری مثالوں کے ذریعے فن فلو کی طاقتور خصوصیات کی تلاش کریں',
                'financial_analytics': 'مالی تجزیہ',
                'analytics_description': 'آپ کے مالی ڈیٹا میں گہری بصارت',
                'investment_planning': 'سرمایہ کاری منصوبہ بندی',
                'investment_description': 'سرمایہ کاری کے فیصلوں کے لیے ذکی آلات',
                'mobile_experience': 'موبائل تجربہ',
                'mobile_description': 'سفر کے دوران اپنے مالیات تک رسائی حاصل کریں',
                'why_choose': 'آپ فن فلو کیوں منتخب کریں؟',
                'why_choose_subtitle': 'ہمارا پلیٹ فارم جامع مالی انتظامی آلات فراہم کرتا ہے جو آپ کے کاروباری آپریشنز کو آسان بنانے کے لیے ڈیزائن کیے گئے ہیں۔',
                'advanced_analytics': 'اعلی درجے کا تجزیہ',
                'analytics_text': 'ہمارے طاقتور تجزیاتی ڈیش بورڈ اور رپورٹنگ ٹولز کے ساتھ اپنے مالی کارکردگی میں گہری بصارت حاصل کریں۔',
                'security': 'بینک سطح کی سیکیورٹی',
                'security_text': 'آپ کا مالی ڈیٹا انٹرپرائز گریڈ سیکیورٹی اور انکرپشن پروٹوکولز کے ساتھ محفوظ ہے۔',
                'realtime_sync': 'حقیقی وقت میں ہم وقت ہونا',
                'sync_text': 'تمام پلیٹ فارمز اور ڈیوائسز پر حقیقی وقت میں اپنے مالی ڈیٹا کو خود بخود مطابقت کریں۔',
                'testimonials_title': 'ہمارے کلائنٹس کیا کہتے ہیں',
                'testimonials_subtitle': 'ان کاروباروں کو سنیں جنہوں نے فن فلو کے ساتھ اپنے مالی انتظام کو تبدیل کیا ہے۔',
                'testimonial1': '"فن فلو نے ہمارے مالیات کے انتظام کے طریقے کو انقلاب بنا دیا ہے۔ ہم نے جو بصارت حاصل کی، اس نے ہمیں صرف چھ ماہ میں منافع بخشی 23٪ بڑھانے میں مدد کی۔"',
                'testimonial1_position': 'سی ای او، ٹیکنووا حل',
                'testimonial2': '"آٹومیشن خصوصیات نے ہمیں گنتی گھنٹوں کی دستی کام سے بچایا۔ ہمارا ٹیم اب ڈیٹا انٹری کی بجائے حکمت عملی فیصلوں پر توجہ مرکوز کر سکتا ہے۔"',
                'testimonial2_position': 'فنانس ڈائریکٹر، گلوبل ریٹیل انکارپوریٹڈ',
                'testimonial3': '"عملدرآمد بے داغ تھا اور سپورٹ ٹیم ناقابل یقین مددگار تھا۔ ہم نے اپنے نقدی بہاؤ کے انتظام میں ایک قابل ذکر بہتری دیکھی ہے۔"',
                'testimonial3_position': 'آپریشنز مینیجر، سوئفٹ لاجسٹکس',
                'cta_title': 'کیا آپ اپنے مالی انتظام کو تبدیل کرنے کے لیے تیار ہیں؟',
                'cta_subtitle': 'ان ہزاروں کاروباروں میں شامل ہوں جو اپنے مالی آپریشنز کے لیے فن فلو پر بھروسا کرتے ہیں۔ بغیر کسی ذمہ داری کے آج اپنی مفت آزمائش شروع کریں۔',
                'get_started_now': 'ابھی شروع کریں',
                'footer_description': 'مستقبل کی سوچ رکھنے والے کاروباروں کے لیے جدید مالی حل۔',
                'products': 'مصنوعات',
                'cash_flow': 'نقدی بہاؤ کا انتظام',
                'expense_tracking': 'خرچ کی پیچھان',
                'tax_optimization': 'ٹیکس کی بہتری',
                'company': 'کمپنی',
                'about_us': 'ہمارے بارے میں',
                'careers': 'ملازمتیں',
                'press': 'پریس',
                'partners': 'پارٹنرز',
                'contact': 'رابطہ کریں',
                'resources': 'وسائل',
                'blog': 'بلاگ',
                'help_center': 'مدد مرکز',
                'webinars': 'ویبینارز',
                'case_studies': 'کیس اسٹڈیز',
                'api_documentation': 'API دستاویزات',
                'all_rights_reserved': 'تمام حقوق محفوظ ہیں'
            }
        };

        // Language Selector
        const languageSelect = document.getElementById('languageSelect');
        
        languageSelect.addEventListener('change', function() {
            const lang = this.value;
            
            // Update HTML lang attribute
            document.documentElement.lang = lang;
            
            // Set direction for RTL languages
            if (lang === 'ar' || lang === 'ur') {
                document.documentElement.dir = 'rtl';
            } else {
                document.documentElement.dir = 'ltr';
            }
            
            // Translate all elements with data-translate attribute
            document.querySelectorAll('[data-translate]').forEach(element => {
                const key = element.getAttribute('data-translate');
                if (translations[lang] && translations[lang][key]) {
                    element.textContent = translations[lang][key];
                }
            });
            
            // Save language preference
            localStorage.setItem('language', lang);
        });

        // Check for saved language preference on page load
        window.addEventListener('DOMContentLoaded', () => {
            const savedLanguage = localStorage.getItem('language') || 'en';
            languageSelect.value = savedLanguage;
            languageSelect.dispatchEvent(new Event('change'));
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.querySelector('.nav-links');
        
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        // Glass cards animation
        document.addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.glass-card');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const angleY = (x - centerX) / 25;
                const angleX = (centerY - y) / 25;
                
                card.style.transform = `perspective(1000px) rotateX(${angleX}deg) rotateY(${angleY}deg) translateY(-10px)`;
            });
        });

        document.addEventListener('mouseleave', () => {
            const cards = document.querySelectorAll('.glass-card');
            cards.forEach(card => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(-10px)';
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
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

        // Add parallax effect to floating elements
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelectorAll('.floating-element');
            
            parallax.forEach(element => {
                const speed = element.getAttribute('data-speed') || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    </script>
</body>
</html>