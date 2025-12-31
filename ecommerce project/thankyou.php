<?php
session_start();

// Check if user came from order page
if (!isset($_SESSION['success'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Simple E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">JP Fashion</a>
            <div class="ms-auto">
                <a href="admin/login.php" class="btn btn-outline-light">Admin Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24">
                                <defs>
                                    <linearGradient id="greenGlow" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#22c55e"/>
                                        <stop offset="100%" stop-color="#16a34a"/>
                                    </linearGradient>
                                </defs>

                                <!-- Outer Circle -->
                                <circle cx="12" cy="12" r="10" fill="url(#greenGlow)"/>

                                <!-- Check Mark -->
                                <path d="M7 12.5l3 3 7-7"
                                      fill="none"
                                      stroke="#ffffff"
                                      stroke-width="2.8"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h1 class="mb-3">Thank You!</h1>
                        <p class="lead mb-4"><?php echo $_SESSION['success']; ?></p>
                        <p>We will contact you soon regarding your product.</p>
                        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5 fixed-bottom">
        <p>&copy; <?php echo date('Y'); ?> JP Fashion. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Clear the session message
unset($_SESSION['success']);
?>