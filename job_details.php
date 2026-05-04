<?php
include 'layout.php';
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM jobs WHERE id='$id'");
$row = $result->fetch_assoc();
?>

<h3><?php echo $row['title']; ?></h3>

<div class="card p-4">

<p><b>Description:</b></p>
<p><?php echo $row['description']; ?></p>

<p><b>Minimum CGPA:</b> <?php echo $row['min_cgpa']; ?></p>

<p><b>Location:</b> Pune</p>
<p><b>Package:</b> 4-8 LPA</p>

<a href="apply.php?job_id=<?php echo $row['id']; ?>" 
class="btn btn-success">
Apply Now
</a>

</div>

<!-- CLOSE LAYOUT -->
</div>
</div>

</body>
</html>