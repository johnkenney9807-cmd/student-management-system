<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'main_admin') header("Location: dashboard_admin.php");
    elseif ($_SESSION['role'] === 'sub_admin') header("Location: dashboard_subadmin.php");
    elseif ($_SESSION['role'] === 'student') header("Location: dashboard_student.php");
    exit;
}
header("Location: login.php");
exit;
?>