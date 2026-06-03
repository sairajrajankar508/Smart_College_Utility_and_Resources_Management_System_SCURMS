<?php
$conn = mysqli_connect("localhost:3307", "root", "", "scurms_db");
mysqli_report(MYSQLI_REPORT_OFF);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
