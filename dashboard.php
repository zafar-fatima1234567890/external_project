<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinFlow - Modern Financial Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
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

        .language-btn {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            font-weight: 500;
            color: var(--text);
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .language-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .language-btn i {
            margin-left: 8px;
        }

        .language-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 15px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            min-width: 200px;
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s;
            overflow: hidden;
            margin-top: 10px;
        }

        .language-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .language-option {
            padding: 12px 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .language-option:hover {
            background: rgba(15, 188, 249, 0.1);
        }

        .language-option img {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        .language-option span {
            font-size: 14px;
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
                    FinFlow
                </div>
                <ul class="nav-links">
                    <li><a href="#" data-translate="nav-home">Home</a></li>
                    <li><a href="#" data-translate="nav-services">Services</a></li>
                    <li><a href="#" data-translate="nav-features">Features</a></li>
                    <li><a href="#" data-translate="nav-pricing">Pricing</a></li>
                    <li><a href="#" data-translate="nav-about">About</a></li>
                    <li class="language-selector">
                        <div class="language-btn" id="languageBtn">
                            <span id="selectedLang">EN</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="language-dropdown" id="languageDropdown">
                            <div class="language-option" data-lang="en">
                                <img src="https://flagcdn.com/w20/us.png" alt="English">
                                <span>English</span>
                            </div>
                            <div class="language-option" data-lang="es">
                                <img src="https://flagcdn.com/w20/es.png" alt="Spanish">
                                <span>Spanish</span>
                            </div>
                            <div class="language-option" data-lang="hi">
                                <img src="https://flagcdn.com/w20/in.png" alt="Hindi">
                                <span>Hindi</span>
                            </div>
                        </div>
                    </li>
                </ul>
                <button class="cta-button" data-translate="btn-get-started">Get Started</button>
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
                    <h1 class="glow-text" data-aos="fade-right" data-translate="hero-title">Smart Financial Solutions for Modern Businesses</h1>
                    <p data-aos="fade-right" data-aos-delay="200" data-translate="hero-description">FinFlow provides cutting-edge financial tools and insights to help your business grow, optimize cash flow, and make data-driven decisions with confidence.</p>
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="400">
                        <button class="cta-button" data-translate="btn-start-trial">Start Free Trial</button>
                        <button class="secondary-button" data-translate="btn-view-demo">View Demo</button>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="glass-card stats-card" data-aos="fade-left" data-aos-delay="600">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Financial Dashboard">
                        <h3>98%</h3>
                        <p data-translate="stats-client-satisfaction">Client Satisfaction Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="gallery-title">Our Platform in Action</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="gallery-description">Explore the powerful features of FinFlow through these visual examples</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="0">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Financial Analytics">
                    <div class="gallery-caption">
                        <h3 data-translate="gallery-analytics-title">Financial Analytics</h3>
                        <p data-translate="gallery-analytics-description">Deep insights into your financial data</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Investment Planning">
                    <div class="gallery-caption">
                        <h3 data-translate="gallery-investment-title">Investment Planning</h3>
                        <p data-translate="gallery-investment-description">Smart tools for investment decisions</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Mobile Experience">
                    <div class="gallery-caption">
                        <h3 data-translate="gallery-mobile-title">Mobile Experience</h3>
                        <p data-translate="gallery-mobile-description">Access your finances on the go</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="features-title">Why Choose FinFlow?</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="features-description">Our platform offers comprehensive financial management tools designed to streamline your business operations.</p>
            </div>
            <div class="features-grid">
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 data-translate="feature-analytics-title">Advanced Analytics</h3>
                    <p data-translate="feature-analytics-description">Gain deep insights into your financial performance with our powerful analytics dashboard and reporting tools.</p>
                </div>
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 data-translate="feature-security-title">Bank-Level Security</h3>
                    <p data-translate="feature-security-description">Your financial data is protected with enterprise-grade security and encryption protocols.</p>
                </div>
                <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-sync"></i>
                    </div>
                    <h3 data-translate="feature-sync-title">Real-Time Sync</h3>
                    <p data-translate="feature-sync-description">Automatically sync your financial data across all platforms and devices in real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up" data-translate="testimonials-title">What Our Clients Say</h2>
                <p data-aos="fade-up" data-aos-delay="200" data-translate="testimonials-description">Hear from businesses that have transformed their financial management with FinFlow.</p>
            </div>
            <div class="testimonial-grid">
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Mitchell">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial-1">FinFlow has revolutionized how we manage our finances. The insights we've gained have helped us increase profitability by 23% in just six months.</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <p>CEO, TechNova Solutions</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Robert Johnson">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial-2">The automation features have saved us countless hours of manual work. Our team can now focus on strategic decisions rather than data entry.</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Robert Johnson</h4>
                            <p>Finance Director, Global Retail Inc.</p>
                        </div>
                    </div>
                </div>
                <div class="glass-card testimonial-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="author-avatar">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily Watson">
                    </div>
                    <p class="testimonial-text" data-translate="testimonial-3">Implementation was seamless, and the support team was incredibly helpful. We've seen a significant improvement in our cash flow management.</p>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h4>Emily Watson</h4>
                            <p>Operations Manager, Swift Logistics</p>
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
                <h2 data-translate="cta-title">Ready to Transform Your Financial Management?</h2>
                <p data-translate="cta-description">Join thousands of businesses that trust FinFlow for their financial operations. Start your free trial today with no commitment.</p>
                <button class="cta-button" data-translate="btn-get-started-now">Get Started Now</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>FinFlow</h3>
                    <p data-translate="footer-description">Modern financial solutions for forward-thinking businesses.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3 data-translate="footer-products">Products</h3>
                    <ul class="footer-links">
                        <li><a href="#" data-translate="footer-analytics">Financial Analytics</a></li>
                        <li><a href="#" data-translate="footer-cashflow">Cash Flow Management</a></li>
                        <li><a href="#" data-translate="footer-expense">Expense Tracking</a></li>
                        <li><a href="#" data-translate="footer-investment">Investment Planning</a></li>
                        <li><a href="#" data-translate="footer-tax">Tax Optimization</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3 data-translate="footer-company">Company</h3>
                    <ul class="footer-links">
                        <li><a href="#" data-translate="footer-about">About Us</a></li>
                        <li><a href="#" data-translate="footer-careers">Careers</a></li>
                        <li><a href="#" data-translate="footer-press">Press</a></li>
                        <li><a href="#" data-translate="footer-partners">Partners</a></li>
                        <li><a href="#" data-translate="footer-contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3 data-translate="footer-resources">Resources</h3>
                    <ul class="footer-links">
                        <li><a href="#" data-translate="footer-blog">Blog</a></li>
                        <li><a href="#" data-translate="footer-help">Help Center</a></li>
                        <li><a href="#" data-translate="footer-webinars">Webinars</a></li>
                        <li><a href="#" data-translate="footer-case">Case Studies</a></li>
                        <li><a href="#" data-translate="footer-api">API Documentation</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p data-translate="footer-copyright">&copy; 2023 FinFlow. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        // Translation object
        const translations = {
            en: {
                'nav-home': 'Home',
                'nav-services': 'Services',
                'nav-features': 'Features',
                'nav-pricing': 'Pricing',
                'nav-about': 'About',
                'btn-get-started': 'Get Started',
                'hero-title': 'Smart Financial Solutions for Modern Businesses',
                'hero-description': 'FinFlow provides cutting-edge financial tools and insights to help your business grow, optimize cash flow, and make data-driven decisions with confidence.',
                'btn-start-trial': 'Start Free Trial',
                'btn-view-demo': 'View Demo',
                'stats-client-satisfaction': 'Client Satisfaction Rate',
                'gallery-title': 'Our Platform in Action',
                'gallery-description': 'Explore the powerful features of FinFlow through these visual examples',
                'gallery-analytics-title': 'Financial Analytics',
                'gallery-analytics-description': 'Deep insights into your financial data',
                'gallery-investment-title': 'Investment Planning',
                'gallery-investment-description': 'Smart tools for investment decisions',
                'gallery-mobile-title': 'Mobile Experience',
                'gallery-mobile-description': 'Access your finances on the go',
                'features-title': 'Why Choose FinFlow?',
                'features-description': 'Our platform offers comprehensive financial management tools designed to streamline your business operations.',
                'feature-analytics-title': 'Advanced Analytics',
                'feature-analytics-description': 'Gain deep insights into your financial performance with our powerful analytics dashboard and reporting tools.',
                'feature-security-title': 'Bank-Level Security',
                'feature-security-description': 'Your financial data is protected with enterprise-grade security and encryption protocols.',
                'feature-sync-title': 'Real-Time Sync',
                'feature-sync-description': 'Automatically sync your financial data across all platforms and devices in real-time.',
                'testimonials-title': 'What Our Clients Say',
                'testimonials-description': 'Hear from businesses that have transformed their financial management with FinFlow.',
                'testimonial-1': 'FinFlow has revolutionized how we manage our finances. The insights we\'ve gained have helped us increase profitability by 23% in just six months.',
                'testimonial-2': 'The automation features have saved us countless hours of manual work. Our team can now focus on strategic decisions rather than data entry.',
                'testimonial-3': 'Implementation was seamless, and the support team was incredibly helpful. We\'ve seen a significant improvement in our cash flow management.',
                'cta-title': 'Ready to Transform Your Financial Management?',
                'cta-description': 'Join thousands of businesses that trust FinFlow for their financial operations. Start your free trial today with no commitment.',
                'btn-get-started-now': 'Get Started Now',
                'footer-description': 'Modern financial solutions for forward-thinking businesses.',
                'footer-products': 'Products',
                'footer-analytics': 'Financial Analytics',
                'footer-cashflow': 'Cash Flow Management',
                'footer-expense': 'Expense Tracking',
                'footer-investment': 'Investment Planning',
                'footer-tax': 'Tax Optimization',
                'footer-company': 'Company',
                'footer-about': 'About Us',
                'footer-careers': 'Careers',
                'footer-press': 'Press',
                'footer-partners': 'Partners',
                'footer-contact': 'Contact',
                'footer-resources': 'Resources',
                'footer-blog': 'Blog',
                'footer-help': 'Help Center',
                'footer-webinars': 'Webinars',
                'footer-case': 'Case Studies',
                'footer-api': 'API Documentation',
                'footer-copyright': '© 2023 FinFlow. All rights reserved.'
            },
            es: {
                'nav-home': 'Inicio',
                'nav-services': 'Servicios',
                'nav-features': 'Características',
                'nav-pricing': 'Precios',
                'nav-about': 'Acerca de',
                'btn-get-started': 'Comenzar',
                'hero-title': 'Soluciones financieras inteligentes para negocios modernos',
                'hero-description': 'FinFlow proporciona herramientas financieras e información de vanguardia para ayudar a su negocio a crecer, optimizar el flujo de caja y tomar decisiones basadas en datos con confianza.',
                'btn-start-trial': 'Iniciar prueba gratuita',
                'btn-view-demo': 'Ver demostración',
                'stats-client-satisfaction': 'Tasa de satisfacción del cliente',
                'gallery-title': 'Nuestra plataforma en acción',
                'gallery-description': 'Explora las potentes funciones de FinFlow a través de estos ejemplos visuales',
                'gallery-analytics-title': 'Análisis financiero',
                'gallery-analytics-description': 'Información profunda sobre tus datos financieros',
                'gallery-investment-title': 'Planificación de inversiones',
                'gallery-investment-description': 'Herramientas inteligentes para decisiones de inversión',
                'gallery-mobile-title': 'Experiencia móvil',
                'gallery-mobile-description': 'Accede a tus finanzas sobre la marcha',
                'features-title': '¿Por qué elegir FinFlow?',
                'features-description': 'Nuestra plataforma ofrece herramientas de gestión financiera integrales diseñadas para optimizar las operaciones de tu negocio.',
                'feature-analytics-title': 'Análisis avanzado',
                'feature-analytics-description': 'Obtén información profunda sobre tu rendimiento financiero con nuestro potente panel de análisis y herramientas de informes.',
                'feature-security-title': 'Seguridad de nivel bancario',
                'feature-security-description': 'Tus datos financieros están protegidos con protocolos de seguridad y cifrado de nivel empresarial.',
                'feature-sync-title': 'Sincronización en tiempo real',
                'feature-sync-description': 'Sincroniza automáticamente tus datos financieros en todas las plataformas y dispositivos en tiempo real.',
                'testimonials-title': 'Lo que dicen nuestros clientes',
                'testimonials-description': 'Escucha a las empresas que han transformado su gestión financiera con FinFlow.',
                'testimonial-1': 'FinFlow ha revolucionado cómo gestionamos nuestras finanzas. Las ideas que hemos obtenido nos han ayudado a aumentar la rentabilidad en un 23% en solo seis meses.',
                'testimonial-2': 'Las funciones de automatización nos han ahorrado innumerables horas de trabajo manual. Nuestro equipo ahora puede enfocarse en decisiones estratégicas en lugar de ingresar datos.',
                'testimonial-3': 'La implementación fue fluida, y el equipo de soporte fue increíblemente útil. Hemos visto una mejora significativa en la gestión de nuestro flujo de caja.',
                'cta-title': '¿Listo para transformar tu gestión financiera?',
                'cta-description': 'Únete a miles de empresas que confían en FinFlow para sus operaciones financieras. Comienza tu prueba gratuita hoy sin compromiso.',
                'btn-get-started-now': 'Comienza ahora',
                'footer-description': 'Soluciones financieras modernas para empresas con visión de futuro.',
                'footer-products': 'Productos',
                'footer-analytics': 'Análisis financiero',
                'footer-cashflow': 'Gestión de flujo de caja',
                'footer-expense': 'Seguimiento de gastos',
                'footer-investment': 'Planificación de inversiones',
                'footer-tax': 'Optimización fiscal',
                'footer-company': 'Compañía',
                'footer-about': 'Sobre nosotros',
                'footer-careers': 'Carreras',
                'footer-press': 'Prensa',
                'footer-partners': 'Socios',
                'footer-contact': 'Contacto',
                'footer-resources': 'Recursos',
                'footer-blog': 'Blog',
                'footer-help': 'Centro de ayuda',
                'footer-webinars': 'Webinarios',
                'footer-case': 'Estudios de caso',
                'footer-api': 'Documentación de API',
                'footer-copyright': '© 2023 FinFlow. Todos los derechos reservados.'
            },
            hi: {
                'nav-home': 'होम',
                'nav-services': 'सेवाएँ',
                'nav-features': 'विशेषताएँ',
                'nav-pricing': 'मूल्य निर्धारण',
                'nav-about': 'हमारे बारे में',
                'btn-get-started': 'शुरू करें',
                'hero-title': 'आधुनिक व्यवसायों के लिए स्मार्ट वित्तीय समाधान',
                'hero-description': 'FinFlow आपके व्यवसाय को बढ़ाने, नकदी प्रवाह को अनुकूलित करने और आत्मविश्वास के साथ डेटा-आधारित निर्णय लेने में मदद करने के लिए अत्याधुनिक वित्तीय उपकरण और अंतर्दृष्टि प्रदान करता है।',
                'btn-start-trial': 'मुफ्त ट्रायल शुरू करें',
                'btn-view-demo': 'डेमो देखें',
                'stats-client-satisfaction': 'ग्राहक संतुष्टि दर',
                'gallery-title': 'हमारा मंच कार्यरत',
                'gallery-description': 'इन दृश्य उदाहरणों के माध्यम से FinFlow की शक्तिशाली विशेषताओं का अन्वेषण करें',
                'gallery-analytics-title': 'वित्तीय विश्लेषण',
                'gallery-analytics-description': 'आपके वित्तीय डेटा में गहरी अंतर्दृष्टि',
                'gallery-investment-title': 'निवेश योजना',
                'gallery-investment-description': 'निवेश निर्णयों के लिए स्मार्ट उपकरण',
                'gallery-mobile-title': 'मोबाइल अनुभव',
                'gallery-mobile-description': 'चलते-फिरते अपनी वित्तीय स्थिति तक पहुँचें',
                'features-title': 'FinFlow क्यों चुनें?',
                'features-description': 'हमारा मंच आपके व्यवसाय संचालन को सुव्यवस्थित करने के लिए डिज़ाइन किए गए व्यापक वित्तीय प्रबंधन उपकरण प्रदान करता है।',
                'feature-analytics-title': 'उन्नत विश्लेषण',
                'feature-analytics-description': 'हमारे शक्तिशाली विश्लेषण डैशबोर्ड और रिपोर्टिंग टूल्स के साथ अपने वित्तीय प्रदर्शन में गहरी अंतर्दृष्टि प्राप्त करें।',
                'feature-security-title': 'बैंक-स्तरीय सुरक्षा',
                'feature-security-description': 'आपका वित्तीय डेटा उद्यम-स्तरीय सुरक्षा और एन्क्रिप्शन प्रोटोकॉल के साथ सुरक्षित है।',
                'feature-sync-title': 'वास्तविक समय सिंक',
                'feature-sync-description': 'सभी प्लेटफार्मों और डिवाइसों पर अपने वित्तीय डेटा को वास्तविक समय में स्वचालित रूप से सिंक करें।',
                'testimonials-title': 'हमारे ग्राहक क्या कहते हैं',
                'testimonials-description': 'उन व्यवसायों से सुनें जिन्होंने FinFlow के साथ अपने वित्तीय प्रबंधन को बदल दिया है।',
                'testimonial-1': 'FinFlow ने हमारे वित्त प्रबंधन को पूरी तरह से बदल दिया है। हमें मिली अंतर्दृष्टि ने हमें केवल छह महीनों में लाभप्रदता में 23% की वृद्धि करने में मदद की है।',
                'testimonial-2': 'स्वचालन सुविधाओं ने हमें अनगिनत घंटों का मैन्युअल काम बचाया है। हमारी टीम अब डेटा प्रविष्टि के बजाय रणनीतिक निर्णयों पर ध्यान केंद्रित कर सकती है।',
                'testimonial-3': 'कार्यान्वयन निर्बाध था, और सहायता टीम अविश्वसनीय रूप से मददगार थी। हमने अपने नकदी प्रवाह प्रबंधन में महत्वपूर्ण सुधार देखा है।',
                'cta-title': 'क्या आप अपने वित्तीय प्रबंधन को बदलने के लिए तैयार हैं?',
                'cta-description': 'हजारों व्यवसायों में शामिल हों जो अपनी वित्तीय गतिविधियों के लिए FinFlow पर भरोसा करते हैं। आज ही बिना किसी प्रतिबद्धता के अपना मुफ्त ट्रायल शुरू करें।',
                'btn-get-started-now': 'अब शुरू करें',
                'footer-description': 'आगे की सोच रखने वाले व्यवसायों के लिए आधुनिक वित्तीय समाधान।',
                'footer-products': 'उत्पाद',
                'footer-analytics': 'वित्तीय विश्लेषण',
                'footer-cashflow': 'नकदी प्रवाह प्रबंधन',
                'footer-expense': 'खर्च ट्रैकिंग',
                'footer-investment': 'निवेश योजना',
                'footer-tax': 'कर अनुकूलन',
                'footer-company': 'कंपनी',
                'footer-about': 'हमारे बारे में',
                'footer-careers': 'करियर',
                'footer-press': 'प्रेस',
                'footer-partners': 'साझेदार',
                'footer-contact': 'संपर्क',
                'footer-resources': 'संसाधन',
                'footer-blog': 'ब्लॉग',
                'footer-help': 'सहायता केंद्र',
                'footer-webinars': 'वेबिनार',
                'footer-case': 'केस स्टडीज',
                'footer-api': 'API दस्तावेज़ीकरण',
                'footer-copyright': '© 2023 FinFlow। सभी अधिकार सुरक्षित।'
            }
        };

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

        // Language Selector
        const languageBtn = document.getElementById('languageBtn');
        const languageDropdown = document.getElementById('languageDropdown');
        const selectedLang = document.getElementById('selectedLang');
        const languageOptions = document.querySelectorAll('.language-option');

        // Function to update content based on selected language
        function updateContent(lang) {
            const elements = document.querySelectorAll('[data-translate]');
            elements.forEach(element => {
                const key = element.getAttribute('data-translate');
                if (translations[lang] && translations[lang][key]) {
                    element.textContent = translations[lang][key];
                }
            });
            document.documentElement.lang = lang;
            selectedLang.textContent = lang.toUpperCase();
            localStorage.setItem('selectedLanguage', lang);
            showNotification(`Language changed to: ${lang.toUpperCase()}`);
        }

        languageBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            languageDropdown.classList.toggle('active');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.language-selector')) {
                languageDropdown.classList.remove('active');
            }
        });

        // Handle language selection
        languageOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.stopPropagation();
                const langCode = this.getAttribute('data-lang');
                updateContent(langCode);
                languageDropdown.classList.remove('active');
            });
        });

        // Function to show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            
            notification.style.position = 'fixed';
            notification.style.bottom = '20px';
            notification.style.right = '20px';
            notification.style.background = 'var(--primary)';
            notification.style.color = 'white';
            notification.style.padding = '15px 20px';
            notification.style.borderRadius = '5px';
            notification.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.3)';
            notification.style.zIndex = '10000';
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(20px)';
            notification.style.transition = 'all 0.3s ease';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateY(0)';
            }, 10);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Check for saved language preference on page load
        window.addEventListener('DOMContentLoaded', () => {
            const savedLanguage = localStorage.getItem('selectedLanguage') || 'en';
            updateContent(savedLanguage);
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