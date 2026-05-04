<?php
session_start();
include 'db.php';

$user = $_SESSION['user'];
$user_id = $user['id'];
$email = $user['email'];

$job_id = $_GET['job_id'];

// 🔹 Get student id
$student = $conn->query("SELECT id FROM students WHERE user_id='$user_id'")->fetch_assoc();

if (!$student) {
    echo "<div class='alert alert-danger'>Student profile not found</div>";
    exit;
}

$student_id = $student['id'];

// 🔹 Check duplicate application
$check = $conn->query("
SELECT * FROM applications 
WHERE student_id='$student_id' AND job_id='$job_id'
");

if ($check->num_rows > 0) {
    echo "<div class='alert alert-warning'>Already Applied!</div>";
    exit;
}

// 🔹 Insert application
$conn->query("
INSERT INTO applications (student_id, job_id) 
VALUES ('$student_id', '$job_id')
");

/* 🔹 EMAIL (DISABLED FOR NOW - XAMPP ISSUE)
$subject = "Job Application Successful";
$message = "You have successfully applied for a job in Placement System.";
$headers = "From: admin@placement.com";

mail($email, $subject, $message, $headers);
*/

// 🔹 SUCCESS MESSAGE
echo "<div class='alert alert-success'>
Applied Successfully! <br><br>
<a href='student_dashboard.php' class='btn btn-primary'>Back to Dashboard</a>
</div>";
?>