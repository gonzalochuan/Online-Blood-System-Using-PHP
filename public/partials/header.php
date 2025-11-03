<?php
require_once __DIR__.'/../../lib/auth.php';
$u = auth_user();
$base = (require __DIR__.'/../../config/config.php')['app']['base_url'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Online Blood Donation System</title>
</head>
<body class="bg-gray-50 min-h-screen">
  <nav class="bg-red-700 text-white">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="<?= $base ?>/dashboard.php" class="font-semibold">Blood Donation System</a>
      <div class="space-x-4">
        <?php if ($u): ?>
          <span class="opacity-90">Role: <?= e($u['role']) ?></span>
          <a href="<?= $base ?>/dashboard.php" class="hover:underline">Dashboard</a>
          <a href="<?= $base ?>/donors/list.php" class="hover:underline">Donors</a>
          <a href="<?= $base ?>/blood_types/list.php" class="hover:underline">Blood Types</a>
          <a href="<?= $base ?>/inventory/list.php" class="hover:underline">Inventory</a>
          <a href="<?= $base ?>/logout.php" class="hover:underline">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
  <main class="max-w-7xl mx-auto p-4">
