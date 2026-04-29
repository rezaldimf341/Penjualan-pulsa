<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📱 PulsaKu - Solusi Pulsa & Data Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }

        :root {
            --primary: #4361ee; --secondary: #3f37c9; --accent: #4cc9f0;
            --success: #4ade80; --warning: #f59e0b; --dark: #1e293b;
            --light: #f8fafc; --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        html { scroll-padding-top: 80px; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        /* ===== NAVIGATION ===== */
        nav {
            position: fixed; top: 0; width: 100%;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 15px 5%;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        nav.scrolled { padding: 10px 5%; background: white; }

        .logo {
            font-size: 1.5rem; font-weight: 700;
            background: var(--gradient); -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex; align-items: center; gap: 8px;
        }

        .nav-links {
            display: flex; gap: 25px; list-style: none;
        }

        .nav-links a {
            text-decoration: none; color: var(--dark);
            font-weight: 500; font-size: 0.95rem;
            position: relative; padding: 5px 0;
            transition: color 0.3s;
        }

        .nav-links a::after {
            content: ''; position: absolute; bottom: 0; left: 0;
            width: 0; height: 2px; background: var(--gradient);
            transition: width 0.3s;
        }

        .nav-links a:hover { color: var(--primary); }
        .nav-links a:hover::after { width: 100%; }

        .nav-cta {
            padding: 10px 24px;
            background: var(--gradient);
            color: white; border: none; border-radius: 50px;
            font-weight: 600; cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
        }

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67,97,238,0.4);
        }

        .mobile-toggle { display: none; font-size: 1.5rem; cursor: pointer; }

        /* ===== HERO SECTION ===== */
        #home {
            min-height: 100vh;
            background: var(--gradient);
            display: flex; align-items: center; justify-content: center;
            padding: 100px 5% 80px;
            position: relative;
            overflow: hidden;
        }

        #home::before {
            content: ''; position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%; top: -200px; right: -200px;
            animation: float 8s ease-in-out infinite;
        }

        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }

        .hero-content {
            text-align: center; color: white; max-width: 700px;
            animation: slideUp 0.8s ease-out;
            position: relative; z-index: 1;
        }

        @keyframes slideUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }

        .hero-content h1 {
            font-size: 3rem; font-weight: 700; margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.2rem; opacity: 0.95; margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;
        }

        .btn-primary {
            padding: 14px 32px; background: white; color: var(--primary);
            border: none; border-radius: 50px; font-weight: 600;
            font-size: 1rem; cursor: pointer; text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .btn-outline {
            padding: 14px 32px; background: transparent; color: white;
            border: 2px solid white; border-radius: 50px; font-weight: 600;
            font-size: 1rem; cursor: pointer; text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            transition: all 0.3s;
        }

        .btn-outline:hover { background: white; color: var(--primary); }

        .hero-stats {
            display: flex; justify-content: center; gap: 40px;
            margin-top: 50px; flex-wrap: wrap;
        }

        .stat-item { text-align: center; }
        .stat-item .number { font-size: 2rem; font-weight: 700; display: block; }
        .stat-item .label { font-size: 0.9rem; opacity: 0.9; }

        /* ===== SECTIONS COMMON ===== */
        section { padding: 80px 5%; }
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h2 {
            font-size: 2rem; font-weight: 700; color: var(--dark);
            margin-bottom: 12px;
        }
        .section-header p { color: #64748b; max-width: 500px; margin: 0 auto; }
        .section-header .divider {
            width: 60px; height: 4px; background: var(--gradient);
            border-radius: 2px; margin: 15px auto;
        }

        /* ===== SERVICES ===== */
        #services { background: white; }
        
        .services-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
            gap: 25px; max-width: 1200px; margin: 0 auto;
        }

        .service-card {
            background: var(--light); border-radius: 20px; padding: 30px;
            text-align: center; transition: all 0.3s;
            border: 2px solid transparent;
        }

        .service-card:hover {
            transform: translateY(-8px); border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        .service-icon {
            width: 70px; height: 70px; border-radius: 50%;
            background: var(--gradient); display: flex;
            align-items: center; justify-content: center;
            margin: 0 auto 20px; font-size: 1.8rem; color: white;
        }

        .service-card h3 { font-size: 1.3rem; margin-bottom: 10px; }
        .service-card p { color: #64748b; font-size: 0.95rem; }

        /* ===== PRICING ===== */
        #pricing { background: var(--light); }
        
        .pricing-tabs {
            display: flex; justify-content: center; gap: 10px;
            margin-bottom: 30px; flex-wrap: wrap;
        }

        .tab-btn {
            padding: 10px 24px; border: 2px solid var(--primary);
            background: white; border-radius: 50px;
            font-weight: 500; cursor: pointer; transition: all 0.3s;
        }

        .tab-btn.active, .tab-btn:hover {
            background: var(--gradient); color: white; border-color: transparent;
        }

        .pricing-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
            gap: 25px; max-width: 1100px; margin: 0 auto;
        }

        .price-card {
            background: white; border-radius: 20px; padding: 30px;
            box-shadow: var(--shadow); position: relative;
            border: 2px solid transparent; transition: all 0.3s;
        }

        .price-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .price-card.featured { border-color: var(--warning); }
        .price-card.featured::before {
            content: '🔥 Populer'; position: absolute; top: -12px; right: 20px;
            background: var(--warning); color: white; padding: 4px 16px;
            border-radius: 20px; font-size: 0.8rem; font-weight: 600;
        }

        .price-header { text-align: center; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; }
        .price-header .operator { font-size: 2rem; margin-bottom: 8px; }
        .price-header h3 { font-size: 1.4rem; font-weight: 600; }
        .price-header .desc { color: #64748b; font-size: 0.9rem; }

        .price-list { list-style: none; margin-bottom: 25px; }
        .price-list li {
            display: flex; justify-content: space-between; padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0; font-size: 0.95rem;
        }
        .price-list li:last-child { border-bottom: none; }
        .price-list .price { font-weight: 600; color: var(--primary); }

        .buy-btn {
            width: 100%; padding: 12px; background: var(--gradient);
            color: white; border: none; border-radius: 12px;
            font-weight: 600; cursor: pointer; transition: all 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .buy-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(67,97,238,0.3); }

        /* ===== TESTIMONIALS ===== */
        #testimonials { background: white; }
        
        .testimonial-slider {
            max-width: 800px; margin: 0 auto; position: relative;
        }

        .testimonial-card {
            background: var(--light); border-radius: 20px; padding: 35px;
            text-align: center; box-shadow: var(--shadow);
        }

        .testimonial-card .avatar {
            width: 70px; height: 70px; border-radius: 50%;
            background: var(--gradient); margin: 0 auto 20px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.5rem; font-weight: 600;
        }

        .testimonial-card .quote {
            font-size: 1.1rem; font-style: italic; margin-bottom: 20px;
            color: var(--dark);
        }

        .testimonial-card .name { font-weight: 600; color: var(--primary); }
        .testimonial-card .role { color: #64748b; font-size: 0.9rem; }

        .testimonial-nav {
            display: flex; justify-content: center; gap: 10px; margin-top: 25px;
        }

        .testimonial-nav button {
            width: 45px; height: 45px; border-radius: 50%;
            border: 2px solid var(--primary); background: white;
            color: var(--primary); font-size: 1.2rem; cursor: pointer;
            transition: all 0.3s;
        }

        .testimonial-nav button:hover { background: var(--primary); color: white; }

        /* ===== CONTACT ===== */
        #contact { background: var(--gradient); color: white; }
        #contact .section-header h2, #contact .section-header p { color: white; }

        .contact-wrapper {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
            gap: 40px; max-width: 1000px; margin: 0 auto;
        }

        .contact-info { display: flex; flex-direction: column; gap: 20px; }
        
        .contact-item {
            display: flex; align-items: flex-start; gap: 15px;
        }
        .contact-item i {
            width: 45px; height: 45px; border-radius: 50%;
            background: rgba(255,255,255,0.2); display: flex;
            align-items: center; justify-content: center; font-size: 1.2rem;
        }
        .contact-item .text h4 { font-weight: 600; margin-bottom: 4px; }
        .contact-item .text p, .contact-item .text a {
            color: rgba(255,255,255,0.9); text-decoration: none;
        }

        .social-links { display: flex; gap: 12px; margin-top: 10px; }
        .social-links a {
            width: 45px; height: 45px; border-radius: 50%;
            background: rgba(255,255,255,0.2); display: flex;
            align-items: center; justify-content: center;
            color: white; font-size: 1.2rem; transition: all 0.3s;
        }
        .social-links a:hover { background: white; color: var(--primary); transform: translateY(-3px); }

        .contact-form {
            background: white; border-radius: 20px; padding: 30px;
            color: var(--dark);
        }

        .contact-form input, .contact-form textarea {
            width: 100%; padding: 14px; margin-bottom: 15px;
            border: 2px solid #e2e8f0; border-radius: 12px;
            font-family: inherit; font-size: 1rem; transition: border-color 0.3s;
        }
        .contact-form input:focus, .contact-form textarea:focus {
            outline: none; border-color: var(--primary);
        }
        .contact-form textarea { min-height: 120px; resize: vertical; }

        .contact-form button {
            width: 100%; padding: 14px; background: var(--gradient);
            color: white; border: none; border-radius: 12px;
            font-weight: 600; font-size: 1rem; cursor: pointer;
            transition: all 0.3s; display: flex; align-items: center;
            justify-content: center; gap: 8px;
        }
        .contact-form button:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark); color: rgba(255,255,255,0.8);
            padding: 40px 5% 20px; text-align: center;
        }
        footer .footer-logo {
            font-size: 1.5rem; font-weight: 700; color: white;
            margin-bottom: 15px; display: block;
        }
        footer p { margin-bottom: 20px; }
        footer .footer-links {
            display: flex; justify-content: center; gap: 25px;
            margin-bottom: 25px; flex-wrap: wrap;
        }
        footer .footer-links a {
            color: rgba(255,255,255,0.8); text-decoration: none;
            transition: color 0.3s;
        }
        footer .footer-links a:hover { color: var(--accent); }
        footer .copyright {
            padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.9rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-links {
                position: fixed; top: 70px; left: 0; right: 0;
                background: white; flex-direction: column;
                padding: 20px; gap: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                transform: translateY(-150%); transition: transform 0.3s;
            }
            .nav-links.active { transform: translateY(0); }
            .mobile-toggle { display: block; }
            .hero-content h1 { font-size: 2.2rem; }
            .hero-stats { gap: 25px; }
            .stat-item .number { font-size: 1.5rem; }
            section { padding: 60px 5%; }
        }

        /* ===== ANIMATIONS ON SCROLL ===== */
        .fade-in { opacity: 0; transform: translateY(30px); transition: all 0.6s ease; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

    <!-- NAVIGATION -->
    <nav id="navbar">
        <a href="#home" class="logo"><i class="fas fa-bolt"></i> PulsaKu</a>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#services">Layanan</a></li>
            <li><a href="#pricing">Harga</a></li>
            <li><a href="#testimonials">Testimoni</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        <a href="https://wa.me/628123456789" class="nav-cta" target="_blank">
            <i class="fab fa-whatsapp"></i> Chat Sekarang
        </a>
        <div class="mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home">
        <div class="hero-content">
            <h1>🚀 Pulsa & Data Murah, Proses Detik!</h1>
            <p>Solusi lengkap untuk kebutuhan pulsa, paket data, token PLN, dan top-up game. Cepat, aman, dan terpercaya 24/7.</p>
            <div class="hero-buttons">
                <a href="#pricing" class="btn-primary"><i class="fas fa-tag"></i> Lihat Harga</a>
                <a href="https://wa.me/628123456789" class="btn-outline" target="_blank"><i class="fab fa-whatsapp"></i> Order via WA</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="number">10K+</span>
                    <span class="label">Pelanggan</span>
                </div>
                <div class="stat-item">
                    <span class="number">24/7</span>
                    <span class="label">Layanan</span>
                </div>
                <div class="stat-item">
                    <span class="number">&lt;1 Menit</span>
                    <span class="label">Proses</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section id="services">
        <div class="section-header fade-in">
            <h2>Layanan Kami</h2>
            <div class="divider"></div>
            <p>Semua kebutuhan digital Anda dalam satu tempat</p>
        </div>
        <div class="services-grid">
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Pulsa All Operator</h3>
                <p>Telkomsel, XL, Indosat, Tri, Smartfren. Harga grosir, proses instan.</p>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-wifi"></i></div>
                <h3>Paket Data</h3>
                <p>Paket harian, mingguan, bulanan. Kuota besar, harga hemat.</p>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-bolt"></i></div>
                <h3>Token PLN</h3>
                <p>Token listrik prabayar semua daya. Masuk langsung, tanpa antre.</p>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-gamepad"></i></div>
                <h3>Top-Up Game</h3>
                <p>Mobile Legends, Free Fire, PUBG, Genshin Impact & lainnya.</p>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-wallet"></i></div>
                <h3>E-Money</h3>
                <p>Top-up GoPay, OVO, DANA, ShopeePay, LinkAja dengan mudah.</p>
            </div>
            <div class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-headset"></i></div>
                <h3>Support 24/7</h3>
                <p>Tim kami siap membantu kapan saja via WhatsApp atau Telegram.</p>
            </div>
        </div>
    </section>

    <!-- PRICING SECTION -->
    <section id="pricing">
        <div class="section-header fade-in">
            <h2>Daftar Harga</h2>
            <div class="divider"></div>
            <p>Harga kompetitif, update real-time. Klik untuk order!</p>
        </div>
        
        <div class="pricing-tabs">
            <button class="tab-btn active" data-target="telkomsel">Telkomsel</button>
            <button class="tab-btn" data-target="xl">XL/Axiata</button>
            <button class="tab-btn" data-target="indosat">Indosat</button>
            <button class="tab-btn" data-target="pln">Token PLN</button>
        </div>

        <div class="pricing-grid" id="pricingGrid">
            <!-- Telkomsel -->
            <div class="price-card featured" data-operator="telkomsel">
                <div class="price-header">
                    <div class="operator">📱</div>
                    <h3>Telkomsel</h3>
                    <p class="desc">Jaringan terluas di Indonesia</p>
                </div>
                <ul class="price-list">
                    <li><span>5.000</span><span class="price">Rp 5.800</span></li>
                    <li><span>10.000</span><span class="price">Rp 10.900</span></li>
                    <li><span>20.000</span><span class="price">Rp 20.500</span></li>
                    <li><span>50.000</span><span class="price">Rp 50.200</span></li>
                    <li><span>100.000</span><span class="price">Rp 99.500</span></li>
                </ul>
                <a href="https://wa.me/628123456789?text=Halo%20admin%2C%20saya%20mau%20beli%20pulsa%20Telkomsel" class="buy-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> Order Sekarang
                </a>
            </div>
            <div class="price-card" data-operator="telkomsel">
                <div class="price-header">
                    <div class="operator">📦</div>
                    <h3>Paket Data Telkomsel</h3>
                    <p class="desc">Kuota besar, harga hemat</p>
                </div>
                <ul class="price-list">
                    <li><span>1 GB / 7 Hari</span><span class="price">Rp 12.000</span></li>
                    <li><span>3 GB / 30 Hari</span><span class="price">Rp 32.000</span></li>
                    <li><span>8 GB / 30 Hari</span><span class="price">Rp 65.000</span></li>
                    <li><span>15 GB / 30 Hari</span><span class="price">Rp 95.000</span></li>
                    <li><span>25 GB / 30 Hari</span><span class="price">Rp 135.000</span></li>
                </ul>
                <a href="https://wa.me/628123456789?text=Halo%20admin%2C%20saya%20mau%20beli%20paket%20data%20Telkomsel" class="buy-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> Order Sekarang
                </a>
            </div>

            <!-- XL (hidden by default) -->
            <div class="price-card" data-operator="xl" style="display:none;">
                <div class="price-header">
                    <div class="operator">📱</div>
                    <h3>XL / Axiata</h3>
                    <p class="desc">Kuota unlimited, harga bersahabat</p>
                </div>
                <ul class="price-list">
                    <li><span>5.000</span><span class="price">Rp 5.700</span></li>
                    <li><span>10.000</span><span class="price">Rp 10.800</span></li>
                    <li><span>25.000</span><span class="price">Rp 25.300</span></li>
                    <li><span>50.000</span><span class="price">Rp 50.100</span></li>
                    <li><span>100.000</span><span class="price">Rp 99.000</span></li>
                </ul>
                <a href="https://wa.me/628123456789?text=Halo%20admin%2C%20saya%20mau%20beli%20pulsa%20XL" class="buy-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> Order Sekarang
                </a>
            </div>

            <!-- Indosat (hidden by default) -->
            <div class="price-card" data-operator="indosat" style="display:none;">
                <div class="price-header">
                    <div class="operator">📱</div>
                    <h3>Indosat Ooredoo</h3>
                    <p class="desc">Internet kencang, harga pas</p>
                </div>
                <ul class="price-list">
                    <li><span>5.000</span><span class="price">Rp 5.750</span></li>
                    <li><span>10.000</span><span class="price">Rp 10.850</span></li>
                    <li><span>25.000</span><span class="price">Rp 25.400</span></li>
                    <li><span>50.000</span><span class="price">Rp 50.300</span></li>
                    <li><span>100.000</span><span class="price">Rp 99.200</span></li>
                </ul>
                <a href="https://wa.me/628123456789?text=Halo%20admin%2C%20saya%20mau%20beli%20pulsa%20Indosat" class="buy-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> Order Sekarang
                </a>
            </div>

            <!-- PLN (hidden by default) -->
            <div class="price-card" data-operator="pln" style="display:none;">
                <div class="price-header">
                    <div class="operator">⚡</div>
                    <h3>Token PLN</h3>
                    <p class="desc">Semua daya, proses instan</p>
                </div>
                <ul class="price-list">
                    <li><span>20.000</span><span class="price">Rp 20.500</span></li>
                    <li><span>50.000</span><span class="price">Rp 50.500</span></li>
                    <li><span>100.000</span><span class="price">Rp 100.500</span></li>
                    <li><span>200.000</span><span class="price">Rp 200.500</span></li>
                    <li><span>500.000</span><span class="price">Rp 500.500</span></li>
                </ul>
                <a href="https://wa.me/628123456789?text=Halo%20admin%2C%20saya%20mau%20beli%20token%20PLN" class="buy-btn" target="_blank">
                    <i class="fab fa-whatsapp"></i> Order Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section id="testimonials">
        <div class="section-header fade-in">
            <h2>Kata Pelanggan</h2>
            <div class="divider"></div>
            <p>Pengalaman nyata dari ribuan pelanggan setia kami</p>
        </div>
        
        <div class="testimonial-slider fade-in">
            <div class="testimonial-card" id="testimonialCard">
                <div class="avatar">A</div>
                <p class="quote" id="testimonialQuote">"Prosesnya cepet banget! Baru kirim pesan, 30 detik pulsa udah masuk. Recommended banget buat yang butuh pulsa darurat!"</p>
                <p class="name" id="testimonialName">Andi Pratama</p>
                <p class="role" id="testimonialRole">Pelanggan sejak 2024</p>
            </div>
            <div class="testimonial-nav">
                <button id="prevTesti"><i class="fas fa-chevron-left"></i></button>
                <button id="nextTesti"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact">
        <div class="section-header fade-in">
            <h2>Hubungi Kami</h2>
            <div class="divider"></div>
            <p>Siap membantu 24 jam non-stop. Pilih cara yang paling nyaman untuk Anda!</p>
        </div>
        
        <div class="contact-wrapper">
            <div class="contact-info fade-in">
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <div class="text">
                        <h4>WhatsApp</h4>
                        <a href="https://wa.me/628123456789" target="_blank">+62 812-3456-789</a>
                        <p style="font-size:0.85rem;opacity:0.8;">Respon < 1 menit</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fab fa-telegram-plane"></i>
                    <div class="text">
                        <h4>Telegram</h4>
                        <a href="https://t.me/" target="_blank">@PulsaKu_Admin</a>
                        <p style="font-size:0.85rem;opacity:0.8;">Backup channel</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div class="text">
                        <h4>Jam Operasional</h4>
                        <p>Setiap Hari, 24 Jam Non-Stop</p>
                        <p style="font-size:0.85rem;opacity:0.8;">Termasuk hari libur</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-shield-alt"></i>
                    <div class="text">
                        <h4>Keamanan</h4>
                        <p>Transaksi terenkripsi & data pribadi aman</p>
                    </div>
                </div>
                
                <div class="social-links">
                    <a href="https://wa.me/628123456789" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://t.me/" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                </div>
            </div>
            
            <form class="contact-form fade-in" action="https://wa.me/628123456789" method="get" target="_blank">
                <input type="text" name="text" placeholder="👤 Nama Anda" required>
                <input type="text" name="text" placeholder="📱 Nomor HP / Tujuan Pulsa" required>
                <textarea name="text" placeholder="💬 Pesan / Detail Order (contoh: Pulsa Telkomsel 25rb)" required></textarea>
                <button type="submit"><i class="fab fa-whatsapp"></i> Kirim via WhatsApp</button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <span class="footer-logo"><i class="fas fa-bolt"></i> PulsaKu</span>
        <p>Solusi pulsa & digital terpercaya sejak 2024</p>
        <div class="footer-links">
            <a href="#services">Layanan</a>
            <a href="#pricing">Harga</a>
            <a href="#testimonials">Testimoni</a>
            <a href="#contact">Kontak</a>
            <a href="/login">Login Admin</a>
        </div>
        <p class="copyright">© 2024 PulsaKu. All rights reserved. | Dibuat dengan ❤️ untuk Indonesia</p>
    </footer>

    <script>
        // ===== NAVBAR SCROLL EFFECT =====
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if(window.scrollY > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        // ===== MOBILE MENU TOGGLE =====
        const mobileToggle = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileToggle.innerHTML = navLinks.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });

        // ===== PRICING TABS =====
        const tabBtns = document.querySelectorAll('.tab-btn');
        const priceCards = document.querySelectorAll('.price-card');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active tab
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Show/hide cards
                const target = btn.dataset.target;
                priceCards.forEach(card => {
                    card.style.display = card.dataset.operator === target ? 'block' : 'none';
                });
            });
        });

        // ===== TESTIMONIAL SLIDER =====
        const testimonials = [
            { quote: "Prosesnya cepet banget! Baru kirim pesan, 30 detik pulsa udah masuk. Recommended banget!", name: "Andi Pratama", role: "Pelanggan sejak 2024", avatar: "A" },
            { quote: "Harga paling murah se-Instagram! Adminnya ramah dan fast response. Sudah langganan 6 bulan.", name: "Siti Rahayu", role: "Reseller Pulsa", avatar: "S" },
            { quote: "Token PLN darurat jam 2 pagi, masih dilayani. Bener-bener 24/7. Thank you PulsaKu!", name: "Budi Santoso", role: "Pelanggan VIP", avatar: "B" },
            { quote: "Top-up ML gampang, langsung masuk diamond-nya. Anak-anak jadi happy! 👍", name: "Ibu Dewi", role: "Ibu Rumah Tangga", avatar: "D" }
        ];
        
        let currentTesti = 0;
        const quoteEl = document.getElementById('testimonialQuote');
        const nameEl = document.getElementById('testimonialName');
        const roleEl = document.getElementById('testimonialRole');
        const avatarEl = document.querySelector('#testimonialCard .avatar');
        
        function updateTestimonial(index) {
            const t = testimonials[index];
            quoteEl.textContent = `"${t.quote}"`;
            nameEl.textContent = t.name;
            roleEl.textContent = t.role;
            avatarEl.textContent = t.avatar;
        }
        
        document.getElementById('prevTesti').addEventListener('click', () => {
            currentTesti = (currentTesti - 1 + testimonials.length) % testimonials.length;
            updateTestimonial(currentTesti);
        });
        
        document.getElementById('nextTesti').addEventListener('click', () => {
            currentTesti = (currentTesti + 1) % testimonials.length;
            updateTestimonial(currentTesti);
        });

        // ===== ANIMATION ON SCROLL =====
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        
        fadeElements.forEach(el => observer.observe(el));

        // ===== SMOOTH SCROLL FOR ANCHOR LINKS =====
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // ===== AUTO-FOCUS CHAT INPUT (if needed) =====
        document.addEventListener('DOMContentLoaded', function() {
            // Trigger initial animation
            setTimeout(() => {
                document.querySelector('.hero-content').style.animation = 'slideUp 0.8s ease-out';
            }, 100);
        });
    </script>
</body>
</html>