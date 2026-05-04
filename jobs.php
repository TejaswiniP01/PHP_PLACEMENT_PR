<?php 
include 'layout.php';
include 'db.php';

// 🔷 Get logged-in user
$user = $_SESSION['user'];
$user_id = $user['id'];

// 🔷 Get student CGPA
$student = $conn->query("SELECT cgpa FROM students WHERE user_id='$user_id'")->fetch_assoc();
$cgpa = $student['cgpa'];

// 🔷 Search input
$search = isset($_GET['search']) ? $_GET['search'] : '';

// 🔷 Query with search
$query = "
SELECT jobs.*, users.name AS company_name 
FROM jobs
JOIN users ON jobs.company_id = users.id
";

if (!empty($search)) {
    $query .= " WHERE jobs.title LIKE '%$search%' 
                OR users.name LIKE '%$search%'";
}

$result = $conn->query($query);
?>

<h4>Available Jobs 💼</h4>

<!-- 🔍 SEARCH BOX -->
<form method="GET" class="mb-4">
    <input type="text" name="search" class="form-control" 
    placeholder="Search jobs by title or company..."
    value="<?php echo $search; ?>">
</form>

<div class="row">

<?php 
if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) { 

// 🔷 Eligibility check
$isEligible = ($cgpa >= $row['min_cgpa']);
?>

<div class="col-md-4">
<div class="card mb-4">

<!-- Badge -->
<?php if($isEligible) { ?>
    <span class="badge bg-success mb-2">Eligible</span>
<?php } else { ?>
    <span class="badge bg-danger mb-2">Not Eligible</span>
<?php } ?>

<h5><?php echo $row['title']; ?></h5>

<p class="text-primary">
🏢 <?php echo $row['company_name']; ?>
</p>

<p><?php echo substr($row['description'],0,60); ?>...</p>

<p><b>Required CGPA:</b> <?php echo $row['min_cgpa']; ?></p>

<p class="text-success">📍 Location: Pune</p>
<p class="text-muted">💰 Package: 4-8 LPA</p>

<a href="job_details.php?id=<?php echo $row['id']; ?>" 
class="btn btn-info w-100 mb-2">
View Details
</a>

<!-- Apply logic -->
<?php if($isEligible) { ?>
    <a href="apply.php?job_id=<?php echo $row['id']; ?>" 
    class="btn btn-primary w-100">
    Apply
    </a>
<?php } else { ?>
    <button class="btn btn-secondary w-100" disabled>
    Not Eligible
    </button>
<?php } ?>

</div>
</div>

<?php 
} 
} else {
    echo "<div class='alert alert-warning'>No jobs found</div>";
}
?>

</div>

<!-- CLOSE LAYOUT -->
</div>
</div>

</body>
</html>