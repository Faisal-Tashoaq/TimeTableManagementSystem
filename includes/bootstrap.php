<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function request_data(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);
    return is_array($data) ? $data : $_POST;
}
function require_login(): array {
    if (empty($_SESSION['user'])) json_response(['success'=>false,'message'=>'Please log in.'], 401);
    return $_SESSION['user'];
}
function require_role(array $roles): array {
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        json_response(['success'=>false,'message'=>'You do not have permission for this action.'], 403);
    }
    return $user;
}
function clean_string(array $data, string $key, int $max = 190): string {
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '' || mb_strlen($value) > $max) {
        json_response(['success'=>false,'message'=>"Invalid or missing field: {$key}"], 422);
    }
    return $value;
}
function time_to_minutes(string $time): int {
    $parts = explode(':', $time);
    return ((int)$parts[0] * 60) + (int)$parts[1];
}
