<?php include("../config/db.php");
if(isset($_POST['login'])){
 $email=$_POST['email'];
 $pass=$_POST['password'];
 $res=$conn->query("SELECT * FROM users WHERE email='$email'");
 $u=$res->fetch_assoc();
 if(password_verify($pass,$u['password'])){
  $_SESSION['user']=$u;
  header("Location: ../dashboard.php");
 }
}
?>
<form method="post">
<input name="email">
<input name="password" type="password">
<button name="login">Login</button>
</form>