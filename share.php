<?php include("config/db.php");
$id=$_GET['id'];
$token=md5(time().$id);
$conn->query("UPDATE files SET shared_token='$token' WHERE id=$id");
echo "Share Link: http://localhost/cloudbox/download.php?token=$token";