<?php
require_once __DIR__.'/../lib/auth.php';
$config = require __DIR__.'/../config/config.php';
$base = $config['app']['base_url'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  if (auth_login($email, $pass)) { header("Location: {$base}/dashboard.php"); exit; }
  $err = 'Invalid credentials';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Login - Online Blood Donation System</title>
</head>
<body class="bg-red-50 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow rounded p-8 w-full max-w-md">
    <h1 class="text-2xl font-semibold mb-6 text-red-700">Sign in</h1>
    <?php if ($err): ?><div class="mb-4 text-red-700 bg-red-100 p-3 rounded"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Email</label>
        <input name="email" type="email" class="mt-1 w-full border rounded p-2" required />
      </div>
      <div>
        <label class="block text-sm font-medium">Password</label>
        <input name="password" type="password" class="mt-1 w-full border rounded p-2" required />
      </div>
      <button class="w-full bg-red-700 text-white py-2 rounded hover:bg-red-800">Login</button>
    </form>
  </div>
</body>
</html>
