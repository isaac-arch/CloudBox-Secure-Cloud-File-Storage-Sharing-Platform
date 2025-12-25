<?php include("config/db.php"); ?>
<h2>Welcome <?= $_SESSION['user']['name'] ?></h2>
<a href="upload.php">Upload File</a>
<a href="files.php">My Files</a>
<a href="auth/logout.php">Logout</a>