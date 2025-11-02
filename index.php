<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glossy Grace International New Branch Opening Guide</title>
    
    <link rel="stylesheet" href="templatemo-glossy-touch.css">
    <!--

    TemplateMo 592 glossy touch

    https://templatemo.com/tm-592-glossy-touch

    -->
    <style>
        
    </style>
</head>
<body>
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- SINGLE NAVIGATION HEADER -->
    <header>
        <div class="container">
            <nav class="glass">
                <div class="logo" onclick="showPage('home')">
                    <div class="logo-icon">
                        <svg viewBox="0 0 48 48" fill="white" xmlns="http://www.w3.org/2000/svg">
                            <!-- Grid of circles with varying sizes -->
                            <circle cx="16" cy="16" r="5" opacity="0.9"/>
                            <circle cx="32" cy="16" r="4" opacity="0.8"/>
                            <circle cx="16" cy="32" r="4" opacity="0.7"/>
                            <circle cx="32" cy="32" r="5" opacity="0.85"/>
                            <!-- Small accent dots -->
                            <circle cx="24" cy="8" r="2" opacity="1"/>
                            <circle cx="8" cy="24" r="2" opacity="0.9"/>
                            <circle cx="40" cy="24" r="2" opacity="0.9"/>
                            <circle cx="24" cy="40" r="2" opacity="1"/>
                            <!-- Tiny corner dots -->
                            <circle cx="8" cx="8" r="1" opacity="0.6"/>
                            <circle cx="40" cx="8" r="1" opacity="0.6"/>
                            <circle cx="8" cx="40" r="1" opacity="0.6"/>
                            <circle cx="40" cx="40" r="1" opacity="0.6"/>
                        </svg>
                    </div>
                    <span>Grace International New Branch Guide</span>
                </div>
                <div class="nav-links">
                    <a href="#" onclick="showPage('home')" class="active">Home</a>
                    <a href="#" onclick="showPage('about')">Learning Resources</a>
                    <a href="#" onclick="showPage('services')">Marketing Guide </a>
                    <a href="#" onclick="showPage('contact')">Important Contact Directory</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- HOME PAGE -->
    <div id="home" class="page active">
        <div class="container">
            <div class="content-wrapper">
                <section class="hero glass">
                    <div class="hero-image">
                        <img src="images/templatemo-futuristic-girl.jpg" alt="Modern Technology Interaction" />
                    </div>
                    <div class="hero-content">
                        <h1>Welcome to Grace!</h1>
                        <p>This is the branch guideline and support sites for new branch and also reference sites for our branches. here we updates all the latest infomation and updates </p>
                        <a href="#" class="cta-button" onclick="showPage('about')">Learn More</a>
                    </div>
                </section>

                <section class="features">
                    <div class="feature-card glass">
                        <div class="feature-icon">✨</div>
                        <h3>Location Reasearch</h3>
                        <p>Beautiful glass morphism effects with backdrop blur and translucent elements that create depth and visual hierarchy.</p>
                    </div>
                    
                    <div class="feature-card glass">
                        <div class="feature-icon">⚡</div>
                        <h3>Office Space</h3>
                        <p>Optimized animations and effects that maintain smooth 60fps performance across all modern browsers and devices.</p>
                    </div>
                    
                    <div class="feature-card glass">
                        <div class="feature-icon">📱</div>
                        <h3>Human Resources</h3>
                        <p>Fully responsive design that adapts beautifully to any screen size, from mobile phones to desktop displays.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">🎨</div>
                        <h3>Marketing Setup</h3>
                        <p>Engaging hover effects, smooth transitions, and micro-animations that create delightful user experiences.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">🔒</div>
                        <h3>Product Knowledge</h3>
                        <p>Built with modern security standards and best practices to ensure your data and user privacy are protected.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">🚀</div>
                        <h3>Operation Guide</h3>
                        <p>Simple to implement and customize for any project with clean, well-documented code and flexible components.</p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>
</html>