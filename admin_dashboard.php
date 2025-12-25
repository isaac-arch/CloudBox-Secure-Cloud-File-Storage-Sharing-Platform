<?php include("../config/db.php");
$res=$conn->query("SELECT * FROM users");
while($u=$res->fetch_assoc()){
 echo $u['email']."<br>";
}