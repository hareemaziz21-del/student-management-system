<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Karachi'); 

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $grade = trim($_POST['grade'] ?? '');

    if ($id > 0 && $name !== '' && $age > 0 && $grade !== '') {
        $stmt = $pdo->prepare('UPDATE students SET name = ?, age = ?, grade = ? WHERE id = ?');
        $stmt->execute([$name, $age, $grade, $id]);
        file_put_contents('logs.txt', "[".date('Y-m-d H:i:s')."] Update: {$_SESSION['username']} updated student id $id\n", FILE_APPEND);
    }

    header('Location: students.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: students.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-edit">
  <div class="container container--narrow">
    <div class="header">
      <div class="logo">SMS</div>
      <div>
        <h2 class="title">Edit Student</h2>
        <div class="small">ID: <?= $student['id'] ?></div>
      </div>
    </div>

    <form method="post" novalidate>
      <input type="hidden" name="id" value="<?= $student['id'] ?>">
      <div class="form-row"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></div>
      <div class="form-row"><label>Age</label><input type="number" name="age" value="<?= $student['age'] ?>" required></div>
      <div class="form-row"><label>Grade</label><input type="text" name="grade" value="<?= htmlspecialchars($student['grade']) ?>" required></div>

      <div class="actions">
        <button class="btn" type="submit">Update</button>
        <a class="btn ghost" href="students.php">Back</a>
      </div>
    </form>
  </div>
</body>
</html>
