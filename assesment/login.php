<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="mn.css">
</head>
<body>
<center>
<h1>login into your account</h1><br><button>
	<form method="POST">
		
		
		<label>user name</label><input type="text" name="username" ><br><br>
		<label>password</label><input type="password" name="password" ><br><br>
		<input type="submit" name="create"  value="LOGIN"><br><br>
		if you don't have account make<br><br><br><a href="account.php">create</a></button></form></button>
</button></center>
</body>
</html>
<?php

session_start();
if (isset($_POST['create'])) {
$b=$_POST['username'];
	$c=$_POST['password'];
	$con=mysqli_connect('localhost','root','','company');
	$query=mysqli_query($con,"select * from user where username='$b' and password='$c'");
	if (mysqli_num_rows($query)>0)
	 {
	$_SESSION['username']=$b;
		$_SESSION['password']=$c;
		header("insert.php");
	}
	else{
		?>
		<script>alert("incorrect username and password");</script><?php

	}
}
?>