<?php
include 'layout.php';
include 'db.php';

$user = $_SESSION['user'];
$user_id = $user['id'];

$res = $conn->query("SELECT cgpa FROM students WHERE user_id='$user_id'");
$data = $res->fetch_assoc();
$cgpa = $data['cgpa'];
?>

<h4>Welcome, <?php echo $user['name']; ?> 👋</h4>
<p>Your CGPA: <b><?php echo $cgpa; ?></b></p>

<div class="row">

<?php
$jobs = $conn->query("
SELECT * FROM jobs 
WHERE min_cgpa <= $cgpa 
ORDER BY min_cgpa DESC
");

while ($row = $jobs->fetch_assoc()) {
?>

<div class="col-md-4">
<div class="card p-3 mb-4">

<h5><?php echo $row['title']; ?></h5>
<p class="text-muted"><?php echo $row['description']; ?></p>

<span class="badge bg-success mb-2">Recommended</span>

<p><b>Min CGPA:</b> <?php echo $row['min_cgpa']; ?></p>

<a href="apply.php?job_id=<?php echo $row['id']; ?>" 
class="btn btn-primary w-100">Apply</a>

</div>
</div>

<?php } ?>

</div>

<!-- ✅ END PART -->
</div>
</div>

</body>
</html>