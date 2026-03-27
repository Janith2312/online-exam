<?php
include "../includes/db.php";
session_start();

// Redirect if not admin
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Match these to your <input name="...">
    $title = mysqli_real_escape_string($conn, $_POST['exam_title']);
    $duration = (int)$_POST['duration_minutes'];
    $admin_id = $_SESSION['user_id']; // Ensure this was set during login

    // 2. Match these to your PHPMyAdmin Column Names: exam_title, duration_minutes, created_by
    $sql = "INSERT INTO exams (exam_title, total_questions, duration_minutes, created_by) 
            VALUES ('$title', 100, '$duration', '$admin_id')";

    if (mysqli_query($conn, $sql)) {
        $msg = "✅ Exam '$title' created successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn); // This will show the exact SQL error
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Exam</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="center">
    <div class="glass-card">
        <h2>Create New Exam</h2>
        <form method="POST" action="create_exam.php">
            <input type="text" name="exam_title" placeholder="Exam Title (e.g., Sample Exam)" required>
            <input type="number" name="duration_minutes" placeholder="Duration in Minutes" required>
            <button type="submit" class="btn">Create Exam</button>
        </form>

        <?php if(!empty($msg)) echo "<p style='margin-top:15px; font-weight:bold;'>$msg</p>"; ?>
        
        <br><a href="dashboard.php" style="color:#fff; text-decoration:none; font-size:0.9em;">← Back to Dashboard</a>
    </div>
</body>
</html>