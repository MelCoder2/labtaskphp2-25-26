<?php
$host = "localhost";
$user = "root";
$pass = "hospital";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$Conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected Successfully!";
?>