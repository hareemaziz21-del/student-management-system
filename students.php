<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
require 'db.php';

// fetch students
$students = $pdo->query('SELECT * FROM students')->fetchAll();

// last 5 logs safely
$logs = [];
if (file_exists('logs.txt')) {
    $lines = file('logs.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $logs = array_slice(array_reverse($lines), 0, 5);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Students - Student System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-dashboard">
  <div class="container">
    <div style="display:flex; align-items:center; gap:16px;">
      <div class="logo">SMS</div>
      <div style="flex:1;">
        <h2 class="title">Student Dashboard</h2>
        <div class="small">Logged in as <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></div>
      </div>
      <div style="text-align:right;">
        <a class="btn ghost" href="logout.php">Logout</a>
      </div>
    </div>

    <hr style="margin:18px 0;border:none;border-top:1px solid #eef2f7;">

    <div style="display:flex; gap:18px; flex-wrap:wrap;">
      <div style="flex:0 1 320px; min-width:280px;">
        <h3 style="margin:0 0 12px 0;">Add Student</h3>
        <form action="add_student.php" method="post" novalidate>
          <div class="form-row"><label>Name</label><input type="text" name="name" required></div>
          <div class="form-row"><label>Age</label><input type="number" name="age" required></div>
          <div class="form-row"><label>Grade</label><input type="text" name="grade" required></div>
          <div class="actions"><button class="btn" type="submit">Add Student</button></div>
        </form>

        <h3 style="margin-top:20px;">Recent Activity</h3>
        <ul class="logs">
          <?php if (empty($logs)) echo "<li class='small'>No logs yet.</li>"; ?>
          <?php foreach ($logs as $l) echo "<li>".htmlspecialchars($l)."</li>"; ?>
        </ul>
      </div>

      <div style="flex:1 1 560px; min-width:280px;">
        <h3 style="margin-top:0;">Students List</h3>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>ID</th><th>Name</th><th>Age</th><th>Grade</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php if (empty($students)) : ?>
                <tr><td colspan="5" class="small">No students found.</td></tr>
              <?php else: foreach ($students as $s): ?>
                <tr>
                  <td><?= $s['id'] ?></td>
                  <td><?= htmlspecialchars($s['name']) ?></td>
                  <td><?= $s['age'] ?></td>
                  <td><?= htmlspecialchars($s['grade']) ?></td>
                  <td>
                    <a href="edit_student.php?id=<?= $s['id'] ?>" class="small">Edit</a> |
                    <a href="delete_student.php?id=<?= $s['id'] ?>" class="small" onclick="return confirm('Delete this student?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>

        <div style="margin-top:14px; display:flex; gap:8px; align-items:center;">
          <a class="btn" href="export_json.php" target="_blank">Export JSON</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
