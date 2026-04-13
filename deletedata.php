<?php
require_once "conn.php";

// CHECK IF ID EXISTS
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// DELETE QUERY
$sql = "DELETE FROM results WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
