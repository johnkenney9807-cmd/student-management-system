<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($_POST['attendance'] as $sid => $status) {
    $date = date('Y-m-d');
    $marked_by = $_SESSION['user_id'];
    $conn->query("INSERT INTO attendance (student_id, date, status, marked_by) VALUES ($sid, '$date', '$status', $marked_by)");
  }
  echo "<div class='alert alert-success'>Attendance marked!</div>";
}

$students = $conn->query("SELECT s.id, u.name FROM students s JOIN users u ON u.id=s.user_id");
?>
<div class="container">
  <h2>Mark Attendance</h2>
  <form method="post">
    <table class="table">
      <thead><tr><th>Name</th><th>Present</th><th>Absent</th></tr></thead>
      <tbody>
        <?php while($s = $students->fetch_assoc()): ?>
        <tr>
          <td><?= $s['name'] ?></td>
          <td><input type="radio" name="attendance[<?= $s['id'] ?>]" value="present" required></td>
          <td><input type="radio" name="attendance[<?= $s['id'] ?>]" value="absent"></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <button type="submit" class="btn btn-success">Submit</button>
  </form>
</div>
<?php include 'templates/footer.php'; ?>