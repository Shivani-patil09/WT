<?php
$conn = new mysqli("localhost","root","","waste_db");
if ($conn->connect_error) die('DB connection error: ' . $conn->connect_error);
$conn->set_charset('utf8');
$conn->query("CREATE TABLE IF NOT EXISTS waste_reports (id INT AUTO_INCREMENT PRIMARY KEY, location VARCHAR(200), waste_type ENUM('Plastic','Paper','Metal','Other'), description TEXT, status ENUM('Pending','Assigned','Collected') DEFAULT 'Pending', reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $loc = $conn->real_escape_string(trim($_POST['location'] ?? ''));
  $type = $_POST['waste_type'] ?? 'Other';
  // validate type
  $allowed = ['Plastic','Paper','Metal','Other'];
  if (!in_array($type, $allowed)) $type = 'Other';
  $type = $conn->real_escape_string($type);
  $desc = $conn->real_escape_string(trim($_POST['description'] ?? ''));
  if ($loc !== '') {
    $conn->query("INSERT INTO waste_reports (location, waste_type, description) VALUES ('$loc','$type','$desc')");
    $msg = "Waste report submitted! Authority has been notified.";
  } else {
    $msg = "Location is required.";
  }
}

if (isset($_GET['assign'])) {
  $id = (int)$_GET['assign'];
  $conn->query("UPDATE waste_reports SET status='Assigned' WHERE id=$id");
}

$reports = $conn->query("SELECT * FROM waste_reports ORDER BY reported_at DESC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Waste Collection</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2>Waste Collection System</h2>
  <?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
  <div class="row">
    <div class="col-md-5">
      <h4>Report Waste</h4>
      <form method="POST">
        <input class="form-control mb-2" name="location" placeholder="Location / Area" required>
        <select class="form-control mb-2" name="waste_type">
          <option>Plastic</option><option>Paper</option><option>Metal</option><option>Other</option>
        </select>
        <textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>
        <button class="btn btn-primary">Submit Report</button>
      </form>
    </div>
    <div class="col-md-7">
      <h4>All Reports</h4>
      <table class="table table-sm table-bordered">
        <tr><th>Location</th><th>Type</th><th>Status</th><th>Action</th></tr>
        <?php while ($r = $reports->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['location']) ?></td>
          <td><?= $r['waste_type'] ?></td>
          <td><?= $r['status'] ?></td>
          <td><?php if ($r['status']==='Pending'): ?><a href="?assign=<?= $r['id'] ?>">Assign</a><?php endif; ?></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>
</div>
</body></html>
