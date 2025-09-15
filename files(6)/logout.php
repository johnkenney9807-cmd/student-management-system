<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
include 'templates/header.php';
include 'templates/navbar.php';
?>

