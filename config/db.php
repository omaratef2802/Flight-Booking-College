<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "flight_booking");
if (!$conn) {
    die("Database connection failed. Start MySQL in XAMPP and check config/db.php: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set("Africa/Cairo");
?>