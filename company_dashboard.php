<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer-master/src/Exception.php';
require 'PHPMailer/PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer/PHPMailer-master/src/SMTP.php';
?>

<?php
include 'layout.php';
include 'db.php';

$user = $_SESSION['user'];
?>

<h4>Company Dashboard 🏢</h4>

<div class="row">

<!-- Post Job Form -->
<div class="col-md-6">
<div class="card p-3 mb-4">

<h5>Post Job</h5>

<form method="POST">
    <input class="form-control mb-2" name="title" placeholder="Job Title" required>
    <textarea class="form-control mb-2" name="desc" placeholder="Description" required></textarea>
    <input class="form-control mb-2" name="cgpa" type="number" step="0.01" placeholder="Min CGPA" required>
    <button class="btn btn-success w-100" type="submit">Post Job</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['desc']);
    $min_cgpa = $conn->real_escape_string($_POST['cgpa']);

    // Insert job
    $conn->query("INSERT INTO jobs (company_id, title, description, min_cgpa) 
                  VALUES ('".$user['id']."', '$title', '$description', '$min_cgpa')");
    $job_id = $conn->insert_id;

    echo "<div class='alert alert-success mt-2'>Job posted successfully!</div>";

    // Fetch job info
    $job = $conn->query("SELECT j.title, j.min_cgpa, u.name AS company_name 
                         FROM jobs j 
                         JOIN users u ON j.company_id = u.id 
                         WHERE j.id='$job_id'")->fetch_assoc();

    // Fetch eligible students
    $students = $conn->query("SELECT s.id, u.name, u.email, s.cgpa 
                              FROM students s 
                              JOIN users u ON s.user_id = u.id
                              WHERE s.cgpa >= ".$job['min_cgpa']);

    // Send Email using PHPMailer
    while($student = $students->fetch_assoc()){
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'placementsystem11@gmail.com'; // 🔁 CHANGE THIS
            $mail->Password = 'vhmloisdubbdojwh'; // 🔁 PASTE APP PASSWORD
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('your_email@gmail.com', 'Placement Team');
            $mail->addAddress($student['email'], $student['name']);

            $mail->isHTML(true);
            $mail->Subject = "You are eligible for ".$job['title'];
            $mail->Body = "Hello ".$student['name'].",<br><br>"
                        . "You are eligible for the <b>".$job['title']."</b> position at <b>".$job['company_name']."</b>.<br>"
                        . "You can apply on the portal now.<br><br>Best,<br>Placement Team";

            $mail->send();

        } catch (Exception $e) {
            echo "<small style='color:red;'>Email failed for ".$student['name']."</small><br>";
        }
    }
}
?>

</div>
</div>

<!-- Applicants List -->
<div class="col-md-6">
<div class="card p-3">

<h5>Applicants</h5>

<?php
$result = $conn->query("
SELECT users.name AS student_name, users.email, students.cgpa AS student_cgpa, jobs.title AS job_title, jobs.min_cgpa AS job_min_cgpa
FROM applications
JOIN students ON applications.student_id = students.id
JOIN users ON students.user_id = users.id
JOIN jobs ON applications.job_id = jobs.id
WHERE jobs.company_id = '".$user['id']."'
");

while ($row = $result->fetch_assoc()) {
    $eligible = ($row['student_cgpa'] >= $row['job_min_cgpa']) ? "Eligible ✅" : "Not Eligible ❌";
    echo "<div class='border p-2 mb-2 rounded'>";
    echo "<b>".$row['student_name']."</b> (<small>CGPA: ".$row['student_cgpa'].")</small><br>";
    echo "<small>Job: ".$row['job_title']."</small><br>";
    echo "<span class='badge ".($eligible=="Eligible ✅" ? "bg-success" : "bg-danger")."'>$eligible</span>";
    echo "</div>";
}
?>

</div>
</div>

</div>