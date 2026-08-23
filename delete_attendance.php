<?php
include 'db.php';
if(isset($_GET['hashid'])){
    $hashid = $_GET['hashid'];
    mysqli_query($conn, "DELETE FROM attendance WHERE hashid='$hashid'");
}
header("Location: dashboard.php");
exit();
