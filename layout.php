<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Placement System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- DARK MODE LOAD -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }
});
</script>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4><i class="bi bi-mortarboard-fill"></i> Placement</h4>

    <a href="student_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="jobs.php"><i class="bi bi-briefcase"></i> Jobs</a>
    <a href="applications.php"><i class="bi bi-file-text"></i> Applications</a>
    <a href="profile.php"><i class="bi bi-person"></i> Profile</a>
    <a href="admin_dashboard.php"><i class="bi bi-bar-chart"></i> Admin</a>
    <a href="company_dashboard.php"><i class="bi bi-building"></i> Company</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar d-flex justify-content-between align-items-center">

    <h5>Dashboard</h5>

    <div>
        <button onclick="toggleDarkMode()" class="btn btn-dark btn-sm me-2">🌙</button>

        <span class="me-3">
            👤 <?php echo $_SESSION['user']['name']; ?>
        </span>

        <a href="logout.php" class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to logout?')">
           <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

</div>

<!-- CONTENT START -->
<div class="content">

<!-- DARK MODE SCRIPT -->
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("theme", "dark");
    } else {
        localStorage.setItem("theme", "light");
    }
}
</script>