<?php
// DB connection
$conn = new mysqli("localhost","root","","student_db");
if ($conn->connect_error) die('DB connection error: ' . $conn->connect_error);
$conn->set_charset('utf8mb4');
// ensure table exists (safe to run each request)
$conn->query("CREATE TABLE IF NOT EXISTS students (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150), email VARCHAR(200)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
      $id = (int)($_POST['id'] ?? 0);
      $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
      if ($id > 0 && $name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=? WHERE id=?");
        $stmt->bind_param('ssi', $name, $email, $id);
        $stmt->execute();
        $stmt->close();
        $msg = "Updated!";
      } else {
        $msg = "Provide valid name and email.";
      }
    }
}
if (isset($_GET['delete'])) {
  $id = (int)($_GET['delete'] ?? 0);
  if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    $msg = "Deleted!";
  }
}

$edit = null;
if (isset($_GET['edit'])) {
  $eid = (int)($_GET['edit'] ?? 0);
  if ($eid > 0) {
    $stmt = $conn->prepare("SELECT id,name,email FROM students WHERE id=?");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $res = $stmt->get_result();
    $edit = $res->fetch_assoc();
    $stmt->close();
  }
}

$students = $conn->query("SELECT * FROM students ORDER BY id ASC");
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Student Records</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-3">
<div class="container">
  <h2>Student Records</h2>
  <?php if ($msg): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>
  <?php if ($edit): ?>
  <form method="POST" class="mb-3">
    <input type="hidden" name="id" value="<?= $edit['id'] ?>">
    <div class="row g-2">
      <div class="col-md-4"><input class="form-control" name="name" value="<?= htmlspecialchars($edit['name']) ?>"></div>
      <div class="col-md-4"><input class="form-control" name="email" value="<?= htmlspecialchars($edit['email']) ?>"></div>
      <div class="col-md-4"><button class="btn btn-success" name="update">Update</button></div>
    </div>
  </form>
  <?php endif; ?>
  <div class="table-responsive">
  <table class="table table-bordered table-sm">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    <?php while ($r = $students->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['email']) ?></td>
      <td>
        <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
  </div>
</div>
</body></html>
