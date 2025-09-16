<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Karachi'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        setcookie('last_login', date('Y-m-d H:i:s'), time()+60*60*24*30);
        file_put_contents('logs.txt', "[".date('Y-m-d H:i:s')."] Login: $username\n", FILE_APPEND);
        header('Location: students.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Student System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="page-login">
  <div class="container container--narrow">
    <div class="header">
      <div class="logo">SMS</div>
      <div>
        <h2 class="title">Welcome back</h2>
        <div class="small">Log in to manage students</div>
      </div>
    </div>

    <?php if (!empty($error)) echo "<p style='color:#c0392b;font-weight:600;'>".htmlspecialchars($error)."</p>"; ?>

    <form method="post" novalidate>
      <div class="form-row">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>
      </div>
      <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Login</button>
        <a class="btn ghost" href="register.php">Create account</a>
      </div>
    </form>
  </div>
</body>
</html>
