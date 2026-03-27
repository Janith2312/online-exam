<?php
include("../includes/db.php");
session_start();

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    // Direct string comparison for plain-text database passwords
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass' AND role='student'";
    $result = mysqli_query($conn, $sql);
    
    if($result && mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['student_name'] = $user['name'];
        
        // UPDATED: Redirect to instructions instead of jumping straight to the exam
        header("Location: instructions.php"); 
        exit();
    } else {
        $error = "Invalid Credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login | Online Exam</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="center">
    <div class="glass-card" style="width: 400px; padding: 40px; text-align: center;">
        <h2 style="margin-bottom: 30px; letter-spacing: 1px;">STUDENT LOGIN</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="College Email" required style="width: 100%; margin-bottom: 15px; padding: 12px; border-radius: 8px; border: none; background: rgba(255,255,255,0.1); color: white;">
            <input type="password" name="password" placeholder="Password" required style="width: 100%; margin-bottom: 25px; padding: 12px; border-radius: 8px; border: none; background: rgba(255,255,255,0.1); color: white;">
            <button name="login" class="btn" style="width: 100%; font-weight: bold; cursor: pointer;">Login to Exam</button>
            <?php if(isset($error)): ?>
                <p style="color: #ff5252; margin-top: 20px; font-weight: bold;"><?= $error ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>