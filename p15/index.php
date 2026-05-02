<?php
$conn = new mysqli("localhost","root","","complaints_db");
$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) UNIQUE, password VARCHAR(255), role ENUM('student','admin') DEFAULT 'student')");
$conn->query("CREATE TABLE IF NOT EXISTS complaints (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, subject VARCHAR(200), description TEXT, status ENUM('Pending','Resolved') DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

session_start();
$msg = '';
$err = '';

if (isset($_POST['register'])) {
    $u = $conn->real_escape_string($_POST['username']);
    $p = $_POST['password'];
    if ($conn->query("INSERT INTO users (username,password) VALUES ('$u','$p')")) {
        $msg = "Registered! Please login.";
    } else {
        $err = "Error: " . $conn->error;
    }
}

if (isset($_POST['login'])) {
    $u = $conn->real_escape_string($_POST['username']);
    $p = $_POST['password'];
    $row = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'")->fetch_assoc();
    if ($row) {
        $_SESSION['uid'] = $row['id'];
        $_SESSION['uname'] = $row['username'];
        $_SESSION['role'] = $row['role'];
    } else { $err = "Invalid credentials."; }
}

if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }

if (isset($_POST['complaint']) && isset($_SESSION['uid'])) {
    $uid = $_SESSION['uid'];
    $subj = $conn->real_escape_string($_POST['subject']);
    $desc = $conn->real_escape_string($_POST['description']);
    $conn->query("INSERT INTO complaints (user_id,subject,description) VALUES ($uid,'$subj','$desc')");
    $msg = "Complaint submitted!";
}

if (isset($_GET['resolve']) && $_SESSION['role'] === 'admin') {
    $id = (int)$_GET['resolve'];
    $conn->query("UPDATE complaints SET status='Resolved' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Complaints</title>
<style>body{font-family:Arial;padding:20px} input,textarea{display:block;margin:6px 0;padding:6px;width:300px} table{border-collapse:collapse;width:100%} td,th{border:1px solid #ccc;padding:8px}</style>
</head>
<body>
<?php if ($msg): ?><p style="color:green"><b><?= $msg ?></b></p><?php endif; ?>
<?php if ($err): ?><p style="color:red"><b><?= $err ?></b></p><?php endif; ?>
<?php if (!isset($_SESSION['uid'])): ?>
<h2>Login / Register</h2>
<table><tr><td>
<h3>Login</h3>
<form method="POST">
  <input name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button name="login">Login</button>
</form>
</td><td style="padding-left:40px">
<h3>Register New Student</h3>
<form method="POST">
  <input name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button name="register">Register</button>
</form>
</td></tr></table>
<?php elseif ($_SESSION['role'] === 'student'): ?>
<h2>Welcome, <b><?= htmlspecialchars($_SESSION['uname']) ?></b> | <a href="?logout=1">Logout</a></h2>
<h3>File Complaint</h3>
<form method="POST">
  <input name="subject" placeholder="Subject" required style="width:300px"><br>
  <textarea name="description" placeholder="Description" required style="width:300px;height:100px"></textarea><br>
  <button name="complaint">Submit Complaint</button>
</form>
<h3>My Complaints</h3>
<table border="1" cellpadding="8" style="border-collapse:collapse;width:100%;margin-top:10px">
  <tr><th>Subject</th><th>Status</th><th>Date</th></tr>
  <?php $rows = $conn->query("SELECT * FROM complaints WHERE user_id=".$_SESSION['uid']." ORDER BY created_at DESC");
  if ($rows->num_rows === 0): ?>
  <tr><td colspan="3">No complaints yet.</td></tr>
  <?php else: while ($r = $rows->fetch_assoc()): ?>
  <tr><td><?= htmlspecialchars($r['subject']) ?></td><td style="color:<?php echo $r['status']==='Resolved'?'green':'orange'; ?>"><?= $r['status'] ?></td><td><?= substr($r['created_at'],0,10) ?></td></tr>
  <?php endwhile; endif; ?>
</table>
<?php else: ?>
<h2>Admin Panel | <a href="?logout=1">Logout</a></h2>
<h3>All Complaints</h3>
<table border="1" cellpadding="8" style="border-collapse:collapse;width:100%">
  <tr><th>ID</th><th>Student</th><th>Subject</th><th>Description</th><th>Status</th><th>Action</th></tr>
  <?php $rows = $conn->query("SELECT c.*, u.username FROM complaints c JOIN users u ON c.user_id=u.id ORDER BY c.created_at DESC");
  if ($rows->num_rows === 0): ?>
  <tr><td colspan="6">No complaints.</td></tr>
  <?php else: while ($r = $rows->fetch_assoc()): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= htmlspecialchars($r['subject']) ?></td>
    <td><?= htmlspecialchars(substr($r['description'],0,50)) . (strlen($r['description'])>50?'...':'') ?></td>
    <td style="color:<?php echo $r['status']==='Resolved'?'green':'orange'; ?>"><?= $r['status'] ?></td>
    <td><?php if ($r['status']==='Pending'): ?><a href="?resolve=<?= $r['id'] ?>" onclick="return confirm('Mark as resolved?')">Resolve</a><?php else: ?>Resolved<?php endif; ?></td>
  </tr>
  <?php endwhile; endif; ?>
</table>
<?php endif; ?>
</body></html>
