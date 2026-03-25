<?php
include "db.php";

$message = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (!in_array($role, ['user', 'organizer', 'admin'])) {
        $message = "Invalid role selected.";
    } else {
        // Check if email already exists
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $message = "Email address already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert_stmt, "ssss", $name, $email, $hashed_password, $role);

            if (mysqli_stmt_execute($insert_stmt)) {
                echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center-body">
    <div class="form-card">
        <h2>Create Account</h2>
        <p style="text-align: center; color: #64748b; margin-bottom: 2rem;">Join EventFlow to discover amazing events</p>

        <?php if ($message): ?>
            <div style="color: #dc2626; margin-bottom: 1rem; padding: 0.5rem; background: #fef2f2; border-radius: 4px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>

            <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

            <input type="password" name="password" placeholder="Password (min. 6 characters)" required>

            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <select name="role" required>
                <option value="">Select Account Type</option>
                <option value="user" <?php echo (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : ''; ?>>Regular User</option>
                <option value="organizer" <?php echo (isset($_POST['role']) && $_POST['role'] == 'organizer') ? 'selected' : ''; ?>>Event Organizer</option>
                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>

            <button type="submit" name="register" class="btn" style="width: 100%;">Create Account</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p style="color: #64748b;">Already have an account? <a href="login.php" style="color: #3b82f6; text-decoration: none; font-weight: 500;">Sign in</a></p>
        </div>
    </div>
</body>
</html>