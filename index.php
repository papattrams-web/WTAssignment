<?php
session_start();

// 1. If user is logged in, send to the correct dashboard inside Pages/
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'faculty') {
        header("Location: Pages/faculty_dashboard.php");
    } else {
        header("Location: Pages/student_dashboard.php");
    }
    exit;
}

// 2. If not logged in, send to login page inside Pages/
header("Location: Pages/login.php");
exit;
?>