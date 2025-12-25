<?php
$conn = new mysqli("localhost", "root", "", "cloudbox");
if ($conn->connect_error) die("DB Error");
session_start();
?>