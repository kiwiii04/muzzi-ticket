<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "muzzi_tickets";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// ✅ No echo message — stays silent when successful
?>
