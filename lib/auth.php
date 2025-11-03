<?php
require_once __DIR__.'/db.php';
session_start();

function auth_login($email, $password): bool {
  $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user'] = [
      'id' => $user['id'],
      'email' => $user['email'],
      'role' => $user['role'],
      'name' => $user['name'] ?? ''
    ];
    return true;
  }
  return false;
}

function auth_user() { return $_SESSION['user'] ?? null; }
function auth_logout() { $_SESSION = []; session_destroy(); }
function require_login() { if (!auth_user()) { header('Location: index.php'); exit; } }
function require_role($roles) {
  $u = auth_user();
  if (!$u || !in_array($u['role'], (array)$roles, true)) { http_response_code(403); echo 'Forbidden'; exit; }
}
