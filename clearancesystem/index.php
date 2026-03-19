<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Clearance System | AIC Nyayo Girls Secondary School</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* HERO SLIDER */
        .hero {
            position: relative;
            width: 100%;
            height: 520px;
            overflow: hidden;
        }

        .hero-slide {
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        /* First slide appears instantly — no fade on load */
        .hero-slide.no-transition {
            transition: none;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Overlay text on each slide */
        .hero-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px 40px;
            background: linear-gradient(transparent, rgba(0,0,0,0.45));
            color: #fff;
            text-align: left;
        }

        .hero-overlay h2 {
            font-size: 28px;
            margin: 0 0 6px 0;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }

        .hero-overlay p {
            font-size: 15px;
            margin: 0;
            opacity: 0.95;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
        }

        /* Slider dots */
        .slider-dots {
            position: absolute;
            bottom: 16px;
            right: 30px;
            display: flex;
            gap: 8px;
            z-index: 5;
        }

        .slider-dots span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: background 0.3s;
        }

        .slider-dots span.active {
            background: #fff;
        }

        /* CTA BANNER */
        .cta-banner {
            background: var(--maroon);
            text-align: center;
            padding: 30px 20px;
        }

        .cta-banner h2 {
            color: #fff;
            margin: 0 0 10px 0;
            font-size: 24px;
        }

        .cta-banner p {
            color: rgba(255,255,255,0.9);
            max-width: 700px;
            margin: 0 auto 20px auto;
            font-size: 15px;
            line-height: 1.6;
        }

        .cta-btn {
            display: inline-block;
            padding: 14px 40px;
            background: #fff;
            color: var(--maroon);
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            border: 2px solid #fff;
            transition: all 0.25s;
            letter-spacing: 0.5px;
        }

        .cta-btn:hover {
            background: transparent;
            color: #fff;
        }

        /* FEATURES */
        .features {
            background: #ffffff;
            padding: 50px 20px;
            text-align: center;
        }

        .features h3 {
            color: var(--maroon);
            margin-bottom: 30px;
            font-size: 26px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: auto;
        }

        .feature-box {
            background: #f9f9f9;
            padding: 25px;
            border-left: 5px solid var(--maroon);
            border-radius: 4px;
            text-align: left;
            font-size: 15px;
            color: #333;
        }

        /* FOOTER */
        footer {
            background: var(--maroon-dark);
            color: #fff;
            text-align: center;
            padding: 18px;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero { height: 340px; }
            .hero-overlay h2 { font-size: 20px; }
            .hero-overlay p { font-size: 13px; }
            .hero-overlay { padding: 20px; }
            .cta-banner h2 { font-size: 20px; }
            .cta-btn { padding: 12px 30px; font-size: 14px; }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="top-header">
    <div class="header-left">
        <img src="logo.png" alt="School Logo" class="school-logo">
        <div>
            <div class="school-name">AIC NYAYO GIRLS SECONDARY SCHOOL</div>
            <div class="system-name">Online Student Clearance System</div>
        </div>
    </div>

    <div class="header-right">
        <a href="student_loginpage.php" class="header-btn">Student Login</a>
        <a href="staff_loginpage.php" class="header-btn">Staff Login</a>
    </div>
</header> <br>

<!-- HERO SLIDER -->
<div class="hero" id="slider">
    <div class="hero-slide active no-transition">
        <img src="images/slide1.png" alt="School Campus">
        <div class="hero-overlay">
            <h2>Welcome to AIC Nyayo Girls</h2>
            <p>Empowering students through digital innovation and academic excellence</p>
        </div>
    </div>
    <div class="hero-slide">
        <img src="images/slide2.png" alt="Student Activities">
        <div class="hero-overlay">
            <h2>Online Student Clearance</h2>
            <p>Complete your clearance process digitally — fast, transparent and paperless</p>
        </div>
    </div>
    <div class="hero-slide">
        <img src="images/slide3.png" alt="Learning Environment">
        <div class="hero-overlay">
            <h2>Modern Learning Environment</h2>
            <p>Equipped with the tools and systems to support every student's journey</p>
        </div>
    </div>
    <div class="hero-slide">
        <img src="images/slide4.png" alt="School Community">
        <div class="hero-overlay">
            <h2>A Thriving School Community</h2>
            <p>Building character, discipline and excellence in every student</p>
        </div>
    </div>
    <div class="hero-slide">
        <img src="images/slide5.png" alt="Academic Excellence">
        <div class="hero-overlay">
            <h2>Committed to Academic Excellence</h2>
            <p>Nurturing future leaders through quality education and mentorship</p>
        </div>
    </div>
    <div class="hero-slide">
        <img src="images/slide6.png" alt="School Facilities">
        <div class="hero-overlay">
            <h2>World-Class Facilities</h2>
            <p>Providing the best environment for learning and personal growth</p>
        </div>
    </div>

    <!-- Dots -->
    <div class="slider-dots" id="dots"></div>
</div>

<!-- CTA BANNER -->
<section class="cta-banner">
    <h2>Ready to Complete Your Clearance?</h2>
    <p>
        This platform enables students to complete their school clearance
        digitally without moving from office to office. Get started in minutes.
    </p>
    <a href="student_loginpage.php" class="cta-btn">Get Started</a>
</section>

<!-- FEATURES -->
<section class="features">
    <h3>System Highlights</h3>
    <div class="feature-grid">
        <div class="feature-box">✔ Fully Online Clearance</div>
        <div class="feature-box">✔ No Paper Forms Needed</div>
        <div class="feature-box">✔ Department-Based Approval</div>
        <div class="feature-box">✔ Real-Time Status Tracking</div>
        <div class="feature-box">✔ Printable Clearance Forms</div>
        <div class="feature-box">✔ Secure Student & Staff Login</div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    &copy; <?php echo date("Y"); ?> AIC Nyayo Girls Secondary School &mdash; All Rights Reserved
</footer>

<!-- SLIDER SCRIPT -->
<script>
const slides = document.querySelectorAll('.hero-slide');
const dotsContainer = document.getElementById('dots');
let currentIndex = 0;
let autoTimer;

// Remove no-transition after first paint so future slides animate
setTimeout(() => {
    const first = document.querySelector('.hero-slide.no-transition');
    if (first) first.classList.remove('no-transition');
}, 100);

// Build dots
slides.forEach((_, i) => {
    const dot = document.createElement('span');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => goToSlide(i));
    dotsContainer.appendChild(dot);
});

const dots = dotsContainer.querySelectorAll('span');

function goToSlide(index) {
    slides[currentIndex].classList.remove('active');
    dots[currentIndex].classList.remove('active');
    currentIndex = (index + slides.length) % slides.length;
    slides[currentIndex].classList.add('active');
    dots[currentIndex].classList.add('active');
    resetTimer();
}

function resetTimer() {
    clearInterval(autoTimer);
    autoTimer = setInterval(() => goToSlide(currentIndex + 1), 5000);
}

resetTimer();
</script>

</body>
</html>
