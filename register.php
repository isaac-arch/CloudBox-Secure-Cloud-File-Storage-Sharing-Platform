<?php include("../config/db.php");
if(isset($_POST['register'])){
 $name=$_POST['name'];
 $email=$_POST['email'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
 header("Location: login.php");
}
?>
<form method="post">
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input name="password" type="password" placeholder="Password">
<button name="register">Register</button>
</form>