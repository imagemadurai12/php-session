<?php
session_start();
if ($_SESSION['myuser']) {
	$user = $_SESSION['myuser'];
	echo "<h1>Hello $user</h1>";
} else {
	header('Location:index.php');
}

if(isset($_POST['logout']))
{
	session_destroy();
	header('Location:index.php');
}
?>

<!doctype html>
<html>

<head>
	<meta charset="utf-8">
	<title>Untitled Document</title>
</head>

<body>
	<form action="" method="post">
		<input type="submit" name="logout" value="LOGOUT">
	</form>
</body>

</html>