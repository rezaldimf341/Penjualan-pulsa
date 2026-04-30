<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="PulsaKu - Solusi pulsa, paket data, token PLN murah dan terpercaya 24/7">
    <meta name="theme-color" content="#4361ee">
    <title>📱 PulsaKu - Solusi Pulsa & Data Terpercaya</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #4361ee; --primary-dark: #3a56d4; --secondary: #3f37c9; --accent: #4cc9f0;
            --success: #4ade80; --warning: #f59e0b; --danger: #ef4444;
            --dark: #1e293b; --dark-light: #334155; --light: #f8fafc; --gray: #64748b; --gray-light: #e2e8f0;
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-hover: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08); --shadow: 0 10px 40px rgba(0,0,0,0.15); --shadow-lg: 0 25px 80px rgba(0,0,0,0.25);
            --radius-sm: 8px; --radius: 12px; --radius-lg: 20px; --radius-xl: 24px;
            --font-base: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            --touch-min: 44px;
            /* === IMPROVED FLUID TYPOGRAPHY === */
            --text-xs:   clamp(0.75rem,  0.7rem  + 0.25vw, 0.875rem);
            --text-sm:   clamp(0.875rem, 0.82rem + 0.28vw, 1rem);
            --text-base: clamp(0.9rem,   0.85rem + 0.3vw,  1rem);
            --text-lg:   clamp(1rem,     0.92rem + 0.5vw,  1.2rem);
            --text-xl:   clamp(1.35rem,  1.1rem  + 1.3vw,  1.85rem);
            --text-2xl:  clamp(1.75rem,  1.3rem  + 2.2vw,  2.6rem);
            --text-3xl:  clamp(2.2rem,   1.7rem  + 3vw,    3.6rem);
            /* === SPACING SCALE === */
            --space-xs: clamp(8px,  1.5vw, 12px);
            --space-sm: clamp(12px, 2vw,   16px);
            --space-md: clamp(16px, 3vw,   24px);
            --space-lg: clamp(24px, 4vw,   40px);
            --space-xl: clamp(40px, 6vw,   70px);
            --space-2xl: clamp(50px, 8vw,  80px);
            /* === SAFE AREA (notch/home bar) === */
            --safe-left:   env(safe-area-inset-left,  0px);
            --safe-right:  env(safe-area-inset-right, 0px);
            --safe-bottom: env(safe-area-inset-bottom,0px);
        }
        html { scroll-behavior: smooth; scroll-padding-top: 66px; -webkit-text-size-adjust: 100%; }
        body { font-family: var(--font-base); background: var(--light); color: var(--dark); line-height: 1.6; font-size: var(--text-base); overflow-x: hidden; -webkit-tap-highlight-color: transparent; }
        
        /* ===== CONTAINER — padded + safe area aware ===== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding-left:  max(5%, calc(var(--safe-left)  + 16px));
            padding-right: max(5%, calc(var(--safe-right) + 16px));
        }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        
        /* ===== NAVIGATION ===== */
        nav {
            position: fixed; top: 0; width: 100%;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            padding: 10px max(5%, calc(var(--safe-left) + 16px));
            display: flex; justify-content: space-between; align-items: center;
            z-index: 1000; box-shadow: var(--shadow-sm); transition: all 0.3s ease;
            /* prevents layout jump when nav-links open */
            min-height: 60px;
        }
        nav.scrolled { padding-top: 7px; padding-bottom: 7px; background: rgba(255,255,255,0.99); box-shadow: var(--shadow); }

        /* Logo */
        .logo { font-size: clamp(1.15rem, 1rem + 0.7vw, 1.4rem); font-weight: 700; background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; display: flex; align-items: center; gap: 6px; text-decoration: none; min-height: var(--touch-min); flex-shrink: 0; }

        /* Desktop nav links */
        .nav-links { display: flex; gap: clamp(8px, 1.5vw, 18px); list-style: none; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--dark); font-weight: 500; font-size: clamp(0.8rem, 0.75rem + 0.25vw, 0.92rem); padding: 8px 2px; position: relative; min-height: var(--touch-min); display: flex; align-items: center; transition: color 0.3s; white-space: nowrap; }
        .nav-links a::after { content: ''; position: absolute; bottom: 4px; left: 50%; width: 0; height: 2px; background: var(--gradient); transition: width 0.3s, left 0.3s; transform: translateX(-50%); }
        .nav-links a:hover, .nav-links a:focus { color: var(--primary); outline: none; }
        .nav-links a:hover::after, .nav-links a:focus::after { width: 80%; }

        /* CTA button */
        .nav-cta { padding: 9px 18px; background: var(--gradient); color: white; border: none; border-radius: 50px; font-weight: 600; font-size: clamp(0.8rem, 0.75rem + 0.25vw, 0.9rem); cursor: pointer; transition: all 0.3s; text-decoration: none; min-height: var(--touch-min); display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; flex-shrink: 0; }
        .nav-cta:hover, .nav-cta:focus { background: var(--gradient-hover); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(67,97,238,0.4); outline: none; }
        .nav-cta.pending { background: #fef3c7; color: #92400e; }

        /* Hamburger */
        .mobile-toggle { display: none; font-size: 1.4rem; cursor: pointer; background: none; border: none; color: var(--dark); min-width: var(--touch-min); min-height: var(--touch-min); border-radius: var(--radius-sm); transition: background 0.2s; flex-shrink: 0; }
        .mobile-toggle:hover, .mobile-toggle:focus { background: var(--gray-light); outline: none; }

        /* ===== HERO ===== */
        #home { min-height: 100vh; min-height: 100dvh; background: var(--gradient); display: flex; align-items: center; justify-content: center; padding: clamp(90px,14vw,130px) max(4%, 16px) clamp(60px,10vw,90px); position: relative; overflow: hidden; }
        #home::before { content: ''; position: absolute; width: min(500px, 80vw); height: min(500px, 80vw); background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); border-radius: 50%; top: -20%; right: -10%; animation: float 8s ease-in-out infinite; pointer-events: none; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-15px)} }
        .hero-content { text-align: center; color: white; max-width: min(700px, 100%); animation: slideUp 0.8s ease-out; position: relative; z-index: 1; }
        @keyframes slideUp { from{opacity:0;transform:translateY(25px)} to{opacity:1;transform:translateY(0)} }
        .hero-content h1 { font-size: var(--text-2xl); font-weight: 700; margin-bottom: var(--space-sm); line-height: 1.2; }
        .hero-content p { font-size: var(--text-lg); opacity: 0.95; margin-bottom: var(--space-md); }
        .hero-buttons { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: var(--space-lg); }
        .btn { padding: clamp(10px,2vw,13px) clamp(18px,4vw,26px); border-radius: 50px; font-weight: 600; font-size: clamp(0.85rem,0.8rem + 0.3vw,0.97rem); cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s; min-height: var(--touch-min); border: none; }
        .btn-primary { background: white; color: var(--primary); }
        .btn-primary:hover, .btn-primary:focus { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.2); outline: none; }
        .btn-outline { background: transparent; color: white; border: 2px solid white; }
        .btn-outline:hover, .btn-outline:focus { background: white; color: var(--primary); outline: none; }

        /* Hero stats — always 3 cols, shrinks gracefully */
        .hero-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(8px,2vw,20px); margin-top: var(--space-md); }
        .stat-item { text-align: center; padding: clamp(10px,2.5vw,16px) clamp(6px,1.5vw,12px); background: rgba(255,255,255,0.12); border-radius: var(--radius); backdrop-filter: blur(4px); }
        .stat-item .number { font-size: clamp(1.1rem,1rem + 1.2vw,1.75rem); font-weight: 700; display: block; line-height: 1.2; }
        .stat-item .label { font-size: clamp(0.7rem,0.65rem + 0.3vw,0.85rem); opacity: 0.9; display: block; margin-top: 3px; }

        /* ===== SECTIONS ===== */
        section { padding: var(--space-2xl) 0; }
        section > .container { padding-left: max(5%, calc(var(--safe-left) + 16px)); padding-right: max(5%, calc(var(--safe-right) + 16px)); }
        .section-header { text-align: center; margin-bottom: var(--space-lg); max-width: 600px; margin-left: auto; margin-right: auto; padding: 0 var(--space-sm); }
        .section-header h2 { font-size: var(--text-xl); font-weight: 700; color: var(--dark); margin-bottom: 10px; line-height: 1.3; }
        .section-header p { color: var(--gray); font-size: var(--text-base); }
        .section-header .divider { width: 50px; height: 4px; background: var(--gradient); border-radius: 2px; margin: 12px auto; }

        /* ===== SERVICES ===== */
        #services { background: white; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: var(--space-md); }
        .service-card { background: var(--light); border-radius: var(--radius-lg); padding: clamp(18px,4vw,30px); text-align: center; transition: all 0.3s; border: 2px solid transparent; }
        .service-card:hover, .service-card:focus-within { transform: translateY(-6px); border-color: var(--primary); box-shadow: var(--shadow); }
        .service-icon { width: clamp(56px,10vw,70px); height: clamp(56px,10vw,70px); border-radius: 50%; background: var(--gradient); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: clamp(1.3rem,2.5vw,1.8rem); color: white; flex-shrink: 0; }
        .service-card h3 { font-size: clamp(1rem,1.8vw,1.25rem); margin-bottom: 8px; line-height: 1.3; }
        .service-card p { color: var(--gray); font-size: var(--text-sm); line-height: 1.55; }

        /* ===== PORTFOLIO ===== */
        #portfolio { background: white; }
        .portfolio-card { background: var(--light); border-radius: var(--radius-lg); overflow: hidden; transition: all 0.3s; border: 2px solid transparent; display: flex; flex-direction: column; }
        .portfolio-card:hover { transform: translateY(-6px); border-color: var(--primary); box-shadow: var(--shadow); }
        .portfolio-card img, .portfolio-card .placeholder { width: 100%; aspect-ratio: 16/9; object-fit: cover; }
        .portfolio-card .placeholder { background: var(--gradient); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 0; }
        .portfolio-card .content { padding: clamp(14px,3vw,20px); text-align: left; flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .portfolio-card .content h3 { font-size: clamp(1rem,1.8vw,1.1rem); line-height: 1.3; }
        .portfolio-card .content p { color: var(--gray); font-size: var(--text-sm); line-height: 1.4; flex: 1; }
        .portfolio-card .price { font-weight: 700; color: var(--primary); font-size: clamp(1rem,1.8vw,1.1rem); }
        .portfolio-card .order-btn { padding: 8px 14px; font-size: var(--text-xs); }

        /* ===== PRICING ===== */
        #pricing { background: var(--light); }

        /* Tabs — horizontal scroll on mobile, centered on desktop */
        .pricing-tabs { display: flex; justify-content: flex-start; gap: 8px; margin-bottom: var(--space-md); overflow-x: auto; padding: 4px var(--space-sm) 8px; -webkit-overflow-scrolling: touch; scrollbar-width: none; scroll-snap-type: x mandatory; }
        .pricing-tabs::-webkit-scrollbar { display: none; }
        /* On wide screens center the tabs */
        @media (min-width: 600px) { .pricing-tabs { justify-content: center; flex-wrap: wrap; overflow-x: visible; scroll-snap-type: none; } }
        .tab-btn { padding: clamp(8px,1.5vw,11px) clamp(14px,2.5vw,20px); border: 2px solid var(--primary); background: white; border-radius: 50px; font-weight: 500; font-size: clamp(0.8rem,1.4vw,0.9rem); cursor: pointer; transition: all 0.3s; white-space: nowrap; min-height: var(--touch-min); scroll-snap-align: start; flex-shrink: 0; }
        .tab-btn.active, .tab-btn:hover, .tab-btn:focus { background: var(--gradient); color: white; border-color: transparent; outline: none; }

        .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: var(--space-md); max-width: 1100px; margin: 0 auto; }
        .price-card { background: white; border-radius: var(--radius-lg); padding: clamp(18px,4vw,30px); box-shadow: var(--shadow); position: relative; border: 2px solid transparent; transition: all 0.3s; }
        .price-card:hover, .price-card:focus-within { border-color: var(--primary); transform: translateY(-4px); }
        .price-card.featured { border-color: var(--warning); }
        .price-card.featured::before { content: '🔥 Populer'; position: absolute; top: -10px; right: 15px; background: var(--warning); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .price-header { text-align: center; padding-bottom: 14px; border-bottom: 1px solid var(--gray-light); margin-bottom: 14px; }
        .price-header .operator { font-size: clamp(1.5rem,4vw,2rem); margin-bottom: 6px; }
        .price-header h3 { font-size: clamp(1rem,2vw,1.2rem); font-weight: 600; margin-bottom: 4px; }
        .price-header .desc { color: var(--gray); font-size: var(--text-xs); }
        .price-list { list-style: none; margin-bottom: 18px; }
        .price-list li { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-bottom: 1px dashed var(--gray-light); font-size: var(--text-sm); gap: 8px; }
        .price-list li:last-child { border-bottom: none; }
        .price-list .price { font-weight: 600; color: var(--primary); flex-shrink: 0; }
        .buy-btn { width: 100%; padding: clamp(10px,2vw,13px); background: var(--gradient); color: white; border: none; border-radius: var(--radius); font-weight: 600; font-size: var(--text-sm); cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 6px; min-height: var(--touch-min); }
        .buy-btn:hover, .buy-btn:focus { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(67,97,238,0.3); outline: none; }

        /* ===== TESTIMONIALS ===== */
        #testimonials { background: white; }
        .testimonial-slider { max-width: min(700px, 100%); margin: 0 auto; }
        .testimonial-card { background: var(--light); border-radius: var(--radius-lg); padding: clamp(20px,5vw,38px); text-align: center; box-shadow: var(--shadow); }
        .testimonial-card .avatar { width: clamp(56px,10vw,70px); height: clamp(56px,10vw,70px); border-radius: 50%; background: var(--gradient); margin: 0 auto 14px; display: flex; align-items: center; justify-content: center; color: white; font-size: clamp(1.1rem,2.5vw,1.5rem); font-weight: 600; flex-shrink: 0; }
        .testimonial-card .quote { font-size: clamp(0.95rem,1.8vw,1.1rem); font-style: italic; margin-bottom: 14px; color: var(--dark); line-height: 1.55; }
        .testimonial-card .name { font-weight: 600; color: var(--primary); font-size: var(--text-base); }
        .testimonial-card .role { color: var(--gray); font-size: var(--text-xs); }
        .testimonial-nav { display: flex; justify-content: center; gap: 12px; margin-top: 18px; }
        .testimonial-nav button { width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--primary); background: white; color: var(--primary); font-size: 1.1rem; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
        .testimonial-nav button:hover, .testimonial-nav button:focus { background: var(--primary); color: white; outline: none; }

        /* ===== CONTACT ===== */
        #contact { background: var(--gradient); color: white; }
        #contact .section-header h2, #contact .section-header p { color: white; }
        .contact-wrapper { display: grid; grid-template-columns: 1fr; gap: var(--space-lg); max-width: 900px; margin: 0 auto; }
        @media (min-width: 1024px) { .contact-wrapper { grid-template-columns: 1fr 1fr; } }
        .contact-info { display: flex; flex-direction: column; gap: 14px; }
        .contact-item { display: flex; align-items: flex-start; gap: 12px; }
        .contact-item i { width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
        .contact-item .text h4 { font-weight: 600; margin-bottom: 2px; font-size: var(--text-base); }
        .contact-item .text p, .contact-item .text a { color: rgba(255,255,255,0.93); text-decoration: none; font-size: var(--text-sm); }
        .contact-item .text a:hover { text-decoration: underline; }
        .social-links { display: flex; gap: 10px; margin-top: 8px; flex-wrap: wrap; }
        .social-links a { width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem; transition: all 0.3s; }
        .social-links a:hover, .social-links a:focus { background: white; color: var(--primary); transform: translateY(-3px); outline: none; }
        .contact-form { background: white; border-radius: var(--radius-lg); padding: clamp(18px,4vw,30px); color: var(--dark); }
        .contact-form input, .contact-form textarea { width: 100%; padding: clamp(10px,1.8vw,13px) 14px; margin-bottom: 10px; border: 2px solid var(--gray-light); border-radius: var(--radius); font-family: inherit; font-size: var(--text-base); transition: border-color 0.3s; min-height: var(--touch-min); }
        .contact-form input:focus, .contact-form textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67,97,238,0.1); }
        .contact-form textarea { min-height: 100px; resize: vertical; }
        .contact-form button { width: 100%; padding: clamp(12px,2vw,15px); background: var(--gradient); color: white; border: none; border-radius: var(--radius); font-weight: 600; font-size: var(--text-base); cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; min-height: var(--touch-min); }
        .contact-form button:hover, .contact-form button:focus { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); outline: none; }

        /* ===== FOOTER ===== */
        footer { background: var(--dark); color: rgba(255,255,255,0.85); padding: clamp(28px,5vw,44px) max(5%,16px) max(calc(20px + var(--safe-bottom)),20px); text-align: center; }
        footer .footer-logo { font-size: clamp(1.1rem,2vw,1.3rem); font-weight: 700; color: white; margin-bottom: 10px; display: block; }
        footer p { margin-bottom: 14px; font-size: var(--text-sm); }
        footer .footer-links { display: flex; justify-content: center; gap: clamp(12px,2.5vw,22px); margin-bottom: 18px; flex-wrap: wrap; }
        footer .footer-links a { color: rgba(255,255,255,0.85); text-decoration: none; transition: color 0.3s; font-size: var(--text-sm); padding: 4px 0; min-height: var(--touch-min); display: inline-flex; align-items: center; }
        footer .footer-links a:hover, footer .footer-links a:focus { color: var(--accent); outline: none; }
        footer .copyright { padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.1); font-size: var(--text-xs); }

        /* ===== MOBILE BREAKPOINTS ===== */

        /* Small phones: ≤ 380px */
        @media (max-width: 380px) {
            .hero-content h1 { font-size: 1.55rem; }
            .hero-buttons .btn { width: 100%; max-width: 100%; justify-content: center; }
            .hero-stats { gap: 6px; }
            .stat-item { padding: 10px 4px; }
            .stat-item .number { font-size: 1rem; }
            .stat-item .label { font-size: 0.65rem; }
        }

        /* Phones: ≤ 767px */
        @media (max-width: 767px) {
            /* Show hamburger, hide nav links by default */
            .mobile-toggle { display: flex; align-items: center; justify-content: center; }
            .nav-links {
                position: fixed; top: 60px; left: 0; right: 0;
                background: rgba(255,255,255,0.98);
                backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
                flex-direction: column; padding: 12px 20px 16px;
                gap: 4px; box-shadow: var(--shadow-lg);
                transform: translateY(-120%); opacity: 0; pointer-events: none;
                transition: transform 0.3s ease, opacity 0.2s ease;
                border-radius: 0 0 var(--radius-lg) var(--radius-lg);
                /* respect notch */
                padding-left: max(20px, calc(var(--safe-left) + 16px));
                padding-right: max(20px, calc(var(--safe-right) + 16px));
            }
            .nav-links.active { transform: translateY(0); opacity: 1; pointer-events: auto; }
            .nav-links a { padding: 11px 10px; font-size: 1rem; justify-content: center; border-radius: var(--radius-sm); }
            .nav-links a:hover, .nav-links a:active { background: var(--gray-light); }
            .nav-links a::after { display: none; }

            .hero-buttons { flex-direction: column; align-items: center; }
            .hero-buttons .btn { width: 100%; max-width: 280px; justify-content: center; }

            .services-grid { grid-template-columns: 1fr 1fr; }
            .pricing-grid { grid-template-columns: 1fr; }
            .contact-wrapper { grid-template-columns: 1fr; }

            section { padding: clamp(36px,8vw,56px) 0; }
        }

        /* Very narrow: single column services */
        @media (max-width: 420px) {
            .services-grid { grid-template-columns: 1fr; }
        }

        /* Tablets: 768–1023px */
        @media (min-width: 768px) and (max-width: 1023px) {
            .services-grid { grid-template-columns: repeat(3, 1fr); }
            .pricing-grid { grid-template-columns: repeat(2, 1fr); }
            .contact-wrapper { grid-template-columns: 1fr; }
        }

        /* ===== DARK MODE ===== */
        @media (prefers-color-scheme: dark) {
            :root { --light: #1e293b; --dark: #f1f5f9; --gray-light: #334155; --gray: #94a3b8; }
            body { background: #0f172a; color: #f1f5f9; }
            nav, .nav-links { background: rgba(15,23,42,0.97); }
            nav.scrolled { background: rgba(15,23,42,0.99); }
            #services, #testimonials, #portfolio { background: #0f172a; }
            .service-card, .portfolio-card, .testimonial-card { background: #1e293b; }
            .price-card, .contact-form { background: #1e293b; color: #f1f5f9; }
            .price-card { box-shadow: none; border-color: #334155; }
            .contact-form input, .contact-form textarea { background: #0f172a; color: #f1f5f9; border-color: #334155; }
            .tab-btn { background: #1e293b; color: #f1f5f9; }
            footer { background: #020617; }
            .nav-links a { color: #f1f5f9; }
            .section-header h2 { color: #f1f5f9; }
        }

        /* ===== REDUCED MOTION ===== */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; scroll-behavior: auto !important; }
        }

        /* ===== SCROLL ANIMATIONS ===== */
        .fade-in { opacity: 0; transform: translateY(18px); transition: opacity 0.5s ease, transform 0.5s ease; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* ===== FOCUS VISIBLE ===== */
        :focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }
    </style>
</head>
<body>

    <!-- NAVIGATION -->
    <nav id="navbar">
        <a href="#home" class="logo" aria-label="PulsaKu Beranda"><i class="fas fa-bolt" aria-hidden="true"></i> PulsaKu</a>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu" aria-expanded="false"><i class="fas fa-bars" aria-hidden="true"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#services">Layanan</a></li>
            <li><a href="#portfolio">Portofolio</a></li>
            <li><a href="#pricing">Harga</a></li>
            <li><a href="#testimonials">Testimoni</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        <a href="#" class="nav-cta">
            <i class="fas fa-sign-in-alt" aria-hidden="true"></i> Login
        </a>
    </nav>

    <!-- HERO -->
    <section id="home" aria-labelledby="home-title">
        <div class="hero-content">
            <h1 id="home-title">🚀 Pulsa & Data Murah, Proses Detik!</h1>
            <p>Solusi lengkap untuk kebutuhan pulsa, paket data, token PLN, dan top-up game. Cepat, aman, dan terpercaya 24/7.</p>
            <div class="hero-buttons">
                <a href="#pricing" class="btn btn-primary"><i class="fas fa-tag" aria-hidden="true"></i> Lihat Harga</a>
                <a href="#" class="btn btn-outline"><i class="fas fa-user-plus" aria-hidden="true"></i> Daftar Sekarang</a>
            </div>
            <div class="hero-stats" role="list">
                <div class="stat-item" role="listitem"><span class="number">10K+</span><span class="label">Pelanggan</span></div>
                <div class="stat-item" role="listitem"><span class="number">24/7</span><span class="label">Layanan</span></div>
                <div class="stat-item" role="listitem"><span class="number">&lt;1 Menit</span><span class="label">Proses</span></div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" aria-labelledby="services-title">
        <div class="container">
            <div class="section-header fade-in">
                <h2 id="services-title">Layanan Kami</h2>
                <div class="divider" aria-hidden="true"></div>
                <p>Semua kebutuhan digital Anda dalam satu tempat</p>
            </div>
            <div class="services-grid">
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-mobile-alt"></i></div><h3>Pulsa All Operator</h3><p>Telkomsel, XL, Indosat, Tri, Smartfren. Harga grosir, proses instan.</p></article>
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-wifi"></i></div><h3>Paket Data</h3><p>Paket harian, mingguan, bulanan. Kuota besar, harga hemat.</p></article>
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-bolt"></i></div><h3>Token PLN</h3><p>Token listrik prabayar semua daya. Masuk langsung, tanpa antre.</p></article>
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-gamepad"></i></div><h3>Top-Up Game</h3><p>Mobile Legends, Free Fire, PUBG, Genshin Impact & lainnya.</p></article>
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-wallet"></i></div><h3>E-Money</h3><p>Top-up GoPay, OVO, DANA, ShopeePay, LinkAja dengan mudah.</p></article>
                <article class="service-card fade-in"><div class="service-icon" aria-hidden="true"><i class="fas fa-headset"></i></div><h3>Support 24/7</h3><p>Tim kami siap membantu kapan saja via WhatsApp atau Telegram.</p></article>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO (preview with placeholder data) -->
    <section id="portfolio" aria-labelledby="portfolio-title">
        <div class="container">
            <div class="section-header fade-in">
                <h2 id="portfolio-title">🎨 Portofolio Kami</h2>
                <div class="divider" aria-hidden="true"></div>
                <p>Karya dan layanan yang telah kami berikan kepada pelanggan</p>
            </div>
            <div class="services-grid">
                <article class="portfolio-card fade-in">
                    <div class="placeholder">🚀</div>
                    <div class="content">
                        <h3>Layanan Premium 1</h3>
                        <p>Solusi digital terbaik untuk kebutuhan Anda. Proses cepat dan terpercaya.</p>
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                            <span class="price">Mulai Rp 10.000</span>
                            <a href="#" class="btn btn-primary order-btn">Login untuk Order <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <article class="portfolio-card fade-in">
                    <div class="placeholder">🎁</div>
                    <div class="content">
                        <h3>Layanan Premium 2</h3>
                        <p>Solusi digital terbaik untuk kebutuhan Anda. Proses cepat dan terpercaya.</p>
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                            <span class="price">Mulai Rp 15.000</span>
                            <a href="#" class="btn btn-primary order-btn">Login untuk Order <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <article class="portfolio-card fade-in">
                    <div class="placeholder">💎</div>
                    <div class="content">
                        <h3>Layanan Premium 3</h3>
                        <p>Solusi digital terbaik untuk kebutuhan Anda. Proses cepat dan terpercaya.</p>
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                            <span class="price">Mulai Rp 20.000</span>
                            <a href="#" class="btn btn-primary order-btn">Login untuk Order <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="pricing" aria-labelledby="pricing-title">
        <div class="container">
            <div class="section-header fade-in">
                <h2 id="pricing-title">Daftar Harga</h2>
                <div class="divider" aria-hidden="true"></div>
                <p>Harga kompetitif, update real-time. Klik untuk order!</p>
            </div>
            <div class="pricing-tabs" role="tablist" aria-label="Pilih operator">
                <button class="tab-btn active" role="tab" aria-selected="true"  data-target="telkomsel">Telkomsel</button>
                <button class="tab-btn"        role="tab" aria-selected="false" data-target="xl">XL/Axiata</button>
                <button class="tab-btn"        role="tab" aria-selected="false" data-target="indosat">Indosat</button>
                <button class="tab-btn"        role="tab" aria-selected="false" data-target="tri">Tri</button>
            </div>
            <div class="pricing-grid" id="pricingGrid" role="tabpanel">
                <article class="price-card featured" data-operator="telkomsel">
                    <div class="price-header"><div class="operator">📱</div><h3>Telkomsel</h3><p class="desc">Jaringan terluas di Indonesia</p></div>
                    <ul class="price-list">
                        <li><span>5.000</span><span class="price">Rp 5.800</span></li>
                        <li><span>10.000</span><span class="price">Rp 10.900</span></li>
                        <li><span>20.000</span><span class="price">Rp 20.500</span></li>
                        <li><span>50.000</span><span class="price">Rp 51.200</span></li>
                    </ul>
                    <a href="#" class="buy-btn"><i class="fas fa-sign-in-alt"></i> Login untuk Order</a>
                </article>
                <article class="price-card" data-operator="telkomsel">
                    <div class="price-header"><div class="operator">📶</div><h3>Telkomsel Data</h3><p class="desc">Paket internet hemat</p></div>
                    <ul class="price-list">
                        <li><span>1 GB / 7 hari</span><span class="price">Rp 12.000</span></li>
                        <li><span>5 GB / 30 hari</span><span class="price">Rp 45.000</span></li>
                        <li><span>10 GB / 30 hari</span><span class="price">Rp 75.000</span></li>
                    </ul>
                    <a href="#" class="buy-btn"><i class="fas fa-sign-in-alt"></i> Login untuk Order</a>
                </article>
                <article class="price-card" data-operator="xl" style="display:none">
                    <div class="price-header"><div class="operator">📱</div><h3>XL Axiata</h3><p class="desc">Harga terjangkau</p></div>
                    <ul class="price-list">
                        <li><span>5.000</span><span class="price">Rp 5.600</span></li>
                        <li><span>10.000</span><span class="price">Rp 10.700</span></li>
                        <li><span>25.000</span><span class="price">Rp 25.500</span></li>
                    </ul>
                    <a href="#" class="buy-btn"><i class="fas fa-sign-in-alt"></i> Login untuk Order</a>
                </article>
                <article class="price-card" data-operator="indosat" style="display:none">
                    <div class="price-header"><div class="operator">📱</div><h3>Indosat IM3</h3><p class="desc">Freedom internet</p></div>
                    <ul class="price-list">
                        <li><span>5.000</span><span class="price">Rp 5.500</span></li>
                        <li><span>10.000</span><span class="price">Rp 10.600</span></li>
                        <li><span>25.000</span><span class="price">Rp 25.300</span></li>
                    </ul>
                    <a href="#" class="buy-btn"><i class="fas fa-sign-in-alt"></i> Login untuk Order</a>
                </article>
                <article class="price-card" data-operator="tri" style="display:none">
                    <div class="price-header"><div class="operator">📱</div><h3>Tri (3)</h3><p class="desc">Always On</p></div>
                    <ul class="price-list">
                        <li><span>5.000</span><span class="price">Rp 5.400</span></li>
                        <li><span>10.000</span><span class="price">Rp 10.500</span></li>
                        <li><span>25.000</span><span class="price">Rp 25.200</span></li>
                    </ul>
                    <a href="#" class="buy-btn"><i class="fas fa-sign-in-alt"></i> Login untuk Order</a>
                </article>
            </div>
            <div style="text-align:center;margin-top:24px;"><a href="#contact" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);"><i class="fas fa-list"></i> Lihat Semua Harga via WhatsApp</a></div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" aria-labelledby="testimonials-title">
        <div class="container">
            <div class="section-header fade-in">
                <h2 id="testimonials-title">Kata Pelanggan</h2>
                <div class="divider" aria-hidden="true"></div>
                <p>Pengalaman nyata dari ribuan pelanggan setia kami</p>
            </div>
            <div class="testimonial-slider fade-in">
                <article class="testimonial-card" id="testimonialCard" aria-live="polite">
                    <div class="avatar" id="testimonialAvatar" aria-hidden="true">A</div>
                    <blockquote class="quote" id="testimonialQuote">"Proses super cepat! Baru kirim pesanan langsung masuk dalam hitungan detik. Recommended banget!"</blockquote>
                    <footer><p class="name" id="testimonialName">Andi Saputra</p><p class="role" id="testimonialRole">Reseller Pulsa, Makassar</p></footer>
                </article>
                <div class="testimonial-nav">
                    <button id="prevTesti" aria-label="Testimoni sebelumnya"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                    <button id="nextTesti" aria-label="Testimoni berikutnya"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" aria-labelledby="contact-title">
        <div class="container">
            <div class="section-header fade-in">
                <h2 id="contact-title">Hubungi Kami</h2>
                <div class="divider" aria-hidden="true"></div>
                <p>Siap membantu 24 jam non-stop. Pilih cara yang paling nyaman untuk Anda!</p>
            </div>
            <div class="contact-wrapper">
                <div class="contact-info fade-in">
                    <div class="contact-item"><i class="fab fa-whatsapp" aria-hidden="true"></i><div class="text"><h4>WhatsApp</h4><a href="https://wa.me/628123456789" target="_blank" rel="noopener noreferrer">+62 812-3456-789</a><p style="font-size:0.85rem;opacity:0.9;">Respon &lt; 1 menit</p></div></div>
                    <div class="contact-item"><i class="fab fa-telegram-plane" aria-hidden="true"></i><div class="text"><h4>Telegram</h4><a href="https://t.me/" target="_blank" rel="noopener noreferrer">@PulsaKu_Admin</a><p style="font-size:0.85rem;opacity:0.9;">Backup channel</p></div></div>
                    <div class="contact-item"><i class="fas fa-clock" aria-hidden="true"></i><div class="text"><h4>Jam Operasional</h4><p>Setiap Hari, 24 Jam Non-Stop</p><p style="font-size:0.85rem;opacity:0.9;">Termasuk hari libur</p></div></div>
                    <div class="contact-item"><i class="fas fa-shield-alt" aria-hidden="true"></i><div class="text"><h4>Keamanan</h4><p>Transaksi terenkripsi & data pribadi aman</p></div></div>
                    <div class="social-links" aria-label="Ikuti kami di media sosial">
                        <a href="https://wa.me/628123456789" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
                        <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        <a href="https://instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        <a href="https://t.me/" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><i class="fab fa-telegram-plane" aria-hidden="true"></i></a>
                    </div>
                </div>
                <form class="contact-form fade-in" action="https://wa.me/628123456789" method="get" target="_blank" rel="noopener noreferrer">
                    <label for="contact-name" class="sr-only">Nama Anda</label>
                    <input type="text" id="contact-name" name="text" placeholder="👤 Nama Anda" required autocomplete="name">
                    <label for="contact-phone" class="sr-only">Nomor HP</label>
                    <input type="tel" id="contact-phone" placeholder="📱 Nomor HP / Tujuan Pulsa" required autocomplete="tel">
                    <label for="contact-message" class="sr-only">Pesan</label>
                    <textarea id="contact-message" name="text" placeholder="💬 Pesan / Detail Order (contoh: Pulsa Telkomsel 25rb)" required></textarea>
                    <button type="submit"><i class="fab fa-whatsapp" aria-hidden="true"></i> Kirim via WhatsApp</button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <span class="footer-logo"><i class="fas fa-bolt" aria-hidden="true"></i> PulsaKu</span>
            <p>Solusi pulsa & digital terpercaya sejak 2024</p>
            <nav class="footer-links" aria-label="Navigasi footer">
                <a href="#services">Layanan</a>
                <a href="#portfolio">Portofolio</a>
                <a href="#pricing">Harga</a>
                <a href="#testimonials">Testimoni</a>
                <a href="#contact">Kontak</a>
                <a href="#">Login Admin</a>
            </nav>
            <p class="copyright">© 2024 PulsaKu. All rights reserved. | Dibuat dengan ❤️ untuk Indonesia</p>
        </div>
    </footer>

    <script>
        // ===== Navbar scroll effect =====
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 50), { passive: true });

        // ===== Mobile menu =====
        const mobileToggle = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        let menuOpen = false;

        function closeMenu() {
            menuOpen = false;
            mobileToggle.setAttribute('aria-expanded', 'false');
            navLinks.classList.remove('active');
            mobileToggle.innerHTML = '<i class="fas fa-bars" aria-hidden="true"></i>';
        }
        mobileToggle.addEventListener('click', () => {
            menuOpen = !menuOpen;
            mobileToggle.setAttribute('aria-expanded', menuOpen);
            navLinks.classList.toggle('active', menuOpen);
            mobileToggle.innerHTML = menuOpen
                ? '<i class="fas fa-times" aria-hidden="true"></i>'
                : '<i class="fas fa-bars" aria-hidden="true"></i>';
        });
        // Close on link click
        navLinks.querySelectorAll('a').forEach(l => l.addEventListener('click', closeMenu));
        // Close on outside click
        document.addEventListener('click', e => {
            if (menuOpen && !navbar.contains(e.target)) closeMenu();
        });
        // Close on Escape
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && menuOpen) closeMenu(); });

        // ===== Pricing tabs =====
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => { b.classList.remove('active'); b.setAttribute('aria-selected', 'false'); });
                btn.classList.add('active'); btn.setAttribute('aria-selected', 'true');
                const target = btn.dataset.target;
                document.querySelectorAll('.price-card').forEach(c => {
                    c.style.display = c.dataset.operator === target ? '' : 'none';
                });
            });
        });

        // ===== Testimonials =====
        const testimonials = [
            { avatar: 'A', quote: 'Proses super cepat! Baru kirim pesanan langsung masuk dalam hitungan detik. Recommended banget!', name: 'Andi Saputra', role: 'Reseller Pulsa, Makassar' },
            { avatar: 'S', quote: 'Harga paling murah se-kota! Sudah 2 tahun jadi pelanggan, tidak pernah kecewa. Top!', name: 'Siti Rahayu', role: 'Pemilik Warung, Surabaya' },
            { avatar: 'B', quote: 'Admin responsif dan ramah. Order tengah malam pun langsung diproses. Mantap jiwa!', name: 'Budi Santoso', role: 'Mahasiswa, Jakarta' },
            { avatar: 'R', quote: 'Token PLN selalu masuk cepat, harga kompetitif. Sudah ajak semua teman daftar sini!', name: 'Rina Wati', role: 'Ibu Rumah Tangga, Bandung' },
        ];
        let currentTesti = 0;
        const quoteEl = document.getElementById('testimonialQuote');
        const nameEl  = document.getElementById('testimonialName');
        const roleEl  = document.getElementById('testimonialRole');
        const avatarEl = document.getElementById('testimonialAvatar');

        function updateTestimonial(idx) {
            const t = testimonials[idx];
            quoteEl.textContent = `"${t.quote}"`;
            nameEl.textContent  = t.name;
            roleEl.textContent  = t.role;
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
        // Auto-advance every 5s
        setInterval(() => {
            currentTesti = (currentTesti + 1) % testimonials.length;
            updateTestimonial(currentTesti);
        }, 5000);

        // ===== Scroll animations =====
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

        // ===== Smooth scroll =====
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                const target = document.querySelector(href);
                if (target) { e.preventDefault(); closeMenu(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
        });
    </script>
</body>
</html>