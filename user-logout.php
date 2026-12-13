<?php
session_start();

if (isset($_GET["logout"])) {
    $_SESSION = array();
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-42000, '/');
    }
    session_destroy();
    header("Location: index.php");
    exit();
}
header("Location: user-login.php");
exit();
?>