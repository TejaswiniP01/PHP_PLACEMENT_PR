<?php
include 'layout.php';
include 'db.php';

$user = $_SESSION['user'];

// 🔷 Get student data
$res = $conn->query("SELECT * FROM students WHERE user_id='".$user['id']."'");
$data = $res->fetch_assoc();
?>

<h4>My Profile 👤</h4>

<div class="card p-4 text-center">

<h5><?php echo $user['name']; ?></h5>
<p><?php echo $user['email']; ?></p>

<?php if($data) { ?>

<p><b>CGPA:</b> <?php echo $data['cgpa']; ?></p>

<!-- 🔥 RESUME DOWNLOAD -->
<?php if(!empty($data['resume'])) { ?>
    <a href="uploads/<?php echo $data['resume']; ?>" 
    class="btn btn-success mt-3" download>
    📄 Download Resume
    </a>
<?php } else { ?>
    <p class="text-danger mt-3">No Resume Uploaded</p>
<?php } ?>

<?php } else { ?>
    <p class="text-danger">Profile not found</p>
<?php } ?>

</div>

<!-- CLOSE LAYOUT -->
</div>
</div>

</body>
</html>