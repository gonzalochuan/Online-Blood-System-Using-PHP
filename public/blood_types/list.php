<?php
require_once __DIR__.'/../../lib/auth.php';
require_login();
require_role(['admin','staff']);
include __DIR__.'/../partials/header.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['name']) && $_POST['name'] !== '') {
    $stmt = db()->prepare('INSERT INTO blood_types(name) VALUES (?)');
    $stmt->execute([trim($_POST['name'])]);
  }
  if (isset($_POST['delete_id'])) {
    $stmt = db()->prepare('DELETE FROM blood_types WHERE id=?');
    $stmt->execute([intval($_POST['delete_id'])]);
  }
}
$rows = db()->query('SELECT * FROM blood_types ORDER BY name')->fetchAll();
?>
<h1 class="text-xl font-semibold mb-4">Blood Types</h1>
<div class="bg-white p-4 rounded shadow border">
  <form method="post" class="flex gap-2 mb-4">
    <input name="name" placeholder="e.g. A+" class="border rounded p-2" required>
    <button class="bg-red-700 text-white px-4 rounded">Add</button>
  </form>
  <table class="w-full text-left">
    <thead><tr class="border-b"><th class="py-2">Name</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-b">
          <td class="py-2"><?= e($r['name']) ?></td>
          <td class="py-2 text-right">
            <form method="post" onsubmit="return confirm('Delete?')">
              <input type="hidden" name="delete_id" value="<?= $r['id'] ?>">
              <button class="text-red-700">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__.'/../partials/footer.php'; ?>
