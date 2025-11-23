<?php
$host = "localhost";
$user = "root";      // XAMPP default
$pass = "";          // agar password hai to yahan likho
$db   = "hospital";       // tumhara database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
