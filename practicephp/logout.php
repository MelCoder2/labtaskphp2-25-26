<?php
session_start();

$_SESSION = [];

session_destroy();

setcookie("PHPSEESID", "", time() -3600, "/");

header("location: login.php");
exit();

?>