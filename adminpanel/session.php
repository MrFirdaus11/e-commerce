<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// var_dump($_SESSION);
if ($_SESSION['login']==false) {
    header("Location: login.php");
}
?>
