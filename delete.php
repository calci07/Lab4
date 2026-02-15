<?php
include 'dbconnection.php';
$id = $_GET['id'];
$conn->query("DELETE FROM tblstudents WHERE id=$id");
$_SESSION['message'] = "Student deleted successfully!";
header("Location: index.php");
?>