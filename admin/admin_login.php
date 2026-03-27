<?php
session_start();
include "../includes/db.php";

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Find the admin by email and check plain-text password directly
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['admin'] = $user['email'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        // To help you debug, let's see if the email exists at all
        $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($checkEmail) == 0) {
            $error = "Admin Email not found";
        } else {
            $error = "Invalid Password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="glass-card">
        <h2>Admin Login</h2>
        <form method="POST" action="admin_login.php">
            <input type="email" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Login</button>
            
            <?php if(!empty($error)): ?>
                <p style="color: #ff5252; text-align: center; margin-top: 15px; font-weight: bold;">
                    <?= $error ?>
                </p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>