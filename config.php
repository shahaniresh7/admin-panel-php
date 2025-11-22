<?php
session_start();
$conn = new mysqli('localhost','root','','Madmin');
if ($conn->connect_error) { die('DB Error'); }
?>