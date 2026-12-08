<?php
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = connectDatabase();

$username = 'admin';
$password = 'PunkeAdmin01';
$role = 'admin';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (username, password, role) VALUES (:username, :hash, :role)'
);
$stmt->execute([
    ':username' => $username,
    ':hash' => $hash,
    ':role' => $role,
]);

echo 'User account created.';