<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        // Use prepared statements for security
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Verify password (assuming it's hashed)
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                // Redirect based on role
                if ($user['role'] == "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "Invalid email or password.";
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
    <title>Login - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center-body">
    <div class="form-card">
        <h2>Welcome Back</h2>
        <p style="text-align: center; color: #64748b; margin-bottom: 2rem;">Sign in to your EventFlow account</p>

        <?php if ($message): ?>
            <div style="color: #dc2626; margin-bottom: 1rem; padding: 0.5rem; background: #fef2f2; border-radius: 4px; text-align: center;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login" class="btn" style="width: 100%;">Sign In</button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem;">
            <p style="color: #64748b;">Don't have an account? <a href="register.php" style="color: #3b82f6; text-decoration: none; font-weight: 500;">Sign up</a></p>
        </div>
    </div>
</body>
</html>