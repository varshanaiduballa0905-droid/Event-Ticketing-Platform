<?php
include "db.php";

// Create admin user
$name = "Admin User";
$email = "admin@eventflow.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=?, password=?, role=?");
mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $password, $role, $name, $password, $role);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>✅ Admin user created successfully!</h2>";
    echo "<p><strong>Email:</strong> admin@eventflow.com</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><a href='login.php'>Click here to login</a></p>";
} else {
    echo "<h2>❌ Error creating admin user</h2>";
    echo "<p>" . mysqli_error($conn) . "</p>";
}

mysqli_stmt_close($stmt);
?>