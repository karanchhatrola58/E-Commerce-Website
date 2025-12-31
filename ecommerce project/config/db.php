<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'root');
define('DB_NAME', 'ecommerce');

// Create a database connection
 $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define absolute paths
define('ROOT_PATH', dirname(__DIR__));
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('IMAGES_PATH', ROOT_PATH . '/assets/images');

// Dynamically determine the base URL path
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$root_path = str_replace('\\', '/', ROOT_PATH);
$project_url = str_replace($doc_root, '', $root_path);
define('IMAGES_URL', $project_url . '/assets/images'); // URL for browser access
define('LOGO_URL', $project_url . '/assets/logo'); // URL for logo access
?>