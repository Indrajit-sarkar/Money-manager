<?php
session_start();
$_SESSION = array();
session_destroy();
header('location:modern-admin-login.php');
exit();
?>