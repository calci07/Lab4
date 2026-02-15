<?php
include 'dbconnection.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tblstudents WHERE id=$id");
$student = $result->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    if (empty($name) || empty($email) || empty($phone) || empty($course)) {
        $_SESSION['message'] = "All fields are required!";
    } else {
        $conn->query("UPDATE tblstudents SET name='$name', email='$email', phone='$phone', course='$course' WHERE id=$id");
        $_SESSION['message'] = "Student updated successfully!";
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <form method="POST">
        Name: <input type="text" name="name" value="<?= $student['name'] ?>" required><br>
        Email: <input type="email" name="email" value="<?= $student['email'] ?>" required><br>
        Phone: <input type="text" name="phone" value="<?= $student['phone'] ?>" required><br>
        Course: <input type="text" name="course" value="<?= $student['course'] ?>" required><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>