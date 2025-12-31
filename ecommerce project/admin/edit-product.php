<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include_once '../config/db.php';
include_once 'helpers/image_upload.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view-products.php");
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
    header("Location: view-products.php");
    exit();
}

 $product = $result->fetch_assoc();

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);
    
    // Validate required fields
    if (empty($product_name) || $price <= 0) {
        $error = "Product name and valid price are required.";
    } else {
        $image = $product['image']; // Keep current image by default
        
        // Handle image upload if new image is provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_result = handleImageUpload('image', IMAGES_PATH, $product['image']);
            
            if ($upload_result['success']) {
                $image = $upload_result['filename'];
            } else {
                $error = $upload_result['message'];
            }
        }
        
        // If no error, update product in database
        if (!isset($error)) {
            $query = "UPDATE products SET product_name = ?, price = ?, image = ?, description = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sdssi", $product_name, $price, $image, $description, $product_id);
            
            if ($stmt->execute()) {
                $success = "Product updated successfully!";
                // Refresh product data
                $query = "SELECT * FROM products WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();
            } else {
                $error = "Database error: " . $stmt->error;
            }
            
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin Panel</title>
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
        }
        .current-image {
            max-width: 150px;
            max-height: 150px;
            border: 1px solid #ddd;
            padding: 5px;
            margin-bottom: 10px;
        }
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        .file-upload-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        .file-upload-label {
            display: block;
            padding: 10px 15px;
            background: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }
        .file-upload-label:hover {
            background: #e9ecef;
        }
        .upload-info {
            margin-top: 10px;
            font-size: 0.875rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="../index.php" class="nav-link">View Website</a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="logout.php" role="button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="dashboard.php" class="brand-link">
            <span class="brand-text font-weight-light">E-Commerce Admin</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <a href="#" class="d-block text-white"><?php echo $_SESSION['admin_username']; ?></a>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="add-product.php" class="nav-link">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Add Product</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="view-products.php" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>View Products</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="view-orders.php" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>View Orders</p>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Product</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="view-products.php">Products</a></li>
                            <li class="breadcrumb-item active">Edit Product</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Product Information</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($success)): ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form action="edit-product.php?id=<?php echo $product_id; ?>" method="post" enctype="multipart/form-data" id="productForm">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="product_name">Product Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="product_name" name="product_name" 
                                                       value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="price">Price ($) <span class="text-danger">*</span></label>
                                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" 
                                                       value="<?php echo htmlspecialchars($product['price']); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="image">Product Image</label>
                                        
                                        <!-- Current Image -->
                                        <div class="mb-3">
                                            <label class="form-label">Current Image:</label><br>
                                            <img src="<?php echo IMAGES_URL . '/' . htmlspecialchars($product['image']); ?>" 
                                                 class="current-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                                        </div>
                                        
                                        <!-- New Image Upload -->
                                        <label class="form-label">Upload New Image (optional):</label>
                                        <div class="file-upload-wrapper">
                                            <label for="image" class="file-upload-label">
                                                <i class="fas fa-cloud-upload-alt"></i> Choose New Image
                                            </label>
                                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                        </div>
                                        <div class="upload-info">
                                            <i class="fas fa-info-circle"></i> Allowed formats: JPG, PNG, GIF, WEBP (Max size: 5MB)<br>
                                            <small>Leave empty to keep current image</small>
                                        </div>
                                        <img id="preview" class="preview-image" alt="New image preview" style="display:none;">
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Product
                                        </button>
                                        <a href="view-products.php" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
        <div class="float-right d-none d-sm-block">
            <b>Version</b> 1.0.0
        </div>
        <strong>Copyright &copy; <?php echo date('Y'); ?> JP Fashion.</strong> All rights reserved.
    </footer>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
 $(document).ready(function() {
    // Preview new image before upload
    $('#image').change(function(e) {
        var file = e.target.files[0];
        var reader = new FileReader();
        
        reader.onload = function(e) {
            $('#preview').attr('src', e.target.result).show();
        }
        
        if (file) {
            reader.readAsDataURL(file);
            $('.file-upload-label').html('<i class="fas fa-check"></i> ' + file.name);
        }
    });
    
    // Form validation
    $('#productForm').submit(function(e) {
        var productName = $('#product_name').val().trim();
        var price = $('#price').val();
        var imageFile = $('#image')[0].files[0];
        
        if (productName === '') {
            alert('Please enter a product name');
            e.preventDefault();
            return false;
        }
        
        if (price === '' || parseFloat(price) <= 0) {
            alert('Please enter a valid price');
            e.preventDefault();
            return false;
        }
        
        // Check file size if new image is selected
        if (imageFile && imageFile.size > 5 * 1024 * 1024) {
            alert('Image size must be less than 5MB');
            e.preventDefault();
            return false;
        }
    });
});
</script>
</body>
</html>