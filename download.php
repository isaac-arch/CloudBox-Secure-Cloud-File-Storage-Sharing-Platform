<?php include("config/db.php");
if(isset($_GET['id'])){
 $f=$conn->query("SELECT * FROM files WHERE id=".$_GET['id'])->fetch_assoc();
 readfile($f['filepath']);
}
if(isset($_GET['token'])){
 $f=$conn->query("SELECT * FROM files WHERE shared_token='".$_GET['token']."'")->fetch_assoc();
 readfile($f['filepath']);
}