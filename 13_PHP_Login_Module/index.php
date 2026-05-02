<?php
$conn = new mysqli("localhost","root","","auth_db");
$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) UNIQUE, email VARCHAR(100), password VARCHAR(255))");

session_start();
$msg = '';
$active = 'log'; // Default to login tab

if (isset($_POST['register'])) {
    $active = 'reg';
    $u = $conn->real_escape_string($_POST['username']);
    $e = $conn->real_escape_string($_POST['email']);
    $p = $_POST['password'];
    if ($conn->query("INSERT INTO users (username,email,password) VALUES ('$u','$e','$p')")) {
        $msg = "Registered! Please login.";
        $active = 'log'; // Switch to login after successful register
    } else {
        $msg = "Error: " . $conn->error;
    }
}

if (isset($_POST['login'])) {
    $active = 'log';
    $u = $conn->real_escape_string($_POST['username']);
    $p = $_POST['password'];
    $row = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'")->fetch_assoc();
    if ($row) {
        $_SESSION['user'] = $u;
        setcookie("last_user", $u, time() + 86400);
        $msg = "Welcome, $u!";
    } else {
        $msg = "Invalid credentials.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Login System</title>
<style>body{font-family:Arial;padding:20px} input{display:block;margin:6px 0;padding:6px} h3{cursor:pointer;color:blue}</style>
</head>
<body>
<?php if ($msg): ?><p style="color:green"><?= $msg ?></p><?php endif; ?>
<?php if (isset($_SESSION['user'])): ?>
  <h2>Hello, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
  <p>Cookie last_user: <?= htmlspecialchars($_COOKIE['last_user'] ?? 'none') ?></p>
  <a href="?logout=1">Logout</a>
<?php else: ?>
<h3 onclick="toggle('reg')" style="cursor:pointer;color:blue">Register</h3>
<div id="reg" style="display:<?php echo ($active==='reg'?'block':'none'); ?>">
  <form method="POST">
    <input name="username" placeholder="Username" required><input name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
  </form>
</div>
<h3 onclick="toggle('log')" style="cursor:pointer;color:blue">Login</h3>
<div id="log" style="display:<?php echo ($active==='log'?'block':'none'); ?>">
  <form method="POST">
    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
  </form>
</div>
<?php endif; ?>
<script>function toggle(id){var el=document.getElementById(id);el.style.display=el.style.display==='none'?'block':'none';}</script>
</body></html>
