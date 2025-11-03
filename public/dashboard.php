<?php
require_once __DIR__.'/../lib/auth.php';
require_login();
$u = auth_user();
include __DIR__.'/partials/header.php';
?>
<h1 class="text-xl font-semibold mb-4">Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <a href="blood_types/list.php" class="bg-white p-6 rounded shadow hover:shadow-md border">
    <div class="text-gray-500">Manage</div><div class="text-lg font-semibold">Blood Types</div>
  </a>
  <a href="donors/list.php" class="bg-white p-6 rounded shadow hover:shadow-md border">
    <div class="text-gray-500">Manage</div><div class="text-lg font-semibold">Donors</div>
  </a>
  <a href="inventory/list.php" class="bg-white p-6 rounded shadow hover:shadow-md border">
    <div class="text-gray-500">Manage</div><div class="text-lg font-semibold">Inventory</div>
  </a>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
