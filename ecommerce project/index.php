<?php
session_start();
include_once 'config/db.php';

// Fetch products from database
$query = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($query);

$products = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    // Sample products for demo purposes if DB is empty
    $products = [
        ['id' => 1, 'product_name' => 'Pro Wireless Audio', 'description' => 'Experience studio-quality sound with our latest noise-cancelling technology.', 'price' => 299.99, 'image' => ''],
        ['id' => 2, 'product_name' => 'Elite Smart Watch', 'description' => 'Stay connected and track your health with precision and style.', 'price' => 349.99, 'image' => ''],
        ['id' => 3, 'product_name' => 'Mechanical Master', 'description' => 'The ultimate tactile experience for gamers and professionals alike.', 'price' => 159.99, 'image' => ''],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TechStyle | Premium Tech Experience</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #050505;
            --bg-card: #0f0f0f;
            --accent-primary: #3d40f3ff;
            --accent-secondary: #9019ffff;
            --text-main: #ffffff;
            --text-muted: #f8f9fa; 
            --glass-bg: rgba(15, 15, 15, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --gradient-primary: linear-gradient(135deg, #3d40f3ff 0%, #9019ffff 100%);
            --font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "San Francisco", "Helvetica Neue", Helvetica, Arial, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--font-family);
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, .navbar-brand {
            font-weight: 700;
            color: var(--text-main);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--accent-primary);
            border-radius: 10px;
        }

        /* Navbar */
        .navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1.2rem 0;
            transition: background 0.4s ease; /* Only transition background */
            z-index: 1000;
        }

        .navbar.scrolled {
            background: rgba(5, 5, 5, 0.9);
            /* Removed padding change to keep it from moving */
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-logo {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-main) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 80px;
            background: radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(168, 85, 247, 0.15) 0%, transparent 40%);
        }

        .hero-content {
            z-index: 2;
        }

        .hero-tag {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 100px;
            color: var(--accent-primary);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
            animation: fadeIn 0.8s ease backwards; /* Changed to fadeIn */
        }

        .hero-title {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            line-height: 1.1;
            margin-bottom: 24px;
            animation: fadeIn 0.8s ease 0.2s backwards; /* Changed to fadeIn */
            color: var(--text-main);
        }

        .hero-title span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease 0.4s backwards; /* Changed to fadeIn */
        }

        .hero-btns {
            display: flex;
            gap: 20px;
            animation: fadeIn 0.8s ease 0.6s backwards; /* Changed to fadeIn */
        }

        /* Buttons */
        .btn-premium {
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary-premium {
            background: var(--gradient-primary);
            color: white;
            border: none;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-primary-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-outline-premium {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(5px);
        }

        .btn-outline-premium:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--text-main);
            color: var(--text-main);
        }

        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 16px;
            color: var(--text-main);
        }

        .section-subtitle {
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Product Cards */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-primary);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .product-img-wrapper {
            height: 280px;
            overflow: hidden;
            position: relative;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 6px 14px;
            background: var(--gradient-primary);
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 700;
            z-index: 2;
            color: white;
        }

        .product-info {
            padding: 24px;
        }

        .product-name {
            font-size: 1.4rem;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .product-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .btn-add-cart {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .product-card:hover .btn-add-cart {
            background: var(--gradient-primary);
            border-color: transparent;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: linear-gradient(to bottom, var(--bg-dark), #0a0a0a);
        }

        .feature-card {
            padding: 40px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--accent-primary);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 24px;
            color: white;
        }

        .feature-card h3 {
            color: var(--text-main);
            margin-bottom: 15px;
        }

        .feature-card p {
            color: var(--text-muted);
        }

        /* Footer */
        footer {
            padding: 80px 0 40px;
            border-top: 1px solid var(--glass-border);
            background: var(--bg-dark);
            color: #ffffff !important; /* Force white color */
        }

        .footer-logo {
            height: 60px;
            width: auto;
            margin-bottom: 20px;
            object-fit: contain;
        }

        .footer-brand {
            font-size: 2rem;
            margin-bottom: 20px;
            display: block;
            color: #ffffff !important;
        }

        .footer-link {
            color: #ffffff !important; /* Force white color */
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            transition: opacity 0.3s ease;
            opacity: 0.8;
        }

        .footer-link:hover {
            opacity: 1;
            color: var(--accent-primary) !important;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff !important;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-btn:hover {
            background: var(--accent-primary);
            color: white !important;
            transform: translateY(-3px);
        }

        footer h5 {
            color: #ffffff !important;
            font-weight: 700;
        }

        footer p, footer span, footer div {
            color: #ffffff !important;
        }

        .copyright-line {
            color: #ffffff !important;
            opacity: 0.7;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Responsive Fixes */
        @media (max-width: 991px) {
            .hero {
                text-align: center;
                padding-top: 120px;
            }
            .hero-btns {
                justify-content: center;
            }
            .hero-desc {
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 767px) {
            .hero-title {
                font-size: 3rem;
            }
            .section-title {
                font-size: 2rem;
            }
            .hero-btns {
                flex-direction: column;
            }
            .btn-premium {
                width: 100%;
                justify-content: center;
            }
            .navbar-logo {
                height: 35px;
            }
            .footer-logo {
                height: 50px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="<?php echo LOGO_URL; ?>/New Project (2).svg" alt="TechStyle Logo" class="navbar-logo">
            </a>
            <!-- Removed navbar-toggler button -->
            <div class="d-flex align-items-center ms-auto">
                <ul class="navbar-nav flex-row align-items-center">
                    <li class="nav-item d-none d-md-block"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item d-none d-md-block"><a class="nav-link" href="#products">Products</a></li>
                    <li class="nav-item d-none d-md-block"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item ms-3">
                        <a href="admin/login.php" class="btn-premium btn-outline-premium py-2 px-4">For Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <span class="hero-tag">New Season 2026</span>
                    <h1 class="hero-title">Elevate Your <span>Digital</span> Lifestyle</h1>
                    <p class="hero-desc">Discover a curated collection of premium clothing designed to combine comfort, style, and modern elegance.</p>
                    <div class="hero-btns">
                        <a href="#products" class="btn-premium btn-primary-premium">Shop Collection <i class="fas fa-arrow-right"></i></a>
                        <a href="#features" class="btn-premium btn-outline-premium">Why Purchase?</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5" id="products">
        <div class="container py-5">
            <div class="section-header">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Explore our latest arrivals and find the perfect tech companion for your daily adventures.</p>
            </div>

            <div class="product-grid">
                <?php foreach($products as $product): ?>
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <span class="product-badge">Premium</span>
                            <?php 
                                $image_path = IMAGES_URL . '/' . $product['image'];
                                if (empty($product['image'])) {
                                    // High quality placeholders based on product name
                                    $placeholders = [
                                        'audio' => 'https://images.unsplash.com/photo-1505740428828-423d3c2a488b?auto=format&fit=crop&w=800&q=80',
                                        'watch' => 'https://images.unsplash.com/photo-1523275335684-323d3c2a488b?auto=format&fit=crop&w=800&q=80',
                                        'keyboard' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=800&q=80',
                                        'default' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=800&q=80'
                                    ];
                                    
                                    $name = strtolower($product['product_name']);
                                    if (strpos($name, 'audio') !== false || strpos($name, 'headphone') !== false) $image_path = $placeholders['audio'];
                                    elseif (strpos($name, 'watch') !== false) $image_path = $placeholders['watch'];
                                    elseif (strpos($name, 'keyboard') !== false) $image_path = $placeholders['keyboard'];
                                    else $image_path = $placeholders['default'];
                                }
                            ?>
                            <img src="<?php echo $image_path; ?>" class="product-img" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-footer">
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-add-cart" title="View Details">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">The TechStyle Edge</h2>
                <p class="section-subtitle">We don't just sell electronics; we provide a premium experience from start to finish.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                        <h3>Global Delivery</h3>
                        <p>Fast, secure, and tracked shipping to over 50 countries worldwide. Your tech, delivered safely.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                        <h3>2-Year Warranty</h3>
                        <p>Every product comes with a comprehensive 2-year warranty for your peace of mind.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <h3>Expert Support</h3>
                        <p>Our dedicated team of tech experts is available 24/7 to help you with any questions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <img src="<?php echo LOGO_URL; ?>/New Project (2).svg" alt="TechStyle Logo" class="footer-logo">
                    <p>Redefining the way you experience technology. Premium quality, sophisticated design, and unparalleled performance.</p>
                    <div class="social-links">
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2 offset-lg-2">
                    <h5 class="mb-4">Shop</h5>
                    <a href="#" class="footer-link">Headphones</a>
                    <a href="#" class="footer-link">Smart Watches</a>
                    <a href="#" class="footer-link">Keyboards</a>
                    <a href="#" class="footer-link">Accessories</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h5 class="mb-4">Company</h5>
                    <a href="#" class="footer-link">About Us</a>
                    <a href="#" class="footer-link">Careers</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms</a>
                </div>
                <div class="col-lg-2">
                    <h5 class="mb-4">Contact</h5>
                    <p class="small">support@techstyle.com</p>
                    <p class="small">+1 (555) 000-TECH</p>
                </div>
            </div>
            <div class="pt-5 mt-5 border-top border-secondary text-center">
                <p class="copyright-line small">&copy; <?php echo date('Y'); ?> JP Fashion. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    // Removed translateY from here
                }
            });
        }, observerOptions);

        document.querySelectorAll('.product-card, .feature-card').forEach(el => {
            el.style.opacity = '0';
            // Removed translateY from here
            el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(el);
        });
    </script>
</body>
</html>