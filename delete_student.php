<?php
include 'db.php';
if(isset($_GET['hashid'])){
    $hashid = $_GET['hashid'];
    mysqli_query($conn, "DELETE FROM students WHERE hashid='$hashid'");
}
header("Location: dashboard.php");
exit();
