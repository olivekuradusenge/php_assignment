<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style type="text/css"">
		h1{
			text-align: center;
			text-transform: uppercase;

		}
		label{
			display: block;
			margin-bottom: 20px;
		}
		form{
			text-align: center;

		}
	</style>
</head>
<body>
<h1>SIGN UP ACCOUNT</h1>
<form method="POST">
	<label>user id</label>
	<input type="text" name="user_id"><br>
	<label>user name </label>
	<input type="text" name="username" c>
	<br>
	<label>password</label>
	<input type="password" name="password">
	<br>
	<input type="submit" name="submit" value="save">
</form>

</body>
</html>

<?php
if (isset($_POST['submit'])) {
	
$a=$_POST['user_id'];
$b=$_POST['username'];
$c=$_POST['password'];
$con=mysqli_connect('localhost','root','','company');
$select=mysqli_query($con,"SELECT * FROM user WHERE user_id='$a'");

if (!$select) {
    die("SQL ERROR: " . mysqli_error($con));
}

if(mysqli_num_rows($select)>0)
 {
 	echo"account exist";
 }
else{
		$query=mysqli_query($con,"INSERT INTO USER (user_id,username,password) VALUES('$a','$b','$c')");
 	if($query){
 		echo"accoutn created";
 		header("Location:login.php");
        exit;
 	}

 	else {
    echo "account not created: " . mysqli_error($con);
}
}
}	

?>	
