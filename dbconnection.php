<?php
$host = 'localhost:3307';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$dbname = 'dbsis';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start(); // Starts the session for messages
?>