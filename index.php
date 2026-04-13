<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<h1 class="text-center my-4">PHP CRUD Operations with MySQL</h1>

<!-- ADD FORM -->
<div class="container">
    <form action="adddata.php" method="post">

        <div class="row">

            <div class="col-lg-4">
                <label>Student Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-lg-3">
                <label>Grade Level</label>
                <select name="grade" class="form-control" required>
                    <option value="">Select Grade Level</option>
                    <option value="grade6">Grade 6</option>
                    <option value="grade7">Grade 7</option>
                    <option value="grade8">Grade 8</option>
                    <option value="grade9">Grade 9</option>
                    <option value="grade10">Grade 10</option>
                </select>
            </div>

            <div class="col-lg-3">
                <label>Marks</label>
                <input type="number" name="marks" class="form-control" required>
            </div>

            <div class="col-lg-2 d-grid align-items-end">
                <button type="submit" name="submit" class="btn btn-primary">Add</button>
            </div>

        </div>

    </form>
</div>

<!-- TABLE -->
<div class="container mt-5">

<table class="table table-dark table-hover">

    <thead>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Grade Level </th>
            <th>Marks</th>
            <th>View</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>

    <tbody>

        <?php
        require_once "conn.php";

        $sql_query = "SELECT * FROM results";
        $result = $conn->query($sql_query);

        while ($row = $result->fetch_assoc()) {

            $Id = $row['id'];
            $Name = $row['name'];
            $Grade = $row['class'];
            $Marks = $row['marks'];
        ?>

        <tr>
            <td><?php echo $Id; ?></td>
            <td><?php echo $Name; ?></td>
            <td><?php echo $Grade; ?></td>
            <td><?php echo $Marks; ?></td>

            <!-- VIEW BUTTON -->
            <td>
                <a href="viewdata.php?id=<?php echo $Id; ?>" class="btn btn-info btn-sm">
                    <i class="fa-solid fa-eye"></i> View
                </a>
            </td>

            <!-- EDIT BUTTON -->
            <td>
                <a href="updatedata.php?id=<?php echo $Id; ?>" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
            </td>

            <!-- DELETE BUTTON -->
            <td>
                <a href="deletedata.php?id=<?php echo $Id; ?>" 
                   class="btn btn-danger btn-sm"
                    onclick="return confirm('?')">
                    <i class="fa-solid fa-trash"></i> Delete
                </a>
            </td>

        </tr>

        <?php } ?>

    </tbody>

</table>

</div>

</body>
</html>
