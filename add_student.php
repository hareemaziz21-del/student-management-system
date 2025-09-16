<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Karachi'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $grade = trim($_POST['grade'] ?? '');

    // basic validation
    if ($name === '' || $age <= 0 || $grade === '') {
        // you can show an error message by storing in session and redirecting back
        header('Location: students.php');
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO students (name, age, grade) VALUES (?, ?, ?)');
    $stmt->execute([$name, $age, $grade]);

    file_put_contents('logs.txt', "[".date('Y-m-d H:i:s')."] Add: {$_SESSION['username']} added student $name\n", FILE_APPEND);

    header('Location: students.php');
    exit;
}
header('Location: students.php');
exit;
