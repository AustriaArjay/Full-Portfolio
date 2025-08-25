<?php
$host = "localhost";   // usually localhost
$user = "root";        // your DB username
$pass = "";            // your DB password
$dbname = "portfolio_messages"; // your database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
