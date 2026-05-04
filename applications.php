<?php
include 'layout.php';
include 'db.php';

$user_id = $_SESSION['user']['id'];

// Get student info
$student = $conn->query("SELECT id, cgpa FROM students WHERE user_id = '$user_id'")->fetch_assoc();
$student_cgpa = $student['cgpa'];
$student_id = $student['id'];

// Fetch applications with jobs and company info
$sql = "
SELECT 
    a.id AS application_id,
    j.id AS job_id,
    j.title,
    j.min_cgpa,
    u.name AS company_name,
    u.email AS company_email,
    a.status
FROM applications a
INNER JOIN jobs j ON a.job_id = j.id
INNER JOIN users u ON j.company_id = u.id
WHERE a.student_id = '$student_id'
";

$result = $conn->query($sql);
if(!$result) die("Database Query Error: " . $conn->error);
?>

<h4>My Applications 📄</h4>

<div class="card p-3">

<?php if($result->num_rows == 0){ ?>
    <div class="alert alert-warning">You have not applied to any jobs yet.</div>
<?php } else { ?>

<table class="table table-striped table-hover">
<thead>
<tr>
<th>Job</th>
<th>Company</th>
<th>Min CGPA</th>
<th>Your CGPA</th>
<th>Eligibility</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while($row = $result->fetch_assoc()) { 
    $eligible = ($student_cgpa >= $row['min_cgpa']);
    $status = strtolower($row['status']);
?>
<tr>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['company_name']); ?></td>
<td><?php echo htmlspecialchars($row['min_cgpa']); ?></td>
<td><?php echo htmlspecialchars($student_cgpa); ?></td>
<td>
<?php if($eligible){ ?>
    <span class="badge bg-success">Eligible</span>
<?php } else { ?>
    <span class="badge bg-danger">Not Eligible</span>
<?php } ?>
</td>
<td>
<?php 
    if($status == 'pending') echo '<span class="badge bg-warning">Pending</span>';
    elseif($status == 'accepted') echo '<span class="badge bg-success">Accepted</span>';
    elseif($status == 'rejected') echo '<span class="badge bg-danger">Rejected</span>';
    else echo '<span class="badge bg-secondary">'.htmlspecialchars($row['status']).'</span>';
?>
</td>
<td>
    <a href="job_details.php?id=<?php echo $row['job_id']; ?>" class="btn btn-sm btn-info">View</a>
    <?php if($status == 'pending'){ ?>
        <a href="withdraw_application.php?id=<?php echo $row['application_id']; ?>" 
           class="btn btn-sm btn-danger" 
           onclick="return confirm('Are you sure you want to withdraw this application?');">
           Withdraw
        </a>
    <?php } ?>
    
    <!-- MOBILE EMAIL BUTTON -->
    <a href="mailto:<?php echo $row['company_email']; ?>?subject=Job%20Application%20Inquiry&body=Hello%20<?php echo urlencode($row['company_name']); ?>,%0A%0AI%20am%20interested%20in%20the%20<?php echo urlencode($row['title']); ?>%20position.%20Could%20you%20please%20provide%20more%20details?%0A%0AThanks!" 
       class="btn btn-sm btn-outline-primary mt-1 d-block d-md-none">
       📧 Email Company
    </a>
</td>
</tr>

<?php } ?>

</tbody>
</table>
<?php } ?>

</div>