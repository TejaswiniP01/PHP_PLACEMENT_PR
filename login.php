<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
.login-box {
    width: 350px;
    margin: 100px auto;
}

.login-card {
    padding: 30px;
    border-radius: 15px;
    background: white;
    box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
}

.login-title {
    text-align: center;
    margin-bottom: 20px;
}
</style>

</head>

<body>

<div class="login-box">
<div class="login-card">

<h3 class="login-title">Login</h3>

<form method="POST">
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

    <button class="btn btn-success w-100">Login</button>
</form>

<p class="text-center mt-3">
Don't have account? <a href="register.php">Register</a>
</p>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
    $user = $result->fetch_assoc();

    if ($user) {
        $_SESSION['user'] = $user;

        if ($user['role'] == 'student') header("Location: student_dashboard.php");
        if ($user['role'] == 'company') header("Location: company_dashboard.php");
        if ($user['role'] == 'admin') header("Location: admin_dashboard.php");
    } else {
        echo "<div class='alert alert-danger mt-2'>Invalid Login</div>";
    }
}
?>

</div>
</div>

</body>
</html>