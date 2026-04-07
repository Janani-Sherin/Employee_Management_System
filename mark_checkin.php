<?php
date_default_timezone_set('Asia/Kolkata');
include("db.php");

$id = $_GET['id'];
$date = date("Y-m-d");
$time = date("H:i:s");

// Check if already checked in
$check = $conn->query("SELECT * FROM attendance WHERE employee_id='$id' AND date='$date'");

if($check->num_rows == 0) {

    $sql = "INSERT INTO attendance (employee_id, check_in, date)
            VALUES ('$id', '$time', '$date')";

    if($conn->query($sql) === TRUE) {
        header("Location: check_in.php");
    }

} else {
    echo "<script>alert('Already Checked In!'); window.location='check_in.php';</script>";
}
?>