<?php
$heroSlides = [
    ['file' => 'slide1.png', 'alt' => 'School Image 1', 'loading' => 'eager'],
    ['file' => 'slide2.png', 'alt' => 'School Image 2', 'loading' => 'lazy'],
    ['file' => 'slide3.png', 'alt' => 'School Image 3', 'loading' => 'lazy'],
    ['file' => 'slide4.png', 'alt' => 'School Image 4', 'loading' => 'lazy'],
    ['file' => 'slide5.png', 'alt' => 'School Image 5', 'loading' => 'lazy'],
    ['file' => 'slide6.png', 'alt' => 'School Image 6', 'loading' => 'lazy'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Clearance System | AIC Nyayo Girls Secondary School</title>
    <link rel="stylesheet" href="style.css?v=20260224-hero-readability-1">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="/" class="navbar-brand">
            <img src="logo.png" alt="School Logo" class="logo-img">
            <div class="brand-text">
                <span class="school-name">AIC NYAYO GIRLS SEC. SCHOOL</span>
                <span class="system-label">Online Clearance System</span>
            </div>
        </a>

        <div class="navbar-actions" id="navActions">
            <a href="student_loginpage" class="nav-btn nav-btn-outline">
                <i data-lucide="graduation-cap"></i>
                <span class="nav-btn-text">Student Login</span>
            </a>
            <a href="staff_loginpage" class="nav-btn nav-btn-solid">
                <i data-lucide="briefcase"></i>
                <span class="nav-btn-text">Staff Login</span>
            </a>
        </div>

        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
            <i data-lucide="menu" style="width:24px;height:24px;"></i>
        </button>
    </div>
</nav>

<!-- HERO SLIDER -->
<section class="hero">
    <div class="hero-slides" id="heroSlider">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <?php
            $desktopSrc = 'images/' . $slide['file'];
            $mobileSrc = 'images/mobile/' . $slide['file'];
            $mobilePath = __DIR__ . '/' . $mobileSrc;
            ?>
            <div class="hero-slide<?php echo $index === 0 ? ' active' : ''; ?>">
                <picture>
                    <?php if (is_file($mobilePath)): ?>
                        <source media="(max-width: 768px)" srcset="<?php echo htmlspecialchars($mobileSrc, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <img
                        src="<?php echo htmlspecialchars($desktopSrc, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($slide['alt'], ENT_QUOTES, 'UTF-8'); ?>"
                        loading="<?php echo $slide['loading']; ?>"
                    >
                </picture>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>
            Student Clearance
            <span>Made Simple &amp; Digital</span>
        </h1>
        <p class="hero-subtitle">
            Complete your school clearance online — fast, transparent, and paperless. 
            No queues, no delays, just seamless department-by-department approval.
        </p>
        <div class="hero-buttons">
            <a href="student_loginpage" class="hero-btn hero-btn-primary">
                <i data-lucide="log-in" style="width:18px;height:18px;"></i>
                Get Started
            </a>
        </div>
    </div>

    <!-- Slider Navigation -->
    <button class="hero-arrow hero-arrow-left" id="prevSlide" aria-label="Previous slide">
        <i data-lucide="chevron-left" style="width:22px;height:22px;"></i>
    </button>
    <button class="hero-arrow hero-arrow-right" id="nextSlide" aria-label="Next slide">
        <i data-lucide="chevron-right" style="width:22px;height:22px;"></i>
    </button>

    <div class="hero-dots" id="heroDots"></div>
</section>

<!-- FEATURES -->
<section class="features-section" id="features">
    <div class="container">
        <div class="section-title">
            <div class="overline">Why Choose Us</div>
            <h2>Modern Clearance Experience</h2>
            <p>Everything you need for a seamless school clearance process, all in one platform.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="globe"></i>
                </div>
                <h4>100% Online Process</h4>
                <p>Complete your entire clearance from anywhere — no physical movement between offices required.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="shield-check"></i>
                </div>
                <h4>Secure &amp; Private</h4>
                <p>Your data is protected with secure authentication. Only authorized staff can view and approve clearance.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="activity"></i>
                </div>
                <h4>Real-Time Tracking</h4>
                <p>Monitor your clearance progress live — see exactly which departments have cleared you and which are pending.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="file-check-2"></i>
                </div>
                <h4>Printable Certificate</h4>
                <p>Once fully cleared, download and print your official clearance certificate as a PDF document.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="layout-grid"></i>
                </div>
                <h4>16 Departments</h4>
                <p>All academic subjects, library, accounts, and boarding — every department handled in one streamlined flow.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-lucide="zap"></i>
                </div>
                <h4>Instant Notifications</h4>
                <p>Staff can clear or flag students instantly with remarks, speeding up the entire process dramatically.</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">16</div>
                <div class="stat-label">Departments Connected</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Paperless Process</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">System Availability</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">Instant</div>
                <div class="stat-label">PDF Generation</div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="steps-section">
    <div class="container">
        <div class="section-title">
            <div class="overline">Simple Process</div>
            <h2>How It Works</h2>
            <p>Get cleared in four simple steps — no stress, no confusion.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h4>Login</h4>
                <p>Sign in with your admission number, KCSE year, and password.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Request Clearance</h4>
                <p>Click the request button to notify all departments you need clearance.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Track Progress</h4>
                <p>Watch as each department reviews and approves your clearance in real time.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h4>Download Certificate</h4>
                <p>Once all departments approve, download your official clearance certificate.</p>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="school-name">AIC Nyayo Girls Secondary School</div>
                <p>Empowering students through digital solutions for a seamless school experience.</p>
            </div>
            <div class="footer-links">
                <h5>Quick Links</h5>
                <a href="student_loginpage">Student Login</a>
                <a href="staff_loginpage">Staff Login</a>
                <a href="#features">Features</a>
            </div>
            <div class="footer-links">
                <h5>System Info</h5>
                <a href="#">Version 2.0</a>
                <a href="#">Status: Online</a>
                <a href="#">Help & Support</a>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date("Y"); ?> AIC Nyayo Girls Secondary School. All Rights Reserved.
        </div>
    </div>
</footer>

<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// Hero Slider
const slides = document.querySelectorAll('.hero-slide');
const dotsContainer = document.getElementById('heroDots');
let currentSlide = 0;
let slideInterval;

// Create dots
slides.forEach((_, i) => {
    const dot = document.createElement('button');
    dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
    dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
    dot.addEventListener('click', () => goToSlide(i));
    dotsContainer.appendChild(dot);
});

const dots = document.querySelectorAll('.hero-dot');

function goToSlide(index) {
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    currentSlide = index;
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

function nextSlide() {
    goToSlide((currentSlide + 1) % slides.length);
}

function prevSlide() {
    goToSlide((currentSlide - 1 + slides.length) % slides.length);
}

document.getElementById('nextSlide').addEventListener('click', () => {
    nextSlide();
    resetInterval();
});

document.getElementById('prevSlide').addEventListener('click', () => {
    prevSlide();
    resetInterval();
});

function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, 5000);
}

slideInterval = setInterval(nextSlide, 5000);

// Mobile menu toggle
document.getElementById('mobileToggle').addEventListener('click', () => {
    const actions = document.getElementById('navActions');
    actions.classList.toggle('open');
});

// Init Lucide icons
lucide.createIcons();
</script>

</body>
</html>
