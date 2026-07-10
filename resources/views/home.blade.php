<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xurya - New Energy for the Future</title>
    <style>
        /* Base Reset & Variables */
        html {
            scroll-behavior: smooth; /* Membuat efek scroll menjadi halus saat menu diklik */
        }

        :root {
            --primary: #059669; /* Emerald Green */
            --primary-hover: #047857;
            --text-dark: #1f2937;
            --text-gray: #6b7280;
            --text-light: #9ca3af;
            --bg-light: #f9fafb;
            --bg-gray: #f3f4f6;
            --white: #ffffff;
            --black: #0a0a0a;
            --font-main: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-main);
            color: var(--text-dark);
            background-color: var(--white);
            line-height: 1.5;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        img { max-width: 100%; height: auto; display: block; }

        /* Typography */
        h1, h2, h3 { font-weight: 400; line-height: 1.2; }
        h1 { font-size: 4rem; color: var(--white); margin-bottom: 1rem; }
        h2 { font-size: 2.5rem; margin-bottom: 1rem; }
        .text-bold { font-weight: 600; }
        .text-light-gray { color: var(--text-light); }
        .section-title span { color: var(--text-gray); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }
        .btn-primary:hover { background-color: var(--primary-hover); }
        .btn-outline {
            background-color: transparent;
            color: var(--white);
            border: 1px solid var(--white);
        }
        .btn-white {
            background-color: var(--white);
            color: var(--black);
        }

        /* Container */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Navbar */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background: var(--white);
        }
        .logo { font-size: 1.5rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;}
        .nav-links { display: flex; gap: 2rem; font-size: 0.9rem; font-weight: 500; }
        .nav-links a:hover { color: var(--primary); } /* Tambahan efek hover pada menu */
        .nav-actions { display: flex; align-items: center; gap: 1.5rem; font-size: 0.9rem;}

        /* Hero Section */
        .hero {
            position: relative;
            margin: 0 2rem;
            border-radius: 2rem;
            overflow: hidden;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('{{ asset('storage/assets/osscomputer.png') }}') center/cover;">
            padding: 6rem 4rem;
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .hero-top { font-size: 0.875rem; color: var(--white); margin-bottom: 1rem; }
        .hero-actions { display: flex; gap: 1.5rem; margin-top: 2rem; color: var(--white); font-weight: 500; }

        .hero-card {
            position: absolute;
            right: 4rem;
            top: 4rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 1rem;
            border-radius: 1rem;
            color: white;
            text-align: center;
            width: 250px;
        }
        .hero-card img { border-radius: 0.5rem; margin-bottom: 1rem; }

        /* Stats Section */
        .stats-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: -4rem; 
            padding-right: 4rem;
            position: relative;
            z-index: 10;
        }
        .stats-box {
            background: var(--white);
            border-radius: 1.5rem;
            padding: 2rem 4rem;
            display: flex;
            gap: 4rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .stat-item h3 { font-size: 2.5rem; font-weight: 500; margin-bottom: 0.25rem; }
        .stat-item p { font-size: 0.875rem; color: var(--text-gray); }

        /* Partners Section */
        .partners { padding: 6rem 2rem; }
        .partners-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4rem; }
        .partners-header h2 { max-width: 500px; }
        .partners-header p { max-width: 400px; color: var(--text-gray); }
        .partners-logos { display: flex; justify-content: space-between; gap: 1rem; }
        .partners-logos img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            filter: grayscale(100%);
            transition: all 0.3s;
        }
        .partners-logos img:hover {
            filter: grayscale(0);
            transform: scale(1.05);
        }
        .logo-circle {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-gray);
            transition: all 0.3s;
        }
        .logo-circle:hover { background: var(--white); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

        /* Features Section */
        .features { background: var(--bg-light); padding: 6rem 0; text-align: center; }
        .features h2 { margin-bottom: 4rem; }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }
        .feature-card {
            background: var(--white);
            padding: 2rem;
            border-radius: 1rem;
            text-align: left;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .feature-icon { width: 40px; height: 40px; background: #d1fae5; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; }
        .feature-card h4 { font-size: 1.125rem; margin-bottom: 0.5rem; font-weight: 500; }
        .feature-card p { font-size: 0.875rem; color: var(--text-gray); }

        /* Services Section */
        .services { padding: 8rem 0; }
        .services-container { display: flex; gap: 4rem; align-items: center; }
        .services-content { flex: 1; }
        .services-image { flex: 1; border-radius: 2rem; overflow: hidden; height: 600px; }
        .services-image img { width: 100%; height: 100%; object-fit: cover; }

        .services-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 3rem; }
        .service-card { border: 1px solid #e5e7eb; padding: 1.5rem; border-radius: 1rem; }
        .service-card span { font-size: 0.875rem; color: var(--text-light); }
        .service-card h4 { margin: 1rem 0; font-size: 1.125rem; }
        .service-card a { font-size: 0.875rem; text-decoration: underline; color: var(--text-gray); }

        /* Testimonial Section */
        .testimonial { padding: 4rem 0 8rem 0; text-align: center; }
        .testimonial h2 { margin-bottom: 4rem; }
        .testimonial-container { display: flex; gap: 4rem; text-align: left; align-items: center; }
        .testi-content { flex: 1; }
        .testi-content h3 { font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem; }
        .testi-content p { font-size: 1.125rem; color: var(--text-gray); margin-bottom: 2rem; line-height: 1.8; }
        .testi-author { margin-top: 2rem; font-size: 0.875rem; color: var(--text-gray); }
        .testi-image { flex: 1; border-radius: 2rem; overflow: hidden; height: 400px; }
        .testi-image img { width: 100%; height: 100%; object-fit: cover; }

        /* Footer */
        footer { background: var(--black); color: var(--white); padding: 6rem 2rem 2rem 2rem; }
        .footer-top { display: flex; justify-content: space-between; margin-bottom: 6rem; max-width: 1280px; margin-left: auto; margin-right: auto; }
        .footer-top h2 { font-size: 2.5rem; max-width: 600px; margin-bottom: 2rem; }
        .footer-checks { display: flex; gap: 2rem; font-size: 0.875rem; color: #a3a3a3; }
        .footer-checks span { display: flex; align-items: center; gap: 0.5rem; }

        .footer-right { max-width: 400px; }
        .footer-right p { color: #a3a3a3; margin-bottom: 2rem; line-height: 1.6; }

        .footer-bottom { border-top: 1px solid #333; padding-top: 2rem; display: flex; justify-content: space-between; align-items: center; max-width: 1280px; margin: 0 auto; font-size: 0.875rem; color: #a3a3a3; }
        .footer-nav { display: flex; gap: 2rem; }
        .footer-nav a:hover { color: var(--primary); }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <span style="color: var(--primary);">✦</span> Project Akbar
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <a href="login.html">Log in</a>
            <a href="#contact" class="btn btn-primary">Get in touch</a>
        </div>
    </header>

    <main>
        <section id="home" class="hero">
            <div>
                <p class="hero-top">#1 Energy provider in the world</p>
                <h1>New Energy<br>for the Future</h1>
                <div class="hero-actions">
                    <a href="#contact">Get in touch ↗</a>
                    <a href="#services">Our services ↗</a>
                </div>
            </div>
            
            <div class="hero-card">
               <img src="{{ asset('storage/assets/osscomputer.png') }}" alt="Logo">
                <p>Discover Our<br>Recent Project</p>
            </div>
        </section>

        <div class="stats-wrapper">
            <div class="stats-box">
                <div class="stat-item">
                    <h3>6 mil</h3>
                    <p>The company's<br>annual net income</p>
                </div>
                <div class="stat-item">
                    <h3>315</h3>
                    <p>Projects completed<br>worldwide</p>
                </div>
                <div class="stat-item">
                    <h3>120K</h3>
                    <p>Employees work in all<br>parts of the world</p>
                </div>
            </div>
        </div>

        <section id="about" class="container partners">
            <div class="partners-header">
                <h2 class="section-title"><span class="text-bold text-dark">Focusing on quality,</span> <span>we maintain customer trust</span></h2>
                <p>We ensure that every installation we build has strict quality checks. Sustainable solutions for an environmentally friendly and renewable future.</p>
            </div>
            <div class="partners-logos">
                <img src="{{ asset('storage/assets/Trend_Micro_logo.jpg') }}" alt="storage/assets/Trend_Micro_logo.jpg">
                <img src="{{ asset('storage/assets/TELIACYGATE.JPG') }}" alt="Logo">
                <img src="{{ asset('storage/assets/Medtronic-Logo.jpg') }}" alt="Logo">
                <img src="{{ asset('storage/assets/Headspace-feature.webp') }}" alt="Logo">
                <img src="{{ asset('storage/assets/business_logo.png') }}" alt="Logo">
            </div>
        </section>

        <section id="features" class="features">
            <div class="container">
                <h2 class="section-title"><span class="text-bold text-dark">We offer quality,</span> <span>with the best materials and service</span></h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">✦</div>
                        <h4>Layered security</h4>
                        <p>With layered security, we ensure the safety of every unit we provide.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">✓</div>
                        <h4>Quality control of each part</h4>
                        <p>Every unit you send is checked carefully for every detail.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💬</div>
                        <h4>Reliable customer service</h4>
                        <p>Our customer service is available 24 hours a week, with qualified people.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📘</div>
                        <h4>Maintenance manual book</h4>
                        <p>We provide a guidebook that can be used to ensure maximum care.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📦</div>
                        <h4>Delivered safely</h4>
                        <p>Every unit we send arrives safely and quickly, without any obstacles or drama.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">⚙️</div>
                        <h4>Based on artificial intelligence</h4>
                        <p>You can control and view each unit from your phone, it's very easy to use.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="container services">
            <div class="services-container">
                <div class="services-content">
                    <h2 class="section-title"><span class="text-bold text-dark">Trusted service,</span> <span>for your various needs</span></h2>
                    <a href="#contact" class="btn btn-primary" style="margin-top: 1rem;">Get in touch ↗</a>
                    
                    <div class="services-grid">
                        <div class="service-card">
                            <span>01</span>
                            <h4>Solar panels for home</h4>
                            <a href="#">View Details</a>
                        </div>
                        <div class="service-card">
                            <span>02</span>
                            <h4>Solar panels for industry</h4>
                            <a href="#">View Details</a>
                        </div>
                        <div class="service-card">
                            <span>03</span>
                            <h4>Solar panels for chargers</h4>
                            <a href="#">View Details</a>
                        </div>
                        <div class="service-card">
                            <span>04</span>
                            <h4>Wind power generator</h4>
                            <a href="#">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="services-image">
                    <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=800&q=80" alt="Solar Panel Worker">
                </div>
            </div>
        </section>

        <section class="container testimonial">
            <h2 class="section-title"><span class="text-bold text-dark">See how we solve problems,</span> <span>right on target</span></h2>
            
            <div class="testimonial-container">
                <div class="testi-content">
                    <h3>Medtronic</h3>
                    <p>"We have used services from Xurya for most of our stations, this is our strategic step to continue to increase the number of solar panel usage for our stations, we are very satisfied with the services from Xurya."</p>
                    <a href="#" class="btn btn-primary">View case study</a>
                    <p class="testi-author"><strong>Jeniffer Kolobaly</strong> – CTO EV Medtronic</p>
                </div>
                <div class="testi-image">
                    <img src="https://images.unsplash.com/photo-1593941707882-a5bba14938c7?auto=format&fit=crop&w=800&q=80" alt="Solar Carport">
                </div>
            </div>
        </section>
    </main>

    <footer id="contact">
        <div class="footer-top">
            <div>
                <h2>It's time to support zero pollution, <span style="color: #a3a3a3; font-weight: 300;">with renewable resources</span></h2>
                <div class="footer-checks">
                    <span><span style="color: var(--primary);">✓</span> Experienced for more than 10 years</span>
                    <span><span style="color: var(--primary);">✓</span> Support for the latest technology</span>
                </div>
            </div>
            <div class="footer-right">
                <p>By increasing the effectiveness and efficiency of electricity use, the use of renewable resources is very profitable for all industrial services.</p>
                <a href="#contact" class="btn btn-white">Get in touch ↗</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div style="color: white; font-weight: bold; display: flex; align-items: center; gap: 0.5rem;">
                <span style="color: var(--primary);">✦</span> Xurya
            </div>
            <ul class="footer-nav">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div style="display: flex; gap: 1rem;">
                <span>in</span> <span>X</span> <span>f</span> <span>ig</span>
            </div>
        </div>
        <div style="max-width: 1280px; margin: 2rem auto 0; display: flex; justify-content: space-between; font-size: 0.75rem; color: #525252;">
            <p>© 2024 Xurya Inc. All rights reserved</p>
            <p>Terms of Service &nbsp;&nbsp; Privacy Policy</p>
        </div>
    </footer>

</body>
</html>