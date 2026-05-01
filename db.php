<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "islamic_policy";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>