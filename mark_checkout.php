<?php
date_default_timezone_set('Asia/Kolkata');
include("db.php");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$date = date("Y-m-d");
$time = date("H:i:s");

// Check if employee exists
$check_emp = $conn->query("SELECT * FROM employees WHERE id='$id'");
if($check_emp->num_rows == 0){
    die("Employee not found!");
}

// Check if check-in already exists today
$check = $conn->query("SELECT * FROM attendance WHERE employee_id='$id' AND date='$date'");

if($check->num_rows > 0) {

    // Update check-out time
    $sql = "UPDATE attendance 
            SET check_out='$time' 
            WHERE employee_id='$id' AND date='$date'";

    if($conn->query($sql) === TRUE) {
        header("Location: check_in.php");
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    echo "<script>alert('Check-in not done yet!'); window.location='check_in.php';</script>";
}
?>