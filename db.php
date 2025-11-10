<?php
$servername = "localhost";
$username = "root"; // XAMPP default
$password = ""; // leave empty unless you set one
$dbname = "login_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
