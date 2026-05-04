<?php
include 'layout.php';
include 'db.php';

$students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$jobs = $conn->query("SELECT COUNT(*) as total FROM jobs")->fetch_assoc()['total'];
$applications = $conn->query("SELECT COUNT(*) as total FROM applications")->fetch_assoc()['total'];
$companies = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='company'")->fetch_assoc()['total'];
?>

<h4>Admin Dashboard 📊</h4>

<div class="row text-center">

<div class="col-md-3"><div class="card bg-primary text-white">
<h3><?php echo $students; ?></h3><p>Students</p></div></div>

<div class="col-md-3"><div class="card bg-success text-white">
<h3><?php echo $jobs; ?></h3><p>Jobs</p></div></div>

<div class="col-md-3"><div class="card bg-warning text-white">
<h3><?php echo $applications; ?></h3><p>Applications</p></div></div>

<div class="col-md-3"><div class="card bg-danger text-white">
<h3><?php echo $companies; ?></h3><p>Companies</p></div></div>

</div>

<div class="card mt-4 p-4">
<canvas id="barChart"></canvas>
</div>

<div class="card mt-4 p-4">
<canvas id="pieChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

let chartData = [<?php echo $students; ?>, <?php echo $jobs; ?>, <?php echo $applications; ?>, <?php echo $companies; ?>];

var barChart = new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Students','Jobs','Applications','Companies'],
        datasets: [{ data: chartData }]
    }
});

var pieChart = new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Students','Jobs','Applications','Companies'],
        datasets: [{ data: chartData }]
    }
});

// REAL-TIME UPDATE
setInterval(() => {
    fetch('data.php')
    .then(res => res.json())
    .then(data => {
        barChart.data.datasets[0].data = data;
        barChart.update();

        pieChart.data.datasets[0].data = data;
        pieChart.update();
    });
}, 5000);

</script>

</div>
</div>
</body>
</html>