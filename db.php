<?php
$conn = mysqli_connect("localhost", "root", "", "blaq_falconz_db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
session_start();
?>