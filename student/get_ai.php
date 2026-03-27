<?php
include "../includes/ai_explain.php";
if(isset($_POST['q']) && isset($_POST['a'])) {
    echo json_encode(["text" => ai_explain($_POST['q'], $_POST['a'])]);
}
?>