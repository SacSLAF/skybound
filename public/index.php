<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear any previous form data
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Bound - Sri Lanka Air Force Student Program</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Import Unique Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Exo+2:wght@100;200;300;400;500;600;700;800;900&family=Anton&family=Bebas+Neue&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        /* Font Definitions */
        :root {
            --font-primary: 'Orbitron', sans-serif;    /* Tech/Military feel */
            --font-secondary: 'Rajdhani', sans-serif;   /* Clean, modern */
            --font-heading: 'Exo 2', sans-serif;        /* Strong, bold */
            --font-impact: 'Anton', sans-serif;         /* Impactful display */
            --font-bold: 'Bebas Neue', sans-serif;      /* Bold condensed */
            --font-ultrabold: 'Montserrat', sans-serif; /* Ultra bold */
        }
        
        /* Landing Page Specific Styles */
        .hero-section {
            min-height: 100vh;
            background: 
                linear-gradient(135deg, rgba(10, 36, 99, 0.95) 0%, rgba(30, 60, 114, 0.95) 50%, rgba(42, 82, 152, 0.95) 100%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,215,0,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 215, 0, 0.15) 0%, transparent 50%),
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 2px,
                    rgba(255, 215, 0, 0.05) 2px,
                    rgba(255, 215, 0, 0.05) 4px
                );
        }
        
        .hero-content {
            max-width: 900px;
            position: relative;
            z-index: 2;
        }
        
        .logo-large {
            font-size: 5.5rem;
            color: #ffd700;
            margin-bottom: 25px;
            animation: pulse 2s ease-in-out infinite;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            font-family: var(--font-impact);
            letter-spacing: 2px;
        }
        
        @keyframes pulse {
            0%, 100% { 
                transform: scale(1); 
                text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
            }
            50% { 
                transform: scale(1.05); 
                text-shadow: 0 0 30px rgba(255, 215, 0, 0.8);
            }
        }
        
        .hero-title {
            font-family: var(--font-primary);
            font-size: 3.8rem;
            margin-bottom: 20px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #ffd700 0%, #ffffff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-family: var(--font-secondary);
            font-size: 1.6rem;
            margin-bottom: 40px;
            font-weight: 500;
            letter-spacing: 0.5px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle span {
            color: #ffd700;
            font-weight: 600;
            font-family: var(--font-heading);
        }
        
        .cta-buttons {
            display: flex;
            gap: 25px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 50px;
        }
        
        .btn-cta {
            padding: 18px 45px;
            font-family: var(--font-heading);
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            min-width: 220px;
            justify-content: center;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }
        
        .btn-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }
        
        .btn-cta:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ffd700 0%, #ffb700 100%);
            color: #0a2463;
            box-shadow: 0 4px 25px rgba(255, 215, 0, 0.4);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 35px rgba(255, 215, 0, 0.6);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border: 2px solid rgba(255, 215, 0, 0.5);
            backdrop-filter: blur(10px);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #ffd700;
            transform: translateY(-3px);
            box-shadow: 0 4px 25px rgba(255, 215, 0, 0.3);
        }
        
        /* Key Points */
        .key-points {
            padding: 100px 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            position: relative;
        }
        
        .key-points::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0a2463, #ffd700, #0a2463);
        }
        
        .section-title {
            font-family: var(--font-primary);
            font-size: 3rem;
            color: #0a2463;
            margin-bottom: 60px;
            text-align: center;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #0a2463, #ffd700);
            margin: 20px auto 0;
            border-radius: 2px;
        }
        
        .points-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(275px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .point-card {
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(10, 36, 99, 0.1);
            transition: all 0.4s ease;
            border: 1px solid rgba(10, 36, 99, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .point-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(10, 36, 99, 0.15);
        }
        
        .point-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0a2463, #ffd700);
        }
        
        .step-number {
            position: absolute;
            top: 15px;
            right: 15px;
            font-family: var(--font-impact);
            font-size: 3.5rem;
            color: rgba(10, 36, 99, 0.05);
            font-weight: 900;
            line-height: 1;
        }
        
        .point-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0a2463, #1e3c72);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 2rem;
            position: relative;
            z-index: 1;
            border: 3px solid #ffd700;
        }
        
        .point-card h3 {
            font-family: var(--font-heading);
            color: #0a2463;
            margin-bottom: 20px;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .point-card p {
            font-family: var(--font-secondary);
            color: #555;
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        /* Quick Info */
        .quick-info {
            background: #0a2463;
            padding: 80px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .quick-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 50%, rgba(255, 215, 0, 0.1) 0%, transparent 50%);
        }
        
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 35px 25px;
            border-radius: 12px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
            border-color: rgba(255, 215, 0, 0.5);
        }
        
        .info-number {
            font-family: var(--font-primary);
            font-size: 2.8rem;
            font-weight: 800;
            color: #ffd700;
            margin-bottom: 10px;
            line-height: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .info-label {
            font-family: var(--font-secondary);
            color: white;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        /* QR Section */
        .qr-section {
            padding: 100px 20px;
            text-align: center;
            background: linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%);
        }
        
        .qr-box {
            max-width: 350px;
            margin: 40px auto;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(10, 36, 99, 0.15);
            border: 2px solid #e6e9ff;
            position: relative;
            overflow: hidden;
        }
        
        .qr-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0a2463, #ffd700, #0a2463);
        }
        
        .qr-code {
            width: 200px;
            height: 200px;
            margin: 0 auto 25px;
            background: #f8f9fa;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #0a2463;
            border: 3px solid #0a2463;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .qr-code::after {
            content: 'CLICK TO REGISTER';
            position: absolute;
            bottom: -30px;
            left: 0;
            right: 0;
            font-family: var(--font-secondary);
            font-size: 0.8rem;
            color: #666;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .qr-code:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 30px rgba(10, 36, 99, 0.2);
            border-color: #ffd700;
        }
        
        .qr-title {
            font-family: var(--font-heading);
            color: #0a2463;
            margin-bottom: 10px;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .qr-text {
            font-family: var(--font-secondary);
            color: #666;
            margin-top: 10px;
            font-size: 1rem;
            margin-bottom: 30px;
        }
        
        /* Bottom CTA */
        .bottom-cta {
            padding: 100px 20px;
            background: linear-gradient(135deg, #0a2463 0%, #1a347f 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .bottom-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L50,100 Z" fill="rgba(255,215,0,0.05)"/></svg>') no-repeat,
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,100 L100,100 L50,0 Z" fill="rgba(255,215,0,0.05)"/></svg>') no-repeat;
            background-position: top left, bottom right;
        }
        
        .bottom-title {
            font-family: var(--font-primary);
            font-size: 3.2rem;
            margin-bottom: 25px;
            font-weight: 800;
            letter-spacing: 2px;
            position: relative;
            z-index: 2;
        }
        
        .bottom-subtitle {
            font-family: var(--font-heading);
            font-size: 1.4rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 50px;
            position: relative;
            z-index: 2;
            line-height: 1.6;
        }
        
        /* Footer */
        .simple-footer {
            background: #080f28;
            color: white;
            padding: 60px 20px;
            text-align: center;
            position: relative;
        }
        
        .simple-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #0a2463, #ffd700, #0a2463);
        }
        
        .footer-logo {
            font-size: 3rem;
            color: #ffd700;
            margin-bottom: 25px;
            font-family: var(--font-impact);
            letter-spacing: 3px;
        }
        
        .footer-text {
            font-family: var(--font-secondary);
            opacity: 0.8;
            margin-bottom: 10px;
            letter-spacing: 1px;
            font-size: 1.1rem;
        }
        
        .footer-small {
            font-family: var(--font-secondary);
            opacity: 0.6;
            margin-top: 30px;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .hero-subtitle {
                font-size: 1.4rem;
            }
            
            .btn-cta {
                padding: 16px 35px;
                font-size: 1.1rem;
                min-width: 200px;
            }
            
            .logo-large {
                font-size: 4.5rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
            
            .bottom-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 20px;
            }
            
            .btn-cta {
                width: 100%;
                max-width: 300px;
            }
            
            .points-grid {
                grid-template-columns: 1fr;
            }
            
            .logo-large {
                font-size: 3.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
        
        /* Animation Classes */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Military-style badge */
        .military-badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, #0a2463, #1e3c72);
            color: #ffd700;
            font-family: var(--font-bold);
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-radius: 4px;
            border: 1px solid rgba(255, 215, 0, 0.3);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="military-badge">
                <i class="fas fa-star"></i> OFFICIAL PROGRAM <i class="fas fa-star"></i>
            </div>
            
            <div class="logo-large">
                <i class="fas fa-fighter-jet"></i>
            </div>
            
            <h1 class="hero-title">SKY BOUND PROJECT</h1>
            <p class="hero-subtitle">
                Your Direct Flight to Becoming a 
                <span>SRI LANKA AIR FORCE OFFICER</span>
            </p>
            
            <div class="cta-buttons">
                <a href="form.php" class="btn-cta btn-primary">
                    <i class="fas fa-rocket"></i> START REGISTRATION
                </a>
                <a href="#journey" class="btn-cta btn-secondary">
                    <i class="fas fa-play-circle"></i> VIEW JOURNEY
                </a>
            </div>
        </div>
    </section>

    <!-- Key Points -->
    <section id="journey" class="key-points">
        <h2 class="section-title">YOUR PATH TO WINGS</h2>
        
        <div class="points-grid">
            <div class="point-card animate-on-scroll">
                <div class="step-number">01</div>
                <div class="point-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3>REGISTER</h3>
                <p>Complete our streamlined application form to initiate your candidacy</p>
            </div>
            
            <div class="point-card animate-on-scroll">
                <div class="step-number">02</div>
                <div class="point-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>SELECTION</h3>
                <p>Qualify for elite Air Force preparatory training and assessment</p>
            </div>
            
            <div class="point-card animate-on-scroll">
                <div class="step-number">03</div>
                <div class="point-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>TRAINING</h3>
                <p>Receive comprehensive guidance from veteran SLAF officers</p>
            </div>
            
            <div class="point-card animate-on-scroll">
                <div class="step-number">04</div>
                <div class="point-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <h3>COMMISSION</h3>
                <p>Complete training and earn your commission as an SLAF officer</p>
            </div>
        </div>
    </section>

    <!-- Quick Info -->
    <section class="quick-info">
        <div class="info-cards">
            <div class="info-card animate-on-scroll">
                <div class="info-number">23</div>
                <div class="info-label">SLAF BASES</div>
            </div>
            <div class="info-card animate-on-scroll">
                <div class="info-number">100%</div>
                <div class="info-label">FREE PROGRAM</div>
            </div>
            <div class="info-card animate-on-scroll">
                <div class="info-number">DIRECT</div>
                <div class="info-label">PATHWAY</div>
            </div>
            <div class="info-card animate-on-scroll">
                <div class="info-number">2025</div>
                <div class="info-label">INTAKE OPEN</div>
            </div>
        </div>
    </section>

    <!-- QR Section -->
    <section class="qr-section">
        <h2 class="section-title">SCAN TO LAUNCH</h2>
        <p class="qr-text" style="font-size: 1.2rem; max-width: 500px; margin: 0 auto 30px;">
            Use your phone camera to instantly access the registration portal
        </p>
        
        <div class="qr-box">
            <div class="qr-code" onclick="window.location.href='form.php'">
                <i class="fas fa-qrcode"></i>
            </div>
            <h3 class="qr-title">QUICK REGISTRATION</h3>
            
            <div style="margin-top: 35px;">
                <a href="form.php" class="btn-cta btn-primary" style="padding: 16px 40px;">
                    <i class="fas fa-mouse-pointer"></i> CLICK TO REGISTER
                </a>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="bottom-cta">
        <h2 class="bottom-title">READY FOR TAKE OFF?</h2>
        <p class="bottom-subtitle">
            This is your moment. The Sky Bound Project is your direct pathway 
            to joining the elite ranks of the Sri Lanka Air Force.
        </p>
        
        <div class="cta-buttons">
            <a href="form.php" class="btn-cta btn-primary">
                <i class="fas fa-jet-fighter-up"></i> BEGIN YOUR JOURNEY
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="simple-footer">
        <div class="footer-logo">
            SKY BOUND
        </div>
        <p class="footer-text">SRI LANKA AIR FORCE</p>
        <p class="footer-text">OFFICIAL CAREER PATHWAY PROGRAM</p>
        <p class="footer-small">
            © <?php echo date('Y'); ?> SKY BOUND PROJECT | ALL RIGHTS RESERVED
        </p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // Smooth scrolling with military precision
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000, 'easeInOutCubic');
            }
        });
        
        // Scroll animation observer
        function checkVisibility() {
            $('.animate-on-scroll').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();
                
                if (elementBottom > viewportTop && elementTop < viewportBottom - 100) {
                    $(this).addClass('visible');
                }
            });
        }
        
        // Check on load and scroll
        checkVisibility();
        $(window).on('scroll', checkVisibility);
        
        // QR code interaction
        $('.qr-code').hover(
            function() {
                $(this).css({
                    'transform': 'scale(1.1) rotate(5deg)',
                    'box-shadow': '0 15px 40px rgba(10, 36, 99, 0.3)'
                });
            },
            function() {
                $(this).css({
                    'transform': 'scale(1) rotate(0deg)',
                    'box-shadow': '0 10px 30px rgba(10, 36, 99, 0.2)'
                });
            }
        );
        
        // Military-style typing effect for subtitle
        const subtitle = "Your Direct Flight to Becoming a SRI LANKA AIR FORCE OFFICER";
        let i = 0;
        const typingEffect = setInterval(() => {
            if (i < subtitle.length) {
                $('.hero-subtitle').text(subtitle.substring(0, i + 1));
                i++;
            } else {
                clearInterval(typingEffect);
            }
        }, 50);
        
        // Button hover effects
        $('.btn-cta').hover(
            function() {
                $(this).css('transform', 'translateY(-5px) scale(1.02)');
            },
            function() {
                $(this).css('transform', 'translateY(0) scale(1)');
            }
        );
        
        // Add parallax effect to hero section
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            $('.hero-section').css('background-position', `center ${scrolled * 0.5}px`);
        });
    });
    </script>
</body>
</html>