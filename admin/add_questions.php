<?php
include("../includes/db.php");
session_start();

// Fetch all available exams for the dropdown
$exams_query = mysqli_query($conn, "SELECT id, exam_title FROM exams");

if(isset($_POST['add'])){
    $exam_id = $_POST['exam_id']; // The ID from the dropdown
    $q = mysqli_real_escape_string($conn, $_POST['question']); 
    $a = mysqli_real_escape_string($conn, $_POST['a']);
    $b = mysqli_real_escape_string($conn, $_POST['b']);
    $c = mysqli_real_escape_string($conn, $_POST['c']);
    $d = mysqli_real_escape_string($conn, $_POST['d']);
    $cor = $_POST['correct']; 
    $diff = $_POST['difficulty'];
    
    $sql = "INSERT INTO questions (exam_id, question, option_a, option_b, option_c, option_d, correct_option, difficulty) 
            VALUES ('$exam_id', '$q', '$a', '$b', '$c', '$d', '$cor', '$diff')";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Question added to Exam ID: $exam_id');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Questions</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="center">
<div class="glass-card" style="width: 550px;">
    <h2>➕ Add Question</h2>
    <form method="POST">
        <label style="display:block; text-align:left; font-size:0.8em; margin-bottom:5px; opacity:0.8;">Select Target Exam:</label>
        <select name="exam_id" required style="margin-bottom: 15px;">
            <?php while($exam = mysqli_fetch_assoc($exams_query)): ?>
                <option value="<?= $exam['id'] ?>"><?= $exam['exam_title'] ?> (ID: <?= $exam['id'] ?>)</option>
            <?php endwhile; ?>
        </select>

        <textarea name="question" placeholder="Enter Question text..." required style="height: 80px;"></textarea>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <input name="a" placeholder="Option A" required>
            <input name="b" placeholder="Option B" required>
            <input name="c" placeholder="Option C" required>
            <input name="d" placeholder="Option D" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
            <select name="correct" required>
                <option value="" disabled selected>Correct Answer</option>
                <option value="a">Option A</option><option value="b">Option B</option>
                <option value="c">Option C</option><option value="d">Option D</option>
            </select>
            <select name="difficulty">
                <option value="easy">Easy</option><option value="medium">Medium</option><option value="hard">Hard</option>
            </select>
        </div>
        <button name="add" class="btn" style="margin-top: 20px;">Save Question</button>
    </form>
    <a href="dashboard.php" style="color:rgba(255,255,255,0.7); text-decoration: none; font-size: 0.8em;">← Back to Dashboard</a>
</div>
</body>
</html>