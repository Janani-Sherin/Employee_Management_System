<?php

if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // Localhost (XAMPP)
    $conn = new mysqli("localhost", "root", "", "employee_db");
} else {
    // Live server (InfinityFree)
    $conn = new mysqli("sql307.infinityfree.com", "if0_41508677", "samudhra123", "if0_41508677_employee_db");
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>