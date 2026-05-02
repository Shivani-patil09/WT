<?php
$conn = new mysqli("localhost","root","","complaint_mgmt");
if ($conn->connect_error) die('DB connection error: ' . $conn->connect_error);
$conn->set_charset('utf8mb4');
$conn->query("CREATE TABLE IF NOT EXISTS complaints (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100), organization ENUM('PMC','PMT','VIT','Other'), subject VARCHAR(200), description TEXT, status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $n = $conn->real_escape_string(trim($_POST['name'] ?? ''));
  $e = trim($_POST['email'] ?? '');
  $o = $_POST['organization'] ?? 'Other';
  $s = $conn->real_escape_string(trim($_POST['subject'] ?? ''));
  $d = $conn->real_escape_string(trim($_POST['description'] ?? ''));
  $allowed_org = ['PMC','PMT','VIT','Other'];
  if (!in_array($o, $allowed_org)) $o = 'Other';
  $o = $conn->real_escape_string($o);
  if ($n === '') {
    $msg = 'Name is required.';
  } elseif ($e === '' || !filter_var($e, FILTER_VALIDATE_EMAIL)) {
    $msg = 'Valid email is required.';
  } else {
    $e = $conn->real_escape_string($e);
    $conn->query("INSERT INTO complaints (name,email,organization,subject,description) VALUES ('$n','$e','$o','$s','$d')");
    $msg = "Complaint #" . $conn->insert_id . " submitted successfully!";
  }
}

if (isset($_GET['status']) && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $st = $_GET['status'];
  $allowed = ['Pending','In Progress','Resolved'];
  if (in_array($st, $allowed) && $id > 0) {
    $st_safe = $conn->real_escape_string($st);
    $conn->query("UPDATE complaints SET status='$st_safe' WHERE id=$id");
  }
}

$complaints = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Complaint Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2>Complaint Management System</h2>
  <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
  <h4>File a Complaint</h4>
  <form method="POST" class="mb-4">
    <div class="row g-2">
      <div class="col-md-4"><input class="form-control" name="name" placeholder="Your Name" required></div>
      <div class="col-md-4"><input class="form-control" name="email" placeholder="Email" required></div>
      <div class="col-md-4">
        <select class="form-control" name="organization">
          <option>PMC</option><option>PMT</option><option>VIT</option><option>Other</option>
        </select>
      </div>
      <div class="col-12"><input class="form-control" name="subject" placeholder="Subject"></div>
      <div class="col-12"><textarea class="form-control" name="description" placeholder="Describe your complaint"></textarea></div>
      <div class="col-12"><button class="btn btn-primary">Submit</button></div>
    </div>
  </form>
  <h4>All Complaints</h4>
  <table class="table table-bordered table-sm">
    <tr><th>#</th><th>Name</th><th>Org</th><th>Subject</th><th>Status</th><th>Update</th></tr>
    <?php while ($r = $complaints->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td>
      <td><?= $r['organization'] ?></td><td><?= htmlspecialchars($r['subject']) ?></td>
      <td><?= $r['status'] ?></td>
      <td>
        <a href="?id=<?= $r['id'] ?>&status=In Progress" class="btn btn-sm btn-warning">In Progress</a>
        <a href="?id=<?= $r['id'] ?>&status=Resolved" class="btn btn-sm btn-success">Resolve</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body></html>
