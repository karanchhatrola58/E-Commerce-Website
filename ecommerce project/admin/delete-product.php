<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include_once '../config/db.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view-products.php");
    exit();
}

 $product_id = $_GET['id'];

// Fetch product details to get image name
 $query = "SELECT image FROM products WHERE id = ?";
 $stmt = $conn->prepare($query);
 $stmt->bind_param("i", $product_id);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: view-products.php");
    exit();
}

 $product = $result->fetch_assoc();

// Delete product from database
 $query = "DELETE FROM products WHERE id = ?";
 $stmt = $conn->prepare($query);
 $stmt->bind_param("i", $product_id);

if ($stmt->execute()) {
    // Delete product image if it exists
    if ($product['image'] && file_exists("../assets/images/" . $product['image'])) {
        unlink("../assets/images/" . $product['image']);
    }
    
    $_SESSION['success'] = "Product deleted successfully!";
} else {
    $_SESSION['error'] = "Error: " . $stmt->error;
}

 $stmt->close();
 $conn->close();

header("Location: view-products.php");
exit();
?>