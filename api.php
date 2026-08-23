<?php
include 'db.php';

if (!isset($_GET['tag']) || empty($_GET['tag'])) {
    echo "INVALID REQUEST";
    exit();
}

$tag = $_GET['tag'];

// 1. Find student by RFID tag
$student_query = mysqli_query($conn, "SELECT * FROM students WHERE rfid_tag='$tag'");
if (mysqli_num_rows($student_query) == 0) {
    echo "INVALID STUDENT";
    exit();
}

$student = mysqli_fetch_assoc($student_query);
$student_name = $student['student_name'];
$roll_no = $student['roll_no'];

// 2. Current date & time
$curr_date = date("d-m-Y");
$curr_time = date("h:i a");

// 3. Check if attendance exists for this student today
$att_query = mysqli_query($conn, "SELECT * FROM attendance WHERE rfid_tag='$tag' AND date='$curr_date' ORDER BY id DESC LIMIT 1");

if (mysqli_num_rows($att_query) == 0) {
    // No record today → insert new record with in_time
    $hashid = md5(uniqid());
    $insert = mysqli_query($conn, "INSERT INTO attendance (hashid, student_name, roll_no, rfid_tag, in_time, date) 
                                  VALUES ('$hashid', '$student_name', '$roll_no', '$tag', '$curr_time', '$curr_date')");
    if ($insert) {
        echo $student_name."-IN";
        exit();
    } else {
        echo "ERROR! TRY LATER";
        exit();
    }
} else {
    // Record exists → update out_time
    $att_row = mysqli_fetch_assoc($att_query);
    $att_id = $att_row['id'];
    $update = mysqli_query($conn, "UPDATE attendance SET out_time='$curr_time' WHERE id='$att_id'");
    if ($update) {
        echo $student_name."-OUT";
        exit();
    } else {
        echo "ERROR! TRY LATER";
        exit();
    }
}
