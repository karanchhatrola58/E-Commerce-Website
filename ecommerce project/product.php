<?php
session_start();
include_once 'config/db.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'];

// Fetch product details
$query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($product['product_name']); ?> | TechStyle Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #050505;
            --bg-card: #0f0f0f;
            --accent-primary: #6366f1;
            --accent-secondary: #a855f7;
            --text-main: #ffffff;
            --text-muted: #f8f9fa; 
            --glass-bg: rgba(15, 15, 15, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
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
            z-index: 1000;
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

        .nav-link:hover {
            color: var(--text-main) !important;
        }

        /* Product Detail Section */
        .product-detail-section {
            padding: 140px 0 80px;
            background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.05) 0%, transparent 50%);
        }

        .product-image-container {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .product-image {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.6s ease;
        }

        .product-image-container:hover .product-image {
            transform: scale(1.05);
        }

        .product-info-card {
            padding: 40px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            backdrop-filter: blur(10px);
        }

        .product-category {
            color: var(--accent-primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: block;
        }

        .product-title {
            font-size: 3rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .product-price-tag {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
            display: block;
        }

        .product-description {
            color: var(--text-muted);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        /* Booking Form */
        .booking-form-card {
            margin-top: 40px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
        }

        .form-label {
            color: var(--text-main);
            font-weight: 500;
            margin-bottom: 10px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-main);
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            color: var(--text-main);
        }

        .btn-premium {
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            width: 100%;
            border: none;
            cursor: pointer;
        }

        .btn-primary-premium {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-primary-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
            color: white;
        }

        /* Footer */
        footer {
            padding: 80px 0 40px;
            border-top: 1px solid var(--glass-border);
            background: var(--bg-dark);
            color: #ffffff !important;
        }

        .footer-logo {
            height: 60px;
            width: auto;
            margin-bottom: 20px;
            object-fit: contain;
        }

        .footer-link {
            color: #ffffff !important;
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
            margin-right: 15px;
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

        .copyright-line {
            color: #ffffff !important;
            opacity: 0.7;
        }

        /* Responsive Fixes */
        @media (max-width: 991px) {
            .product-title {
                font-size: 2.5rem;
            }
            .product-detail-section {
                padding-top: 100px;
            }
        }

        @media (max-width: 767px) {
            .product-title {
                font-size: 2rem;
            }
            .product-info-card {
                padding: 25px;
                margin-top: 30px;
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
    <nav class="navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="<?php echo LOGO_URL; ?>/New Project (2).svg" alt="TechStyle Logo" class="navbar-logo">
            </a>
            <div class="ms-auto">
                <a href="index.php" class="nav-link"><i class="fas fa-arrow-left me-2"></i> Back to Shop</a>
            </div>
        </div>
    </nav>

    <!-- Product Detail Section -->
    <section class="product-detail-section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <!-- Product Image -->
                <div class="col-lg-6">
                    <div class="product-image-container">
                        <?php 
                            $image_path = IMAGES_URL . '/' . $product['image'];
                            if (empty($product['image'])) {
                                $placeholders = [
                                    'audio' => 'https://images.unsplash.com/photo-1505740428828-423d3c2a488b?auto=format&fit=crop&w=1200&q=80',
                                    'watch' => 'https://images.unsplash.com/photo-1523275335684-323d3c2a488b?auto=format&fit=crop&w=1200&q=80',
                                    'keyboard' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=1200&q=80',
                                    'default' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1200&q=80'
                                ];
                                
                                $name = strtolower($product['product_name']);
                                if (strpos($name, 'audio') !== false || strpos($name, 'headphone') !== false) $image_path = $placeholders['audio'];
                                elseif (strpos($name, 'watch') !== false) $image_path = $placeholders['watch'];
                                elseif (strpos($name, 'keyboard') !== false) $image_path = $placeholders['keyboard'];
                                else $image_path = $placeholders['default'];
                            }
                        ?>
                        <img src="<?php echo $image_path; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                </div>

                <!-- Product Info & Booking Form -->
                <div class="col-lg-6">
                    <div class="product-info-card">
                        <span class="product-category">Premium Tech</span>
                        <h1 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                        <span class="product-price-tag">$<?php echo number_format($product['price'], 2); ?></span>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>

                        <!-- Booking Form -->
                        <div class="booking-form-card">
                            <h3 class="mb-4">Secure Your Order</h3>
                            <form action="order.php" method="post" id="orderForm">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <div class="mb-4">
                                    <label for="customer_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter your name" required>
                                </div>
                                <div class="mb-4">
                                    <label for="mobile_number" class="form-label">Mobile Number</label>
                                    <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter your phone number" required>
                                </div>
                                <button type="submit" class="btn-premium btn-primary-premium">
                                    Place Order Now <i class="fas fa-shopping-bag ms-2"></i>
                                </button>
                            </form>
                        </div>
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
                    <div class="d-flex mt-4">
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
</body>
</html>