<?php
require_once 'db.php';

// Load products from database
$products = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error loading products: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FeltyGift - Handmade with Love</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Quicksand:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <!-- Font Awesome for social media icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="logo.jpg">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --rose-pink: #ff99bb;
            --light-rose: #ffc9e0;
            --pale-pink: #fff0f7;
            --white: #ffffff;
            --text-dark: #1A2A4F;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        html {
            margin: 0;
            padding: 0;
            width: 100%;
        }

        /* Floating Hearts Animation */
        .floating-hearts {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .heart {
            position: absolute;
            font-size: 27px;
            opacity: 0;
            animation: float 8s infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.8;
            }

            90% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--rose-pink), var(--light-rose));
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(255, 107, 157, 0.3);
            animation: slideDown 0.8s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
            }

            to {
                transform: translateY(0);
            }
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: var(--white);
            font-weight: 700;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }

        nav a {
            color: #3a3a3a;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            transform: translateY(-2px);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--white);
            transition: width 0.3s ease;
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            overflow: hidden;
            width: 100%;
            margin: 0;
            background-image: url('home.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #ffd6e8 0%, #ffc1dc 30%, #f8a1c4 60%, #fff0f5 80%);
            filter: blur(40px);
            opacity: 0.4;
            z-index: 1;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="%23ff6b9d" opacity="0.1"/></svg>');
            animation: moveBackground 20s linear infinite;
            z-index: 1;
        }

        @keyframes moveBackground {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(100px, 100px);
            }
        }

        .hero-content {
            max-width: 800px;
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 3.5rem;
            color: black;
            margin-bottom: 1rem;
            line-height: 1.2;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 2rem;
            line-height: 1.8;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
        }

        .cta-button {
            display: inline-block;
            background: var(--rose-pink);
            color: var(--white);
            padding: 1rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .cta-button:hover {
            background: var(--light-rose);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(255, 107, 157, 0.6);
            animation: none;
        }

        /* Section Styles */
        section {
            padding: 5rem 2rem;
            max-width: 100%;
            margin: 0;
            width: 100%;
            box-sizing: border-box;
        }

        .section-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: var(--rose-pink);
            text-align: center;
            margin-bottom: 3rem;
        }

        /* About Section */
        .about {
            background: var(--white);
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
            max-width: 1200px;
            margin: 0 auto;
        }

        .about-content.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .about-image {
            width: 100%;
            height: 400px;
            background-image: url('home.jpg');
            background-size: cover;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            animation: float-image 3s ease-in-out infinite;
        }

        @keyframes float-image {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Products Section */
        .products {
            background: var(--pale-pink);
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: var(--white);
            color: var(--rose-pink);
            border: 2px solid var(--rose-pink);
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--rose-pink);
            color: var(--white);
            transform: translateY(-2px);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.15);
            transition: all 0.3s ease;
            opacity: 0;
            transform: scale(0.9);
            animation: popIn 0.5s ease forwards;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        @keyframes popIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(255, 107, 157, 0.3);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: var(--pale-pink);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 10px;
        }

        .product-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-info h3 {
            color: var(--rose-pink);
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .product-info p {
            color: var(--text-dark);
            margin-bottom: 1rem;
            line-height: 1.6;
            flex-grow: 1;
        }

        .loading-products {
            text-align: center;
            padding: 3rem;
            font-size: 1.2rem;
            color: var(--rose-pink);
        }

        .no-products {
            text-align: center;
            padding: 3rem;
        }

        .no-products-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        /* Testimonials Section */
        .testimonials {
            background: var(--white);
        }

        .testimonial-carousel {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }

        .testimonial {
            background: var(--pale-pink);
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.15);
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .testimonial.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .testimonial-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .testimonial p {
            font-size: 1.1rem;
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--rose-pink);
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--light-rose);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            background: var(--rose-pink);
            transform: scale(1.3);
        }

        /* Contact Section - UPDATED */
        .contact {
            background: var(--pale-pink);
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-content.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 1rem;
            border: 2px solid var(--light-rose);
            border-radius: 10px;
            font-family: 'Quicksand', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: var(--rose-pink);
            box-shadow: 0 0 10px rgba(255, 107, 157, 0.2);
        }

        .contact-form textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact-form button {
            background: var(--rose-pink);
            color: var(--white);
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .contact-form button:hover {
            background: var(--light-rose);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .social-links {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1.5rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--white);
            padding: 1.2rem 1.5rem;
            border-radius: 15px;
            text-decoration: none;
            color: var(--text-dark);
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(255, 107, 157, 0.1);
        }

        .social-link:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.25);
        }

        .social-link i {
            font-size: 2rem;
            width: 40px;
            text-align: center;
        }

        /* Instagram gradient color */
        .social-link.instagram:hover i {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Facebook color */
        .social-link.facebook:hover i {
            color: #1877f2;
        }

        /* WhatsApp color */
        .social-link.whatsapp:hover i {
            color: #25d366;
        }

        .social-link span {
            font-weight: 500;
            font-size: 1.05rem;
        }

        /* Footer - NEW DESIGN */
        footer {
            background: linear-gradient(135deg, var(--rose-pink), var(--light-rose));
            color: var(--white);
            padding: 3rem 2rem 1.5rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-main {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            font-family: 'Dancing Script', cursive;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .footer-section p {
            line-height: 1.8;
            margin-bottom: 1rem;
            opacity: 0.95;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.7rem;
        }

        .footer-links a {
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
            opacity: 0.9;
        }

        .footer-links a:hover {
            opacity: 1;
            padding-left: 5px;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--white);
            color: var(--rose-pink);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 1.5rem;
            text-align: center;
            margin-top: 2rem;
        }

        .footer-bottom p {
            margin: 0.3rem 0;
            opacity: 0.9;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                background-attachment: scroll;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            nav ul {
                display: none;
            }

            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                flex-direction: column;
            }

            .footer-main {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Floating Hearts Background -->
    <div class="floating-hearts" id="floatingHearts"></div>

    <!-- Header -->
    <header>
        <nav>
            <div class="logo">FeltyGift</div>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#products">Products</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Handmade with Love – Welcome to FeltyGift 💕</h1>
            <p>Every piece tells a story. Discover unique, heartfelt gifts crafted with care and creativity. From plush
                toys to personalized treasures, each item is made to bring joy and warmth to your special moments.</p>
            <a href="#products" class="cta-button">Explore Collection</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <h2 class="section-title">Our Story</h2>
        <div class="about-content">
            <div class="about-text">
                <p>Welcome to FeltyGift, where every stitch carries love and every creation tells a story. Founded by a
                    passionate artisan who believes in the magic of handmade treasures, FeltyGift was born from a simple
                    dream: to bring joy through unique, heartfelt gifts.</p>
                <p>In our cozy workshop, we pour hours of dedication into each piece, using premium materials and
                    traditional crafting techniques. From adorable plush companions to personalized gift boxes, every
                    item is thoughtfully designed to create lasting memories.</p>
                <p>We believe that the best gifts come from the heart, and nothing says "I care" quite like something
                    made by hand. Join our community of gift-givers who choose quality, uniqueness, and love in every
                    package.</p>
            </div>
            <div class="about-image">
                
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <h2 class="section-title">Our Collection</h2>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="plush">Candles</button>
            <button class="filter-btn" data-filter="gifts">Doll</button>
            <button class="filter-btn" data-filter="custom">Custom</button>
        </div>
        <div class="product-grid" id="productGrid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <div class="no-products-icon">📦</div>
                    <h3>No Products Available</h3>
                    <p>Our collection is being updated. Please check back soon!</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $index => $product): ?>
                    <div class="product-card" data-category="<?php echo $product['category']; ?>" style="animation-delay: <?php echo $index * 0.1; ?>s">
                        <div class="product-image">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.style.display='none'">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; color: var(--rose-pink); font-size: 3rem;">
                                    📦
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="testimonial-carousel">
            <div class="testimonial active">
                <div class="testimonial-icon">💖</div>
                <p>"The cuddly bear I ordered exceeded all my expectations! You can truly feel the love and care put
                    into every stitch. My daughter hasn't put it down since she received it!"</p>
                <div class="testimonial-author">- Sarah M.</div>
            </div>
            <div class="testimonial">
                <div class="testimonial-icon">✨</div>
                <p>"I ordered a custom gift box for my mom's birthday, and she was in tears! The attention to detail and
                    quality of the handmade items was absolutely stunning. Highly recommend!"</p>
                <div class="testimonial-author">- James L.</div>
            </div>
            <div class="testimonial">
                <div class="testimonial-icon">🌟</div>
                <p>"FeltyGift creates magic! The felt fox I purchased is not only adorable but also incredibly
                    well-made. It's clear that these aren't mass-produced items – each one is special."</p>
                <div class="testimonial-author">- Emma R.</div>
            </div>
        </div>
        <div class="carousel-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </section>

    <!-- Replace your existing Contact Section with this updated version -->

<!-- Contact Section - UPDATED WITH WEB3FORMS -->
<section id="contact" class="contact">
    <h2 class="section-title">Get In Touch</h2>
    <div id="success-message-container"></div>
    <div class="contact-content">
        <form class="contact-form" action="https://api.web3forms.com/submit" method="POST">
            <input type="hidden" name="access_key" value="262415c9-bce2-4a59-9644-160f46953b58" />
            <input type="hidden" name="subject" value="New Contact Form Submission from FeltyGift" />
            <input type="hidden" name="from_name" value="FeltyGift Website" />
            
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="tel" name="phone" placeholder="Your Phone (Optional)">
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
        <div class="social-links">
            <a href="#" class="social-link instagram">
                <i class="fab fa-instagram"></i>
                <span>Follow us on Instagram</span>
            </a>
            <a href="#" class="social-link facebook">
                <i class="fab fa-facebook"></i>
                <span>Like us on Facebook</span>
            </a>
            <a href="#" class="social-link whatsapp">
                <i class="fab fa-whatsapp"></i>
                <span>Contact us on WhatsApp</span>
            </a>
        </div>
    </div>
</section>

<style>
/* Additional CSS for form enhancements */
.contact-form input[type="tel"] {
    padding: 1rem;
    border: 2px solid var(--light-rose);
    border-radius: 10px;
    font-family: 'Quicksand', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.contact-form input[type="tel"]:focus {
    outline: none;
    border-color: var(--rose-pink);
    box-shadow: 0 0 10px rgba(255, 107, 157, 0.2);
}

/* Success message styling - UPDATED */
#success-message-container {
    max-width: 1200px;
    margin: 0 auto 2rem auto;
    padding: 0 2rem;
}

.form-success-message {
    background: linear-gradient(135deg, var(--rose-pink), var(--light-rose));
    color: var(--white);
    padding: 1.5rem 2rem;
    border-radius: 15px;
    text-align: center;
    animation: slideInDown 0.5s ease;
    box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
    font-size: 1.1rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Button loading state */
.contact-form button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<script>
// Enhanced form submission handler
document.querySelector('.contact-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const form = e.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    const successContainer = document.getElementById('success-message-container');
    
    // Disable button and show loading state
    submitButton.disabled = true;
    submitButton.textContent = 'Sending... 💕';
    
    try {
        const formData = new FormData(form);
        const response = await fetch('https://api.web3forms.com/submit', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Show success message above the form
            const successMsg = document.createElement('div');
            successMsg.className = 'form-success-message';
            successMsg.innerHTML = '✨ Thank you for your message! We\'ll get back to you soon! 💕';
            successContainer.innerHTML = '';
            successContainer.appendChild(successMsg);
            
            // Reset form
            form.reset();
            
            // Scroll to success message
            successMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Remove success message after 6 seconds
            setTimeout(() => {
                successMsg.style.animation = 'slideInDown 0.5s ease reverse';
                setTimeout(() => {
                    successContainer.innerHTML = '';
                }, 500);
            }, 6000);
        } else {
            throw new Error('Form submission failed');
        }
    } catch (error) {
        alert('Oops! Something went wrong. Please try again or contact us directly via WhatsApp.');
        console.error('Form submission error:', error);
    } finally {
        // Re-enable button
        submitButton.disabled = false;
        submitButton.textContent = originalText;
    }
});
</script>



    <!-- Footer - NEW DESIGN -->
    <footer>
        <div class="footer-content">
            <div class="footer-main">
                <div class="footer-section">
                    <h3>FeltyGift</h3>
                    <p>Creating handmade treasures with love and care. Every piece tells a unique story and brings joy to your special moments.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#products">Products</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="admin_signin.php">Staff SignIn</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                       
                        <li>📱 070 130 1358</li>
                        <li>📍 Handmade with Love, Everywhere</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 FeltyGift. All Rights Reserved.</p>
                <p>Made with Love and Care 💕</p>
            </div>
        </div>
    </footer>

    <script>
        let currentFilter = 'all';

        // Floating hearts animation
        const heartsContainer = document.getElementById('floatingHearts');
        const heartEmojis = ['💕', '💖', '✨', '💗', '🌸'];

        function createHeart() {
            const heart = document.createElement('div');
            heart.classList.add('heart');
            heart.textContent = heartEmojis[Math.floor(Math.random() * heartEmojis.length)];
            heart.style.left = Math.random() * 100 + '%';
            heart.style.animationDuration = (Math.random() * 5 + 5) + 's';
            heart.style.animationDelay = Math.random() * 5 + 's';
            heartsContainer.appendChild(heart);

            setTimeout(() => heart.remove(), 13000);
        }

        setInterval(createHeart, 2000);
        for (let i = 0; i < 5; i++) createHeart();

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.about-content, .contact-content').forEach(el => {
            observer.observe(el);
        });

        // Product filter
        const filterBtns = document.querySelectorAll('.filter-btn');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                currentFilter = btn.dataset.filter;
                filterProducts();
            });
        });

        function filterProducts() {
            const productCards = document.querySelectorAll('.product-card');
            
            productCards.forEach(card => {
                if (currentFilter === 'all' || card.dataset.category === currentFilter) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Handle image loading and display
        document.addEventListener('DOMContentLoaded', function() {
            const productImages = document.querySelectorAll('.product-image img');
            
            productImages.forEach(img => {
                img.addEventListener('load', function() {
                    // Image loaded successfully
                    console.log('Image loaded:', this.src);
                });
                
                img.addEventListener('error', function() {
                    // If image fails to load, show placeholder
                    const container = this.parentElement;
                    container.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; color: var(--rose-pink); font-size: 3rem;">📦</div>';
                });
            });
        });

        // Testimonial carousel
        const testimonials = document.querySelectorAll('.testimonial');
        const dots = document.querySelectorAll('.dot');
        let currentSlide = 0;

        function showSlide(n) {
            testimonials.forEach(t => t.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));

            currentSlide = (n + testimonials.length) % testimonials.length;
            testimonials[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        setInterval(() => showSlide(currentSlide + 1), 5000);

        // Form submission
        document.querySelector('.contact-form').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Thank you for your message! We\'ll get back to you soon! 💕');
            e.target.reset();
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('nav a, .footer-links a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId && targetId.startsWith('#')) {
                    e.preventDefault();
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>
</body>

</html>