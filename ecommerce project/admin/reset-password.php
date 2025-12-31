<?php
// Database connection
include_once '../config/db.php';

// The password you want to set
 $password = 'admin123';

// Generate a secure hash
 $hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br>";

// Update the admin password in the database
 $username = 'admin';
 $query = "UPDATE admins SET password = ? WHERE username = ?";
 $stmt = $conn->prepare($query);
 $stmt->bind_param("ss", $hash, $username);

if ($stmt->execute()) {
    echo "<br>Password updated successfully!";
} else {
    echo "<br>Error updating password: " . $stmt->error;
}

 $stmt->close();
 $conn->close();
?>