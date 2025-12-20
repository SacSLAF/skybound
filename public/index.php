<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear any previous form data
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}

require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Settings.php';

$settings_obj = new Settings();

// Store settings in DIFFERENT variable names
$site_settings = [
    'general' => $settings_obj->getAllByGroup('general'),
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_settings['general']['site_name'] ?? 'Sky Bound Project'); ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Import Unique Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Exo+2:wght@100;200;300;400;500;600;700;800;900&family=Anton&family=Bebas+Neue&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/public-index.css">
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

            <h1 class="hero-title"><?php echo htmlspecialchars($site_settings['general']['site_name'] ?? 'Sky Bound Project'); ?></h1>
            <p class="hero-subtitle">
                Your Direct Flight to Becoming a
                <span>SRI LANKA AIR FORCE OFFICER</span>
            </p>

            <div class="cta-buttons">
                <?php ($site_settings['general']['enable_registration'] ?? '1') == '1' ? $registration_open = true : $registration_open = false; ?>
                <?php if ($registration_open): ?>
                <a href="form.php" class="btn-cta btn-primary">
                    <i class="fas fa-rocket"></i> START REGISTRATION
                </a>
                <?php else: ?>
                <a href="contact.php" class="btn-cta btn-secondary">
                    <i class="fas fa-info-circle"></i> CONTACT US
                </a>
                <?php endif; ?>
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
    <?php if ($registration_open): ?>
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
    <?php endif; ?>

    <!-- Bottom CTA -->
    <section class="bottom-cta">
        <h2 class="bottom-title">READY FOR TAKE OFF?</h2>
        <p class="bottom-subtitle">
            This is your moment. The Sky Bound Project is your direct pathway
            to joining the elite ranks of the Sri Lanka Air Force.
        </p>

        <?php if ($registration_open): ?>
            <div class="cta-buttons">
                <a href="form.php" class="btn-cta btn-primary">
                    <i class="fas fa-jet-fighter-up"></i> BEGIN YOUR JOURNEY
                </a>
            </div>
        <?php else: ?>
            <div class="cta-buttons">
                <a href="contact.php" class="btn-cta btn-secondary">
                    <i class="fas fa-info-circle"></i> CONTACT US
                </a>
            </div>
        <?php endif; ?>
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