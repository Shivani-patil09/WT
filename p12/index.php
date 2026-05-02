<?php
$conn = new mysqli("localhost","root","","attendance_db");
if ($conn->connect_error) die($conn->connect_error);

$conn->query("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), roll VARCHAR(20), email VARCHAR(100), password VARCHAR(100))");
$conn->query("CREATE TABLE IF NOT EXISTS attendance (id INT AUTO_INCREMENT PRIMARY KEY, student_id INT, date DATE, status ENUM('Present','Absent'), UNIQUE KEY uniq_att (student_id, date))");

session_start();
$msg = '';

// active tab: reg, att, view
$active = 'reg';
if (isset($_POST['take_attendance'])) $active = 'att';
if (isset($_POST['register'])) $active = 'reg';
if (isset($_GET['view_date'])) $active = 'view';

if (isset($_POST['register'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $roll = $conn->real_escape_string($_POST['roll']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO students (name, roll, email, password) VALUES ('$name','$roll','$email','$pass')");
    $msg = "Registered successfully!";
}

if (isset($_POST['take_attendance'])) {
    $date = $conn->real_escape_string($_POST['date']);
    $students = $conn->query("SELECT id FROM students");
    while ($s = $students->fetch_assoc()) {
        $sid = $s['id'];
        $status = isset($_POST["att_$sid"]) ? "Present" : "Absent";
        $conn->query("INSERT INTO attendance (student_id, date, status) VALUES ($sid, '$date', '$status') ON DUPLICATE KEY UPDATE status='$status'");
    }
    $msg = "Attendance saved!";
}

$students = $conn->query("SELECT * FROM students");

// View attendance by date
$view_date = $_GET['view_date'] ?? null;
$view_results = [];
if ($view_date) {
  $vd = $conn->real_escape_string($view_date);
  $res = $conn->query("SELECT s.roll, s.name, IFNULL(a.status, 'Absent') AS status FROM students s LEFT JOIN attendance a ON s.id=a.student_id AND a.date='$vd' ORDER BY s.roll");
  while ($r = $res->fetch_assoc()) $view_results[] = $r;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Attendance</title>
<style>body{font-family:Arial;padding:20px} input{margin:4px;padding:6px} .tab{display:none} .tab.active{display:block}</style>
</head>
<body>
<h2>Attendance System</h2>
<?php if ($msg): ?><p style="color:green"><?= $msg ?></p><?php endif; ?>
<button onclick="show('reg')">Student Register</button>
<button onclick="show('att')">Take Attendance</button>
<button onclick="show('view')">View Attendance</button>
<div id="reg" class="tab <?php if($active==='reg') echo 'active'; ?>">
  <h3>Student Registration</h3>
  <form method="POST">
    <input name="name" placeholder="Name" required><br>
    <input name="roll" placeholder="Roll No" required><br>
    <input name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="register">Register</button>
  </form>
</div>
<div id="att" class="tab <?php if($active==='att') echo 'active'; ?>">
  <h3>Take Attendance (Teacher)</h3>
  <form method="POST">
    <input type="date" name="date" required><br><br>
    <table border="1" cellpadding="6">
      <tr><th>Roll</th><th>Name</th><th>Present</th></tr>
      <?php $students->data_seek(0); while ($s = $students->fetch_assoc()): ?>
      <tr>
        <td><?= $s['roll'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><input type="checkbox" name="att_<?= $s['id'] ?>"></td>
      </tr>
      <?php endwhile; ?>
    </table>
    <button name="take_attendance">Save Attendance</button>
  </form>
</div>
<div id="view" class="tab <?php if($active==='view') echo 'active'; ?>">
  <h3>View Attendance by Date</h3>
  <form method="GET">
    <input type="date" name="view_date" value="<?= htmlspecialchars($view_date ?? '') ?>" required>
    <button type="submit">Show</button>
  </form>
  <?php if ($view_date): ?>
    <h4>Attendance on <?= htmlspecialchars($view_date) ?></h4>
    <table border="1" cellpadding="6">
      <tr><th>Roll</th><th>Name</th><th>Status</th></tr>
      <?php foreach ($view_results as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['roll']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<script>
function show(id) {
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.getElementById(id).classList.add('active');
}
// Activate server-selected tab on load
document.addEventListener('DOMContentLoaded', function(){
  show('<?= $active ?>');
});
</script>
</body>
</html>
