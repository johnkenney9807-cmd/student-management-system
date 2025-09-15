<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';
$sql = "SELECT s.id, u.name, u.profile_photo, s.class, s.section FROM students s JOIN users u ON s.user_id = u.id";
$students = $conn->query($sql);
?>
<div class="container mt-4">
  <h2 class="mb-4 text-primary">Admin Dashboard</h2>
  <div class="mb-3">
    <a href="attendance_mark.php" class="btn btn-success mr-2">Mark Attendance</a>
    <a href="test_mark_upload.php" class="btn btn-primary">Upload Test Marks</a>
  </div>
  <div class="card shadow">
    <div class="card-header bg-primary text-white">All Students</div>
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead class="thead-light">
          <tr>
            <th>Photo</th><th>Name</th><th>Class</th><th>Section</th><th>Attendance %</th><th>Details</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $students->fetch_assoc()):
            $sid = $row['id'];
            $total = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$sid")->fetch_assoc()['c'] ?: 1;
            $present = $conn->query("SELECT COUNT(*) c FROM attendance WHERE student_id=$sid AND status='present'")->fetch_assoc()['c'];
            $perc = round(($present/$total)*100);
          ?>
          <tr>
            <td><img src="uploads/profile_photos/<?= $row['profile_photo'] ?>" width="40" class="rounded-circle border"></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['class'] ?></td>
            <td><?= $row['section'] ?></td>
            <td><span class="badge badge-info"><?= $perc ?>%</span></td>
            <td><a href="student_profile.php?id=<?= $sid ?>" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'templates/footer.php'; ?>