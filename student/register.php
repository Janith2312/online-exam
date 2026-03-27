<form method="POST">
<input name="name" placeholder="Name" required>
<input name="email" placeholder="College Email" required>
<input name="password" type="password" required>
<button name="register">Register</button>
</form>

<?php
include("../includes/db.php");
if(isset($_POST['register'])){
 $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
 mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$_POST[name]','$_POST[email]','$pass','student')");
}
?>
