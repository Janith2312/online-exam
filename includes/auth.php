<?php
session_start();
// If the user_id is not set in the session, kick them back to login
if(!isset($_SESSION['user_id'])){
    header("Location: ../student/login.php");
    exit();
}
?>