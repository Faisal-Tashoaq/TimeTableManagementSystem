<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'POST required.'], 405);
$data = request_data();
$role = (string)($data['role'] ?? '');
$username = trim((string)($data['username'] ?? ''));
$password = (string)($data['password'] ?? '');

if (!in_array($role, ['admin','staff','student'], true) || $username === '' || $password === '') {
    json_response(['success'=>false,'message'=>'Enter your username, password and account type.'], 422);
}

$stmt = $pdo->prepare('SELECT id, role, username, password_hash, full_name, email, phone FROM users WHERE username=? AND role=? AND is_active=1 LIMIT 1');
$stmt->execute([$username, $role]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    json_response(['success'=>false,'message'=>'Invalid login details.'], 401);
}

session_regenerate_id(true);
unset($user['password_hash']);
$_SESSION['user'] = $user;
json_response(['success'=>true,'user'=>$user]);
