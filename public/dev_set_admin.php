<?php
// DEVELOPMENT: Set known passwords for seeded users. Remove this file in production.
require_once __DIR__.'/../lib/db.php';
$users = [
  // Set single admin account
  ['admin@gmail.com','admin123'],
];
foreach ($users as [$email,$pwd]) {
  $hash = password_hash($pwd, PASSWORD_BCRYPT);
  // Update the admin row regardless of previous email
  $stmt = db()->prepare("UPDATE users SET email=?, password_hash=? WHERE role='admin' LIMIT 1");
  $stmt->execute([$email, $hash]);
}
echo 'Admin credentials set to admin@gmail.com / admin123. Delete this file afterwards.';
