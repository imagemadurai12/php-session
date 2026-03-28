<?php

$username = "Ramkumar";
setcookie('username', $username, time() + 60 * 5); //sec,min,hour,days
echo $_COOKIE['username'];
