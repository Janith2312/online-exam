<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .dashboard-container { display: flex; flex-direction: column; align-items: center; width: 100%; max-width: 800px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; width: 100%; margin-top: 30px; }
        .nav-card { 
            background: rgba(255, 255, 255, 0.1); 
            padding: 30px; 
            border-radius: 15px; 
            text-decoration: none; 
            color: white; 
            text-align: center; 
            transition: 0.3s; 
            border: 1px solid rgba(255,255,255,0.1);
            font-weight: bold;
            font-size: 1.1em;
        }
        .nav-card:hover { 
            background: rgba(255, 255, 255, 0.2); 
            transform: translateY(-5px); 
            border-color: rgba(255,255,255,0.4);
        }
        .logout-link { margin-top: 40px; color: #ff5252; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body class="center">
    <div class="glass-card dashboard-container">
        <h1>Admin Control Panel</h1>
        <p style="opacity: 0.8;">Welcome back, Janith Rajuri</p>
        
        <div class="grid">
            <a href="create_exam.php" class="nav-card">📝<br><br>Create Exam</a>
            <a href="add_questions.php" class="nav-card">❓<br><br>Add Questions</a>
            <a href="view_results.php" class="nav-card">📊<br><br>View Results</a>
        </div>
        
        <a href="../logout.php" class="logout-link">Logout System</a>
    </div>
</body>
</html>