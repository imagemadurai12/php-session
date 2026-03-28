<?php

  $actualUser = "image";
  $actualpwd = "image123";
  $errorMsg = "";
  $isError = false;

  if(isset($_POST['signin']))
  {
	  $user = $_POST['username'];
	  $pwd = $_POST['pwd'];
	  if($user == $actualUser)
	  {
		  if($pwd == $actualpwd)
		  {
			  //session_start();
			  //$_SESSION['myuser'] = $user;
			  setcookie("myuser",$user,time()+60*60); //current time in seconds from Jan 1, 1970, 00:00:00 - Unix Epoch 
			  header('Location: profile.php'); //Redirect
			  
		  }
		  else
		  {
			  // Password is incorrect
			  $errorMsg = "Password is incorrect";
			  $isError = true;
		  }
	  }
	  else
	  {
		  //Username is not valid
		  $errorMsg = "Username is not valid";
		  $isError = true;
	  }
  }

?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
<style>
 .container
	{
		width: 700px;
		padding: 20px;
		margin: 0px auto;
	}
 input[type=text], input[type=password]
	{
		width: 100%;
		height: 30px;
		margin-bottom: 20px;
		text-indent: 10px;
	}
 .error
	{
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
	  if(isset($_POST['signin'])) 
		  if($isError) 
			  echo "<div class = 'error'>".$errorMsg."</div>";  
 ?>
  <form method = "POST">
	 <label> Username </label><br/>
	 <input type = "text" placeholder = "Eg. John Doe" name = "username" /> <br/>
	 <label> Password </label><br/>
	 <input type = "password" placeholder = "Enter your password" name = "pwd" />
	 <br/> <br/>
	 <input type = "submit" name = "signin" value = "Sign In" />
	 <input type = "reset"  value = "Clear" />
  </form>	
</div>
</body>
</html>