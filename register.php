<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
}
.register-box {
    max-width: 400px;
    margin: 50px auto;
}
.card {
    border-radius: 15px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}
</style>

<script>
function toggleFields() {
    var role = document.getElementById("role").value;
    var studentFields = document.getElementById("studentFields");

    if (role === "student") {
        studentFields.style.display = "block";
    } else {
        studentFields.style.display = "none";
    }
}
</script>

</head>

<body>

<div class="register-box">
<div class="card p-4">

<h3 class="text-center mb-3">Register</h3>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-2" type="text" name="name" placeholder="Name" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

<select class="form-control mb-2" name="role" id="role" onchange="toggleFields()">
    <option value="student">Student</option>
    <option value="company">Company</option>
</select>

<!-- STUDENT ONLY FIELDS -->
<div id="studentFields">
    <input class="form-control mb-2" type="number" step="0.1" name="cgpa" placeholder="CGPA">
    <input class="form-control mb-2" type="file" name="resume">
</div>

<button class="btn btn-primary w-100">Register</button>

</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (name,email,password,role)
    VALUES ('$name','$email','$pass','$role')");

    $user_id = $conn->insert_id;

    if ($role == "student") {

        $cgpa = $_POST['cgpa'];
        $resume = $_FILES['resume']['name'];

        move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/".$resume);

        $conn->query("INSERT INTO students (user_id,cgpa,resume)
        VALUES ('$user_id','$cgpa','$resume')");
    }

    echo "<div class='alert alert-success mt-2'>Registered Successfully</div>";
}
?>

<p class="text-center mt-2">
Already have account? <a href="login.php">Login</a>
</p>

</div>
</div>
<script>
window.onload = toggleFields;
</script>

</body>
</html>