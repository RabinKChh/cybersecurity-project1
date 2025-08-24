<?php
$host = 'localhost';
$db = 'cybersecurity';  // Make sure this matches your DB name
$user = 'root';
$pass = ''; // XAMPP default is empty

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
