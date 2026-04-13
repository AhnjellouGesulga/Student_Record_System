<?php
require_once "conn.php";

// CHECK ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// FETCH DATA
$sql = "SELECT * FROM results WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Student Details</h2>

    <div class="card">
        <div class="card-body">

            <h4>Name: <?php echo $row['name']; ?></h4>
            <h4>Grade: <?php echo $row['class']; ?></h4>
            <h4>Marks: <?php echo $row['marks']; ?></h4>

            <a href="index.php" class="btn btn-secondary mt-3">Back</a>

        </div>
    </div>

</div>

</body>
</html>
