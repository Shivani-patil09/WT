<?php
// Include database configuration
require_once 'config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['insert'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $conn->query("INSERT INTO students (name, email) VALUES ('$name', '$email')");
        $msg = "Record inserted.";
    } elseif (isset($_POST['update'])) {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $conn->query("UPDATE students SET name='$name', email='$email' WHERE id=$id");
        $msg = "Record updated.";
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    $msg = "Record deleted.";
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
}
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Student DB</title>
<style>body{font-family:Arial;padding:20px} table{border-collapse:collapse;width:100%} td,th{border:1px solid #ccc;padding:8px} input{margin:4px;padding:6px} .msg{color:green}</style>
</head>
<body>
<h2>Student Records</h2>
<?php if ($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>

<?php if ($edit): ?>
<h3>Edit Record</h3>
<form method="POST">
  <input type="hidden" name="id" value="<?= $edit['id'] ?>">
  <input type="text" name="name" value="<?= htmlspecialchars($edit['name']) ?>" required>
  <input type="email" name="email" value="<?= htmlspecialchars($edit['email']) ?>" required>
  <button type="submit" name="update">Update</button>
</form>
<?php else: ?>
<h3>Add Record</h3>
<form method="POST">
  <input type="text" name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <button type="submit" name="insert">Insert</button>
</form>
<?php endif; ?>

<h3>All Students</h3>
<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
  <?php while ($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td>
      <a href="?edit=<?= $row['id'] ?>">Edit</a> |
      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
</body>
</html>
