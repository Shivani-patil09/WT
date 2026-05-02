<?php
session_start();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format.";
    } else {
        setcookie("username", $name, time() + 3600);
        $_SESSION['user'] = $name;
        $msg = "Hello, $name! Session and cookie set. Email: $email";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    setcookie("username", "", time() - 1);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Form & Session</title>
<style>body{font-family:Arial;padding:20px} input{display:block;margin:8px 0;padding:6px;width:250px} .msg{color:green;margin:10px 0}</style>
</head>
<body>
<h2>Login Form</h2>
<?php if ($msg): ?><p class="msg"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if (isset($_SESSION['user'])): ?>
  <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></p>
  <p>Cookie username: <?= htmlspecialchars($_COOKIE['username'] ?? 'not set') ?></p>
  <a href="?logout=1">Logout</a>
<?php else: ?>
<form method="POST">
  <input type="text" name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Submit (POST)</button>
</form>
<form method="GET">
  <input type="text" name="name" placeholder="Name (GET)">
  <button type="submit">Submit (GET)</button>
</form>
<?php if (isset($_GET['name'])): ?>
  <p>GET received: <?= htmlspecialchars($_GET['name']) ?></p>
<?php endif; ?>
<?php endif; ?>
</body>
</html>
