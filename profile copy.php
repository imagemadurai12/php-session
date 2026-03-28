<?php
//session_start();
if($_COOKIE['myuser'])
{
	$thisUser = $_COOKIE['myuser'];
    echo "<h1> Hello ".$thisUser." </h1>";
}
else
{
	header('Location: index.php');
}


?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
</body>
</html>