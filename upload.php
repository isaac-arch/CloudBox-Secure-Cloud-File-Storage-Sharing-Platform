<?php include("config/db.php");
if(isset($_POST['upload'])){
 $name=$_FILES['file']['name'];
 $tmp=$_FILES['file']['tmp_name'];
 $path="uploads/".time().$name;
 move_uploaded_file($tmp,$path);
 $uid=$_SESSION['user']['id'];
 $conn->query("INSERT INTO files(user_id,filename,filepath) VALUES('$uid','$name','$path')");
}
?>
<form method="post" enctype="multipart/form-data">
<input type="file" name="file">
<button name="upload">Upload</button>
</form>