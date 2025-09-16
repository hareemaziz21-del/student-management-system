<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if ($username === '' || $password === '') {
        $error = 'Please fill all fields';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
        try {
            $stmt->execute([$username, $hash]);
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            // if username unique constraint fails
            $error = 'Username already exists or error creating account';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Student System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-register">
  <div class="container container--narrow">
    <div class="header">
      <div class="logo">SMS</div>
      <div>
        <h2 class="title">Create Account</h2>
        <div class="small">Register a username to manage students</div>
      </div>
    </div>

    <?php if (!empty($error)) echo "<p style='color:#c0392b;font-weight:600;'>".htmlspecialchars($error)."</p>"; ?>

    <form method="post" novalidate>
      <div class="form-row">
        <label>Username</label>
        <input type="text" name="username" placeholder="Choose a username" required>
      </div>
      <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" placeholder="Choose a password" required>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Register</button>
        <a class="btn ghost" href="login.php">Already have account?</a>
      </div>
    </form>
  </div>
</body>
</html>
