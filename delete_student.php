<?php
session_start();
require 'db.php';
date_default_timezone_set('Asia/Karachi'); 

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);
    file_put_contents('logs.txt', "[".date('Y-m-d H:i:s')."] Delete: {$_SESSION['username']} deleted student id $id\n", FILE_APPEND);
}
header('Location: students.php');
exit;
