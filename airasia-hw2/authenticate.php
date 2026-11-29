<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

if (!is_string($username) || !is_string($password)) {
    header('Location: login.php?error=1', true, 303);
    exit;
}

$statement = $pdo->prepare(
    'SELECT user_id, username, password, role
     FROM user
     WHERE username = :username'
);
$statement->execute(['username' => trim($username)]);
$user = $statement->fetch();

if ($user === false || !password_verify($password, $user['password'])) {
    header('Location: login.php?error=1', true, 303);
    exit;
}

startSecureSession();
session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['username'] = (string) $user['username'];
$_SESSION['role'] = (string) $user['role'];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

header('Location: card-list.php', true, 303);
exit;