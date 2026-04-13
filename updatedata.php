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

$name = $row['name'];
$grade = $row['class']; // FIXED HERE
$marks = $row['marks'];


// UPDATE DATA
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $marks = $_POST['marks'];

    $update_sql = "UPDATE results 
                   SET name='$name', class='$grade', marks='$marks' 
                   WHERE id=$id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <h2>Edit Student</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo $name; ?>" required>
        </div>

        <div class="mb-3">
            <label>Grade Level</label>
            <select name="grade" class="form-control" required>

                <option value="Grade 6" <?php if($grade=="Grade 6") echo "selected"; ?>>Grade 6</option>
                <option value="Grade 7" <?php if($grade=="Grade 7") echo "selected"; ?>>Grade 7</option>
                <option value="Grade 8" <?php if($grade=="Grade 8") echo "selected"; ?>>Grade 8</option>
                <option value="Grade 9" <?php if($grade=="Grade 9") echo "selected"; ?>>Grade 9</option>
                <option value="Grade 10" <?php if($grade=="Grade 10") echo "selected"; ?>>Grade 10</option>

            </select>
        </div>

        <div class="mb-3">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control"
                   value="<?php echo $marks; ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Back</a>

    </form>
</div>

</body>
</html>
