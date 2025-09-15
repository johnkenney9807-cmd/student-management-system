<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $test_date = $_POST['test_date'];
    $uploaded_by = $_SESSION['user_id'];
    $photo = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['size'] > 0) {
        $target_dir = "uploads/test_marks/";
        $photo = uniqid() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo);
    }

    $stmt = $conn->prepare("INSERT INTO test_marks (student_id, subject, marks, photo, uploaded_by, test_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isisss", $student_id, $subject, $marks, $photo, $uploaded_by, $test_date);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Test mark uploaded!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Upload failed.</div>";
    }
}

$students = $conn->query("SELECT s.id, u.name FROM students s JOIN users u ON s.user_id = u.id");
?>
<div class="container">
  <h2>Upload Test Mark</h2>
  <?= $msg ?>
  <form method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Student</label>
      <select name="student_id" class="form-control" required>
        <?php while($s = $students->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Subject</label>
      <input type="text" name="subject" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Marks</label>
      <input type="number" name="marks" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Test Date</label>
      <input type="date" name="test_date" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Test Photo (optional)</label>
      <input type="file" name="photo" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Upload</button>
  </form>
</div>
<?php include 'templates/footer.php'; ?>