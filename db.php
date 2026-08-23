<?php
$servername = "localhost";
$username = "u155978661_rfid_logger"; // your DB username
$password = "kkG12MLB4!A";     // your DB password
$dbname = "u155978661_rfid_logger";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
date_default_timezone_set("Asia/Kolkata");
?>
