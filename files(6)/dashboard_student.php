<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';

$uid = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id=$uid")->fetch_assoc();
$sid = $student['id'];
$total = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$sid")->fetch_assoc()['c'] ?: 1;
$present = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$sid AND status='present'")->fetch_assoc()['c'];
$absent = $total - $present;
$perc = round(($present/$total)*100);
$marks = $conn->query("SELECT * FROM test_marks WHERE student_id=$sid ORDER BY test_date DESC");
?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-4">
      <div class="card shadow-sm mb-4">
        <img src="uploads/profile_photos/<?= $_SESSION['profile_photo'] ?? 'default.jpg' ?>" class="card-img-top rounded-circle mx-auto mt-4" style="width: 120px; height: 120px;">
        <div class="card-body text-center">
          <h5 class="card-title">Your Profile</h5>
          <p class="card-text">Class: <?= $student['class'] ?> <br> Section: <?= $student['section'] ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Attendance Stats</div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <ul class="list-group mb-3">
                <li class="list-group-item">Present: <b><?= $present ?></b></li>
                <li class="list-group-item">Absent: <b><?= $absent ?></b></li>
                <li class="list-group-item">Attendance: <b><?= $perc ?>%</b></li>
              </ul>
            </div>
            <div class="col-6">
              <canvas id="attendanceChart" height="120"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">Test Marks</div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead>
              <tr><th>Subject</th><th>Marks</th><th>Date</th><th>Photo</th></tr>
            </thead>
            <tbody>
              <?php while($m = $marks->fetch_assoc()): ?>
                <tr>
                  <td><?= $m['subject'] ?></td>
                  <td><?= $m['marks'] ?></td>
                  <td><?= $m['test_date'] ?></td>
                  <td>
                    <?php if($m['photo']): ?>
                      <img src="uploads/test_marks/<?= $m['photo'] ?>" width="50" class="rounded shadow-sm">
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
      <a href="calendar.php" class="btn btn-outline-primary btn-block">View Calendar</a>
    </div>
  </div>
</div>
<script src="/js/chart.min.js"></script>
<script>
  var ctx = document.getElementById('attendanceChart').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Present', 'Absent'],
      datasets: [{
        data: [<?= $present ?>, <?= $absent ?>],
        backgroundColor: ['#28a745', '#dc3545']
      }]
    },
    options: { responsive: true, legend: { position: 'bottom' } }
  });
</script>
<?php include 'templates/footer.php'; ?>