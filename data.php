<?php
include 'db.php';

$students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$jobs = $conn->query("SELECT COUNT(*) as total FROM jobs")->fetch_assoc()['total'];
$applications = $conn->query("SELECT COUNT(*) as total FROM applications")->fetch_assoc()['total'];
$companies = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='company'")->fetch_assoc()['total'];

echo json_encode([$students, $jobs, $applications, $companies]);