<?php
include 'dbconnection.php';


$search = isset($_GET['search']) ? $_GET['search'] : '';


$sql = "SELECT * FROM tblstudents WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR course LIKE ?";
$stmt = $conn->prepare($sql);


$searchTerm = "%" . $search . "%";


$stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);


$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this student?")) {
                window.location.href = 'delete.php?id=' + id;
            }
        }
    </script>
    <style>
       
        body { background-color: #f8f9fa; } 
        .container { margin-top: 30px; }
        .table th, .table td { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Student List</h2>
        
        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <form method="GET" class="mb-3 d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search students..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <a href="addrec.php" class="btn btn-success mb-3">Add Student</a>

        <table class="table table-striped table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
            <?php 
           
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">Delete</button>
                        </td>
                    </tr>
                <?php } 
            } else {
                echo "<tr><td colspan='6' class='text-center'>No students found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>