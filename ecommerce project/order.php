<?php
session_start();
include_once 'config/db.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $product_id = $_POST['product_id'];
    $customer_name = $_POST['customer_name'];
    $mobile_number = $_POST['mobile_number'];
    
    // Validate input
    if (empty($product_id) || empty($customer_name) || empty($mobile_number)) {
        $_SESSION['error'] = "Please fill all required fields.";
        header("Location: product.php?id=" . $product_id);
        exit();
    }
    
    // Insert order into database
    $query = "INSERT INTO orders (product_id, customer_name, mobile_number) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $product_id, $customer_name, $mobile_number);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Your product has been booked successfully!";
        header("Location: thankyou.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
        header("Location: product.php?id=" . $product_id);
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>