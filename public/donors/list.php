<?php
require_once __DIR__.'/../../lib/auth.php';
require_login();
require_role(['admin','staff']);
include __DIR__.'/../partials/header.php';

if (isset($_GET['del'])) {
  $stmt = db()->prepare('DELETE FROM donors WHERE id=?');
  $stmt->execute([intval($_GET['del'])]);
}
$types = db()->query('SELECT * FROM blood_types')->fetchAll();
$typeMap = []; foreach ($types as $t) { $typeMap[$t['id']] = $t['name']; }
$rows = db()->query('SELECT * FROM donors ORDER BY id DESC')->fetchAll();
?>
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Donors</h1>
  <a href="create.php" class="bg-red-700 text-white px-4 py-2 rounded">Add Donor</a>
</div>
<div class="bg-white p-4 rounded shadow border overflow-x-auto">
  <table class="w-full text-left text-sm">
    <thead><tr class="border-b">
      <th class="py-2">Name</th>
      <th>Blood Type</th>
      <th>Contact</th>
      <th>Email</th>
      <th>Last Donation</th>
      <th></th>
    </tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-b">
          <td class="py-2"><?= e($r['first_name'].' '.$r['last_name']) ?></td>
          <td><?= e($typeMap[$r['blood_type_id']] ?? '-') ?></td>
          <td><?= e($r['contact_number']) ?></td>
          <td><?= e($r['email']) ?></td>
          <td><?= e($r['last_donation_date']) ?></td>
          <td class="text-right space-x-2">
            <a class="text-blue-700" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
            <a class="text-red-700" href="list.php?del=<?= $r['id'] ?>" onclick="return confirm('Delete donor?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__.'/../partials/footer.php'; ?>
