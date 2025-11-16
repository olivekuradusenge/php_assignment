<?php

$conn = mysqli_connect('localhost', 'root', '', 'company');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (isset($_GET['delete'])) {
    $emp_id = $_GET['delete'];
    $delete = mysqli_query($conn, "DELETE FROM employee WHERE emp_id='$emp_id'");

    if ($delete) {
        header("Location: display.php?msg=Employee+deleted+successfully");
    } else {
        header("Location: display.php?msg=Error+deleting+employee");
    }
    exit;
}
?>