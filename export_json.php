<?php
require 'db.php';
$students = $pdo->query('SELECT * FROM students')->fetchAll();
header('Content-Type: application/json');
echo json_encode($students, JSON_PRETTY_PRINT);
