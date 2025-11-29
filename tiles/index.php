<?php
// index.php - Main Website
require_once 'config.php';

// Get slideshow images (with error handling)
$slideshow_result = mysqli_query($conn, "SELECT * FROM slideshow ORDER BY created_at DESC LIMIT 5");
if (!$slideshow_result) {
    $slideshow_result = false; // Set to false if table doesn't exist
}

// Get all news for display
$news_result = mysqli_query($conn, "SELECT * FROM news ORDER BY date DESC LIMIT 6");
if (!$news_result) {
    $news_result = false;
}

// Handle contact form submission
$form_success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $service = sanitize_input($_POST['service']);
    $message = sanitize_input($_POST['message']);
    
    $sql = "INSERT INTO messages (name, email, phone, service, message) VALUES ('$name', '$email', '$phone', '$service', '$message')";
    if (mysqli_query($conn, $sql)) {
        $form_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mashmata Investment Co. Ltd - Quality Supplies & Services in Tanzania</title>
    <meta name="description" content="Leading Tanzanian supplier of building materials, office supplies, Twyford tiles, clearing & forwarding, and business consulting services in Mwanza and Dar es Salaam.">
    <meta name="keywords" content="Tanzania General Supplies, Mwanza Building Materials, Twyford Tiles Tanzania, Tanzania Clearing and Forwarding, Office Supplies Tanzania">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="uploads/logo.png" alt="Mashmata Investment Logo" class="logo-img">
                <span>MASHMATA INVESTMENT </span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#news">News</a></li>
                <li><a href="#contact">Contact</a></li>
             
            </ul>
            <button class="mobile-menu-toggle" onclick="toggleMenu()">☰</button>
        </div>
    </nav>

    <style>
        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 1.3rem;
            font-weight: bold;
            color: white;
        }
        
        .logo-img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }
    </style>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Your Trusted Partner for Quality Supplies & Services in Tanzania</h1>
            <p>Comprehensive business solutions from general supplies to consulting, serving Mwanza and Dar es Salaam with excellence.</p>
            <a href="#contact" class="cta-button">Request a Quote</a>
        </div>
    </section>

    <!-- Slideshow Banner -->
    <?php if ($slideshow_result && mysqli_num_rows($slideshow_result) > 0): ?>
        <div class="slideshow-banner">
            <div class="slides-container">
                <?php $slide_index = 0; while ($slide = mysqli_fetch_assoc($slideshow_result)): ?>
                    <div class="slide" style="display: <?php echo $slide_index === 0 ? 'block' : 'none'; ?>;">
                        <img src="uploads/slideshow/<?php echo htmlspecialchars($slide['image']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>">
                        <div class="slide-content">
                            <h2><?php echo htmlspecialchars($slide['title']); ?></h2>
                            <p><?php echo htmlspecialchars($slide['description']); ?></p>
                        </div>
                    </div>
                    <?php $slide_index++; ?>
                <?php endwhile; ?>
            </div>
            <button class="slide-prev" onclick="changeSlide(-1)">❮</button>
            <button class="slide-next" onclick="changeSlide(1)">❯</button>
        </div>
    <?php endif; ?>

    <style>
        .slideshow-banner {
            position: relative;
            width: 100%;
            height: 500px;
            background: #000;
            overflow: hidden;
        }
        .slides-container {
            width: 100%;
            height: 100%;
            position: relative;
        }
        .slide {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            transition: opacity 0.5s;
        }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 2rem;
        }
        .slide-content h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .slide-prev, .slide-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.5);
            border: none;
            color: white;
            font-size: 2rem;
            padding: 1rem 1.5rem;
            cursor: pointer;
            z-index: 10;
        }
        .slide-prev:hover, .slide-next:hover {
            background: rgba(255,255,255,0.8);
        }
        .slide-prev {
            left: 0;
        }
        .slide-next {
            right: 0;
        }
        @media (max-width: 768px) {
            .slideshow-banner {
                height: 300px;
            }
            .slide-content h2 {
                font-size: 1.5rem;
            }
            .slide-content p {
                display: none;
            }
        }
    </style>

    <script>
        let currentSlide = 0;
        let slides = document.querySelectorAll('.slide');
        
        function showSlide(n) {
            if (n >= slides.length) currentSlide = 0;
            if (n < 0) currentSlide = slides.length - 1;
            
            slides.forEach(slide => slide.style.display = 'none');
            if (slides[currentSlide]) {
                slides[currentSlide].style.display = 'block';
            }
        }
        
        function changeSlide(n) {
            currentSlide += n;
            showSlide(currentSlide);
        }
        
        // Auto-rotate slides every 5 seconds
        if (slides.length > 0) {
            setInterval(() => {
                changeSlide(1);
            }, 5000);
        }
    </script>

    <!-- Services Section -->
    <section id="services" class="container section-padding">
        <h2 class="section-title">Our Core Services</h2>
        <p class="section-subtitle">Delivering quality products and reliable services across Tanzania</p>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>General Supplies</h3>
                <p>Complete range of hardware, plumbing materials, building supplies, office stationeries, and furniture for all your business needs.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>Ceramic Trust Supplies</h3>
                <p>Authorized supplier of premium Twyford and Indian Tiles. Quality ceramic products for residential and commercial projects.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>Clearing & Forwarding</h3>
                <p>Professional logistics solutions including customs clearance, freight forwarding, and supply chain management services.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>Car Rental Services</h3>
                <p>Well-maintained fleet of vehicles for short-term and long-term rentals with flexible terms and professional support.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>Business & Tax Consulting</h3>
                <p>Expert guidance including strategic planning, operational efficiency, tax planning, and compliance support.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon"></div>
                <h3>Tender Participation</h3>
                <p>Experienced in government and institutional tenders with proven track record of successful project completion.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose">
        <div class="container section-padding">
            <h2 class="section-title">Why Choose Mashmata Investment</h2>
            <p class="section-subtitle">Built on trust, quality, and commitment to Tanzanian businesses</p>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Proven Track Record</h3>
                    <p>Years of successful tender participation and project delivery across Tanzania</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">🏆</div>
                    <h3>Quality Assurance</h3>
                    <p>Authorized distributor of trusted brands like Twyford and Indian Tiles</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">📍</div>
                    <h3>Local Expertise</h3>
                    <p>Deep understanding of Tanzanian market with offices in Mwanza and Dar es Salaam</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">🤝</div>
                    <h3>Reliable Service</h3>
                    <p>Dedicated to timely delivery and exceptional customer satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="container section-padding">
        <h2 class="section-title">Latest News & Updates</h2>
        <p class="section-subtitle">Stay informed about our latest projects and announcements</p>
        
        <?php if (mysqli_num_rows($news_result) == 0): ?>
            <p style="text-align: center; color: #999; padding: 3rem;">No news articles available at the moment.</p>
        <?php else: ?>
            <div class="news-grid">
                <?php while ($news = mysqli_fetch_assoc($news_result)): ?>
                    <div class="news-card">
                        <!-- News Image -->
                        <?php if ($news['image']): ?>
                            <img src="uploads/news/<?php echo htmlspecialchars($news['image']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>" class="news-card-image">
                        <?php else: ?>
                            <div class="news-card-placeholder">📰</div>
                        <?php endif; ?>
                        
                        <!-- News Content -->
                        <div class="news-card-body">
                            <div class="news-date"><?php echo date('F d, Y', strtotime($news['date'])); ?></div>
                            <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($news['content'], 0, 100)); ?>...</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
        
        <style>
            .news-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
                margin-top: 2rem;
            }
            
            .news-card {
                background: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                transition: transform 0.3s, box-shadow 0.3s;
            }
            
            .news-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            }
            
            .news-card-image {
                width: 100%;
                height: 200px;
                object-fit: cover;
                display: block;
            }
            
            .news-card-placeholder {
                width: 100%;
                height: 200px;
                background: linear-gradient(135deg, #1a4d7a 0%, #0e2f4d 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3rem;
            }
            
            .news-card-body {
                padding: 1.5rem;
            }
            
            .news-date {
                color: #d4af37;
                font-size: 0.9rem;
                font-weight: bold;
                margin-bottom: 0.5rem;
            }
            
            .news-card h3 {
                color: #1a4d7a;
                font-size: 1.2rem;
                margin-bottom: 0.8rem;
                line-height: 1.4;
            }
            
            .news-card p {
                color: #666;
                font-size: 0.95rem;
                line-height: 1.6;
            }
            
            @media (max-width: 768px) {
                .news-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </section>

    <!-- Partners -->
    <section class="partners section-padding">
        <div class="container">
            <h2 class="section-title">Our Trusted Suppliers</h2>
            <p class="section-subtitle">We partner with leading brands to deliver quality products</p>
            
            <div class="partners-grid">
                <div class="partner-logo">TWYFORD</div>
                <div class="partner-logo">INDIAN TILES</div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container section-padding">
        <h2 class="section-title">About Mashmata Investment Co. Ltd</h2>
        <p class="section-subtitle">Your partner in growth and success</p>
        
        <div class="about-content">
            <div class="about-text">
                <h3>Who We Are</h3>
                <p>Mashmata Investment and General Supplies Limited is a dynamic Tanzanian company dedicated to providing comprehensive business and general supplies services. Headquartered in Mwanza with extended operations in Dar es Salaam, we serve government agencies, construction firms, institutions, SMEs, and individual customers throughout Tanzania.</p>
                
                <h3>Our Mission</h3>
                <p>To be the most trusted supplier of quality products and services in Tanzania, supporting the growth and success of our clients through reliable delivery, competitive pricing, and exceptional customer service.</p>
                
                <h3>Our Vision</h3>
                <p>To become Tanzania's leading integrated supplier, recognized for excellence in product quality, service delivery, and contribution to national development.</p>
            </div>
            
            <div class="about-stats">
                <div class="stat-box">
                    <div class="stat-number">2</div>
                    <div>Major Cities</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">100+</div>
                    <div>Satisfied Clients</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">5+</div>
                    <div>Core Services</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">24/7</div>
                    <div>Support Available</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="container section-padding">
        <h2 class="section-title">Get In Touch</h2>
        <p class="section-subtitle">We're here to help with your supply and service needs</p>
        
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Contact Information</h3>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <strong>Mwanza Office (Headquarters)</strong><br>
                        Rwagasore Street, Rock City Mall, Wing C<br>
                        Mwanza, Tanzania
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <strong>Dar es Salaam Office</strong><br>
                        Extended Operations<br>
                        Dar es Salaam, Tanzania
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <strong>Phone Numbers</strong><br>
                        0757 060 566<br>
                        0763 422 006
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div>
                        <strong>Email</strong><br>
                        info@mashmatainvestment.co.tz
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">🕒</div>
                    <div>
                        <strong>Business Hours</strong><br>
                        Monday - Friday: 8:00 AM - 5:00 PM<br>
                        Saturday: 9:00 AM - 1:00 PM<br>
                        Sunday: Closed
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <?php if ($form_success): ?>
                    <div class="success-message">
                        Thank you! Your message has been sent successfully. We'll get back to you soon.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="#contact">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="service">Service Interest</label>
                        <select id="service" name="service">
                            <option value="">Select a service</option>
                            <option value="General Supplies">General Supplies</option>
                            <option value="Ceramic Trust Supplies">Ceramic Trust Supplies</option>
                            <option value="Clearing & Forwarding">Clearing & Forwarding</option>
                            <option value="Car Rental">Car Rental</option>
                            <option value="Business & Tax Consulting">Business & Tax Consulting</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>
                    
                    <button type="submit" name="contact_submit" class="submit-button">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Mashmata Investment Co. Ltd</h3>
                <p>Your trusted partner for quality supplies and services across Tanzania.</p>
                <p style="margin-top: 1rem;">
                    <strong>Headquarters:</strong> Mwanza<br>
                    Rwagasore Street, Rock City Mall, Wing C
                </p>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#news">News</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Our Services</h3>
                <ul>
                    <li>General Supplies</li>
                    <li>Ceramic Trust Supplies</li>
                    <li>Clearing & Forwarding</li>
                    <li>Car Rental</li>
                    <li>Business Consulting</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>📞 0757 060 566</p>
                <p>📞 0763 422 006</p>
                <p>📧 info@mashmatainvestment.co.tz</p>
                <p>🌐 Serving Mwanza & Dar es Salaam</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 Mashmata Investment Co. Ltd. All rights reserved. | Authorized Twyford & Indian Tiles Distributor <a href="login.php" class="nav-link">MNG</a>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('navMenu').classList.toggle('active');
        }

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>