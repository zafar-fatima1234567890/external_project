<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinFlow - Modern Financial Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <style>
        /* BASE STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #0a0a1a;
            --neon: #4cc9f0; /* Added for clarity */
            --gradient: linear-gradient(135deg, #4361ee, #3a0ca3, #7209b7);
        }

        body {
            color: var(--light);
            min-height: 100vh;
            overflow-x: hidden;
            background: var(--dark);
            /* Important for Google Translate to prevent unwanted top margin */
            top: 0px !important; 
        }

        /* Animated Background & Shapes */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(-45deg, #0a0a1a, #1a1a2e, #16213e, #0f3460);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            background: rgba(76, 201, 240, 0.1);
            border-radius: 50%;
            filter: blur(40px);
            animation: float 20s infinite linear;
        }

        .shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 5%;
            animation-duration: 25s;
        }

        .shape:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 60%;
            left: 80%;
            animation-duration: 20s;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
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

        /* Custom Cursor (Requires JS to function) */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--neon);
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
            border: 2px solid rgba(76, 201, 240, 0.5);
            pointer-events: none;
            z-index: 9998;
            transition: transform 0.6s;
        }

        /* HEADER STYLES */
        header {
            padding: 20px 0;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
            background: rgba(10, 10, 26, 0.8);
            backdrop-filter: blur(15px);
        }

        header.scrolled {
            background: rgba(10, 10, 26, 0.95);
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.2);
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
        }

        .logo i {
            color: var(--accent);
            margin-right: 10px;
            font-size: 32px;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            color: var(--light);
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
            background: var(--accent);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .cta-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cta-button {
            background: var(--gradient);
            color: var(--light);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            overflow: hidden;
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
            box-shadow: 0 7px 20px rgba(67, 97, 238, 0.4);
        }

        /* GOOGLE TRANSLATE WIDGET STYLES */
        #google_translate_element {
            margin-left: 15px;
            display: inline-block;
        }

        .goog-te-gadget-simple {
            border: 1px solid rgba(76, 201, 240, 0.5) !important;
            background-color: rgba(10, 10, 26, 0.9) !important;
            border-radius: 20px !important;
            padding: 5px 10px !important;
            box-shadow: none !important;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .goog-te-gadget-simple:hover {
            background-color: rgba(67, 97, 238, 0.2) !important;
        }

        .goog-te-gadget-simple span {
            color: var(--light) !important;
            font-size: 14px !important;
            font-weight: 500;
        }

        /* Hide the default Google top bar after translation */
        body > .goog-te-spinner-pos, 
        body > .goog-te-banner-frame {
            display: none !important;
            visibility: hidden !important;
        }

        /* Hide the Powered By link (optional, but cleaner) */
        .goog-logo-link {
            display: none !important;
        }

        /* Style the language link that shows up next to "Translate" */
        .goog-te-combo {
            color: var(--light) !important;
            background-color: var(--dark) !important;
            border: 1px solid var(--accent) !important;
            padding: 5px !important;
            border-radius: 5px !important;
            margin-left: 5px;
        }
        /* End of GOOGLE TRANSLATE WIDGET STYLES */

        /* HERO SECTION */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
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
            background: linear-gradient(to right, #fff, #4cc9f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .secondary-button {
            background: transparent;
            color: var(--light);
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .secondary-button:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent);
        }

        .floating-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: transform 0.5s, box-shadow 0.5s;
            animation: floatCard 6s ease-in-out infinite;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .floating-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .stats-card {
            width: 300px;
            text-align: center;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--accent);
        }

        .stats-card p {
            font-size: 1rem;
            opacity: 0.8;
        }

        /* FEATURES SECTION */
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
            background: linear-gradient(to right, #fff, #4cc9f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.8;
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
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(76, 201, 240, 0.1));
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
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: var(--accent);
            transition: all 0.3s;
        }

        .feature-card:hover .feature-icon {
            background: var(--accent);
            color: var(--light);
            transform: rotateY(180deg);
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .feature-card p {
            opacity: 0.8;
            line-height: 1.6;
        }

        /* IMAGE GALLERY SECTION */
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
            background: rgba(0, 0, 0, 0.7);
            padding: 15px;
            transform: translateY(100%);
            transition: transform 0.3s;
        }

        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
        }

        /* TESTIMONIALS SECTION */
        .testimonials {
            padding: 100px 0;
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
            color: var(--accent);
            opacity: 0.3;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            /* background: var(--accent); This was replaced by the actual image */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
            font-size: 1.2rem;
            overflow: hidden; /* To ensure image respects border-radius */
        }

        .author-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .author-info p {
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /* CTA SECTION */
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
            border: 1px solid rgba(76, 201, 240, 0.5); /* Added for visibility */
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
                rgba(76, 201, 240, 0.3), 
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
        }

        .cta-card p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* FOOTER */
        footer {
            background: rgba(0, 0, 0, 0.2);
            padding: 60px 0 30px;
            backdrop-filter: blur(10px);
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
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 3px;
            background: var(--accent);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--light);
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s;
            display: flex;
            align-items: center;
        }

        .footer-links a i {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .footer-links a:hover {
            opacity: 1;
            color: var(--accent);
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
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* RESPONSIVE DESIGN */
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
            /* You would typically add a mobile menu button here, but kept the original behavior */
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
            }

            .gallery-item {
                height: 200px;
            }
            
            .cta-group {
                flex-direction: column;
                align-items: stretch;
            }
            .cta-button {
                margin-bottom: 10px;
            }
            
            #google_translate_element {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <header id="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <i class="fas fa-chart-line"></i>
                    FinFlow
                </div>
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">About</a></li>
                </ul>
                <div class="cta-group">
                    <div id="google_translate_element"></div>
                    <button class="cta-button">Get Started</button>
                </div>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 data-aos="fade-right">Smart Financial Solutions for Modern Businesses</h1>
                    <p data-aos="fade-right" data-aos-delay="200">FinFlow provides cutting-edge financial tools and insights to help your business grow, optimize cash flow, and make data-driven decisions with confidence.</p>
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="400">
                        <button class="cta-button">Start Free Trial</button>
                        <button class="secondary-button">View Demo</button>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="floating-card stats-card" data-aos="fade-left" data-aos-delay="600">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Financial Dashboard" style="width: 100%; border-radius: 15px; margin-bottom: 15px;">
                        <h3>98%</h3>
                        <p>Client Satisfaction Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-section">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">Our Platform in Action</h2>
                <p data-aos="fade-up" data-aos-delay="200">Explore the powerful features of FinFlow through these visual examples</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="0">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Financial Analytics">
                    <div class="gallery-caption">
                        <h3>Financial Analytics</h3>
                        <p>Deep insights into your financial data</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Investment Planning">
                    <div class="gallery-caption">
                        <h3>Investment Planning</h3>
                        <p>Smart tools for investment decisions</p>
                    </div>
                </div>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80" alt="Mobile Experience">
                    <div class="gallery-caption">
                        <h3>Mobile Experience</h3>
                        <p>Access your finances on the go</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">Why Choose FinFlow?</h2>
                <p data-aos="fade-up" data-aos-delay="200">Our platform offers comprehensive financial management tools designed to streamline your business operations.</p>
            </div>
            <div class="features-grid">
                <div class="floating-card feature-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Advanced Analytics</h3>
                    <p>Gain deep insights into your financial performance with our powerful analytics dashboard and reporting tools.</p>
                </div>
                <div class="floating-card feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Bank-Level Security</h3>
                    <p>Your financial data is protected with enterprise-grade security and encryption protocols.</p>
                </div>
                <div class="floating-card feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-sync"></i>
                    </div>
                    <h3>Real-Time Sync</h3>
                    <p>Automatically sync your financial data across all platforms and devices in real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">What Our Clients Say</h2>
                <p data-aos="fade-up" data-aos-delay="200">Hear from businesses that have transformed their financial management with FinFlow.</p>
            </div>
            <div class="testimonial-grid">
                <div class="floating-card testimonial-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="testimonial-text">"FinFlow has revolutionized how we manage our finances. The insights we've gained have helped us increase profitability by 23% in just six months."</div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                             <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Mitchell" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        </div>
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <p>CEO, TechNova Solutions</p>
                        </div>
                    </div>
                </div>
                <div class="floating-card testimonial-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-text">"The automation features have saved us countless hours of manual work. Our team can now focus on strategic decisions rather than data entry."</div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                             <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Robert Johnson" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        </div>
                        <div class="author-info">
                            <h4>Robert Johnson</h4>
                            <p>Finance Director, Global Retail Inc.</p>
                        </div>
                    </div>
                </div>
                <div class="floating-card testimonial-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="testimonial-text">"Implementation was seamless, and the support team was incredibly helpful. We've seen a significant improvement in our cash flow management."</div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                             <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily Watson" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        </div>
                        <div class="author-info">
                            <h4>Emily Watson</h4>
                            <p>Operations Manager, Swift Logistics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="floating-card cta-card" data-aos="zoom-in">
                <h2>Ready to Transform Your Financial Management?</h2>
                <p>Join thousands of businesses that trust FinFlow for their financial operations. Start your free trial today with no commitment.</p>
                <button class="cta-button">Get Started Now</button>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>FinFlow</h3>
                    <p>Modern financial solutions for forward-thinking businesses.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Products</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Financial Analytics</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Cash Flow Management</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Expense Tracking</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Investment Planning</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Tax Optimization</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Company</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Careers</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Press & Media</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Blog</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Partner Program</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Help Center</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQs</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                &copy; 2024 FinFlow. All rights reserved. Designed with <i class="fas fa-heart" style="color: var(--accent);"></i> for modern finance.
            </div>
        </div>
    </footer>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script type="text/javascript">
        // Google Translate Initialization Function
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }

        // Custom Cursor JS (Optional - if you want to use the .cursor styles)
        /*
        const cursor = document.querySelector('.cursor');
        const follower = document.querySelector('.cursor-follower');
        document.addEventListener('mousemove', e => {
            cursor.style.transform = `translate3d(${e.clientX - 10}px, ${e.clientY - 10}px, 0)`;
            follower.style.transform = `translate3d(${e.clientX - 20}px, ${e.clientY - 20}px, 0)`;
        });
        */

        // Header Scroll Effect
        window.onscroll = function() {
            var header = document.getElementById("header");
            if (window.pageYOffset > 50) {
                header.classList.add("scrolled");
            } else {
                header.classList.remove("scrolled");
            }
        };
    </script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Initialize AOS to make the data-aos effects work
        AOS.init({
            duration: 1000, // Animation duration in ms
            once: true,      // Animations only happen once
        });
    </script>
</body>
</html>