<?php
$actusername = "jkjk";
$actpassword = "123456";
$error_msg = "";
$is_error = FALSE;
if (isset($_POST['signin'])) {

	$username = $_POST['uname'];
	$password = $_POST['pwd'];

	if ($username == $actusername) {
		if ($password == $actpassword) {
			session_start();
			$_SESSION['myuser'] = $username;
			header('Location:profile.php');
		} else {
			$error_msg = "Invalid Password";
			$is_error = TRUE;
		}
	} else {
		$error_msg = "Invalid Username";
		$is_error = TRUE;
	}
}

?>

<!doctype html>
<html>

<head>
	<meta charset="utf-8">
	<title>Untitled Document</title>
	<style>
		.container {
			width: 700px;
			padding: 20px;
			margin: 0px auto;
		}

		input[type=text],
		input[type=password] {
			width: 100%;
			height: 30px;
			margin-bottom: 20px;
			text-indent: 10px;
		}

		.error {
			background-color: #FAA;
			color: #700;
			padding: 5px 10px;
			margin-bottom: 10px;
		}
	</style>
</head>

<body>
	<div class="container">
		<?php

		if (isset($_POST['signin'])) {
			if (isset($is_error)) {
				echo "<div class='error'>" . $error_msg . "</div>";
			}
		}
		?>
		<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">

			<label> Username </label><br />

			<input type="text" placeholder="Eg. John Doe" name="uname" value="<?php if (isset($username)) {
																					echo $username;
																				} ?>" /> <br />

			<label> Password </label><br />
			<input type="password" placeholder="Enter your password" name="pwd" value="<?php if (isset($password)) {
																							echo $password;
																						} ?>" />
			<br /> <br />

			<input type="submit" name="signin" value="Sign In" />
			<input type="reset" value="Clear" />
		</form>
	</div>
</body>

</html>