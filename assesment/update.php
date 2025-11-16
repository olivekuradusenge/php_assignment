<?php
$conn = mysqli_connect('localhost', 'root', '', 'company');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (!isset($_GET['update'])) {
    die("");
}

$emp_id = $_GET['update'];

$result = mysqli_query($conn, "SELECT * FROM employee WHERE emp_id='$emp_id'");
if (!$result || mysqli_num_rows($result) == 0) {
    die("kura");
}

$row = mysqli_fetch_assoc($result);


if (isset($_POST['submit'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);

    $update_query = "UPDATE employee 
                     SET firstname='$firstname', lastname='$lastname', role='$role' 
                     WHERE emp_id='$emp_id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: display.php?msg=Employee+updated+successfully");
        exit;
    } else {
        echo "Error updating employee: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Employee</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            margin: 0 auto;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        input[type="submit"] {
            margin-top: 15px;
            padding: 10px;
            background: #28a745;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>Update Employee</h2>

<form method="POST">
    <label>Firstname:</label>
    <input type="text" name="firstname" value="<?php echo htmlspecialchars($row['firstname']); ?>" required>

    <label>Lastname:</label>
    <input type="text" name="lastname" value="<?php echo htmlspecialchars($row['lastname']); ?>" required>

    <label>Role:</label>
    <input type="text" name="role" value="<?php echo htmlspecialchars($row['role']); ?>" required>

    <input type="submit" name="submit" value="Update">
</form>

<div style="text-align:center;">
    <a href="display.php">Back to Employee List</a>
</div>

</body>
</html>
