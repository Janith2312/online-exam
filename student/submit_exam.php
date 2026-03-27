<?php
include("../includes/db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    
    // Check if the hidden field worked
    if (!isset($_POST['exam_id'])) {
        die("Error: Exam ID missing. Go back and refresh the exam page.");
    }
    
    $exam_id = (int)$_POST['exam_id'];
    $score = 0;
    $cheat_count = isset($_POST['cheat_count']) ? (int)$_POST['cheat_count'] : 0;

    // 1. Clear any old data for this attempt
    mysqli_query($conn, "DELETE FROM responses WHERE student_id = $uid AND exam_id = $exam_id");

    // 2. Process answers
    if(isset($_POST['ans']) && is_array($_POST['ans'])) {
        foreach ($_POST['ans'] as $q_id => $ans) {
            $q_id = (int)$q_id;
            $ans = mysqli_real_escape_string($conn, $ans);
            
            // Insert response with the exam_id to satisfy foreign key
            mysqli_query($conn, "INSERT INTO responses (student_id, exam_id, question_id, selected_option) 
                                VALUES ($uid, $exam_id, $q_id, '$ans')");

            // Compare with correct answer
            $q_check = mysqli_query($conn, "SELECT correct_option FROM questions WHERE id=$q_id");
            $q_data = mysqli_fetch_assoc($q_check);
            
            if($q_data && strcasecmp(trim($q_data['correct_option']), trim($ans)) == 0) {
                $score++;
            }
        }
    }

    // 3. Insert final result
    $status = ($cheat_count >= 3) ? "Flagged: Excessive Tab Switching" : "Completed";
    $query = "INSERT INTO results (user_id, exam_id, score, status) VALUES ($uid, $exam_id, $score, '$status')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: result.php");
        exit();
    } else {
        die("Final Result Sync Failed: " . mysqli_error($conn));
    }
}
?>