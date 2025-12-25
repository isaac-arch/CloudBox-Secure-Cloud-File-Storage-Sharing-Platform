<?php include("config/db.php");
$uid=$_SESSION['user']['id'];
$res=$conn->query("SELECT * FROM files WHERE user_id=$uid");
while($f=$res->fetch_assoc()){
 echo "<p>{$f['filename']}
 <a href='download.php?id={$f['id']}'>Download</a>
 <a href='share.php?id={$f['id']}'>Share</a>
 </p>";
}
?>