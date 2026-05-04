<?php
session_start();

// If user is logged in
if (isset($_SESSION['user'])) {

    $role = $_SESSION['user']['role'];

    // Redirect based on role
    if ($role == 'student') {
        header("Location: student_dashboard.php");
        exit();
    } 
    elseif ($role == 'company') {
        header("Location: company_dashboard.php");
        exit();
    } 
    elseif ($role == 'admin') {
        header("Location: admin_dashboard.php");
        exit();
    } 
    else {
        // Unknown role → logout for safety
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }

} else {
    // If not logged in → go to login page
    header("Location: login.php");
    exit();
}
?>