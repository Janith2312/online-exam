<?php
session_start();
include "../includes/db.php";
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Exam Instructions</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .inst-box { max-width: 700px; margin: 50px auto; padding: 40px; border-top: 5px solid #6a11cb; }
        .rule-card { background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; margin: 20px 0; text-align: left; }
        .warning { color: #ff5252; font-weight: bold; border-left: 3px solid #ff5252; padding-left: 10px; }
    </style>
</head>
<body class="center">
    <div class="glass-card inst-box">
        <h2 style="color: #6a11cb;">System Check & Instructions</h2>
        <div class="rule-card">
            <p>1. <b>Total Questions:</b> 30 Multiple Choice Questions.</p>
            <p>2. <b>Time:</b> You have 30 minutes to complete the test.</p>
            <p class="warning">3. <b>Proctoring Rule:</b> Switching tabs or minimizing the window more than 3 times will automatically FLAG your exam for cheating.</p>
            <p>4. <b>Submission:</b> Ensure you click "Submit Exam" before the timer hits zero.</p>
        </div>
        <a href="exam.php" class="btn-small" style="width:100%; display:block; text-decoration:none; text-align:center;">I Understand, Start Exam</a>
    </div>

    <script>
        // Pre-warm the Hugging Face model in the background
        fetch('chat_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=warmup'
        });
    </script>
</body>
</html>