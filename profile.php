<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "startsmart";
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Database connection error");
}
mysqli_set_charset($conn, "utf8mb4");
?>
