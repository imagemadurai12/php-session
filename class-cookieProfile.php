<?php
session_start();
if ($_COOKIE['username']) {
    $user = $_COOKIE['username'];
    echo "<h1> Hello " . $user . "</h1>";
} else {
    header('Location: class-cookie.php');
}
if (isset($_POST['logout'])) {
    setcookie('username', "", time() - 60 * 1);
    header('Location: class-cookie.php');
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="submit" value="LOGOUT" name="logout">
    </form>
</body>

</html>