<?php
ini_set('session.gc_maxlifetime', 300);
session_set_cookie_params(300);
session_start();

$username = 'testuser';
$session_file = sys_get_temp_dir() . "/sessions_$username.json";
$max_sessions = 3;

$sessions = file_exists($session_file) ? json_decode(file_get_contents($session_file), true) : [];
$now = time();
$sessions = array_filter($sessions, fn($s) => ($now - $s['time']) < 300);

if (isset($_GET['logout'])) {
    $sessions = array_filter($sessions, fn($s) => $s['id'] !== session_id());
    file_put_contents($session_file, json_encode(array_values($sessions)));
    session_destroy();
    header("Location: index.php");
    exit;
}

$current_ids = array_column($sessions, 'id');
if (!in_array(session_id(), $current_ids)) {
    if (count($sessions) >= $max_sessions) {
        die("Max concurrent sessions ($max_sessions) reached. Please logout from another session.");
    }
    $sessions[] = ['id' => session_id(), 'time' => $now];
    file_put_contents($session_file, json_encode(array_values($sessions)));
}

$_SESSION['last_active'] = $now;
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Session Limit</title></head>
<body>
<h2>Session Management</h2>
<p>Session ID: <?= session_id() ?></p>
<p>Active sessions for "<?= $username ?>": <?= count($sessions) ?> / <?= $max_sessions ?></p>
<p>Session expires in 5 minutes of inactivity.</p>
<a href="?logout=1">Logout</a>
</body>
</html>
