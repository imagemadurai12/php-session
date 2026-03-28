<?php
session_start();
if ($_SESSION['myuser']) {
    $user = $_SESSION['myuser'];
    echo "<h1> Hello " . $user . "</h1>";
} else {
    header('Location: class-index.php');
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: class-index.php');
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