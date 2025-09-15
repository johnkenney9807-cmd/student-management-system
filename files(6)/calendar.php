<?php
include 'config/db.php';
include 'templates/header.php';
include 'templates/navbar.php';
$uid = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id=$uid")->fetch_assoc();
$sid = $student['id'];
$att = $conn->query("SELECT date, status FROM attendance WHERE student_id=$sid");
$events = [];
while($a = $att->fetch_assoc()) {
  $events[] = [
    'title' => ucfirst($a['status']),
    'start' => $a['date'],
    'color' => $a['status']=='present' ? '#28a745' : '#dc3545'
  ];
}
?>
<div class="container">
  <h2>Attendance Calendar</h2>
  <div id="calendar"></div>
</div>
<link rel="stylesheet" href="js/fullcalendar.min.css">
<script src="js/fullcalendar.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      events: <?= json_encode($events) ?>
    });
    calendar.render();
  });
</script>
<?php include 'templates/footer.php'; ?>