<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';

// Fetch all students
$sql = "SELECT s.id, u.name, u.profile_photo, s.class, s.section FROM students s
        JOIN users u ON s.user_id = u.id";
$students = $conn->query($sql);
?>
<div class="container">
  <h2>Sub Admin Dashboard</h2>
  <a href="attendance_mark.php" class="btn btn-success">Mark Attendance</a>
  <a href="test_mark_upload.php" class="btn btn-primary">Upload Test Marks</a>
  <table class="table mt-3">
    <thead>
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
        <td><img src="uploads/profile_photos/<?= $row['profile_photo'] ?>" width="40"></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['class'] ?></td>
        <td><?= $row['section'] ?></td>
        <td><?= $perc ?>%</td>
        <td><a href="student_profile.php?id=<?= $sid ?>">View</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include 'templates/footer.php'; ?>