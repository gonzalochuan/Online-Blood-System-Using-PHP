<?php
require_once __DIR__.'/../../lib/auth.php';
require_login();
require_role(['admin','staff']);
include __DIR__.'/../partials/header.php';

// Add stock
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['blood_type_id'])) {
  $pdo = db();
  $pdo->beginTransaction();
  try {
    $bt = intval($_POST['blood_type_id']);
    $qty = max(0, intval($_POST['quantity_ml']));
    $exp = $_POST['expiration_date'] ?: null;
    $hospital_id = null;
    $stmt = $pdo->prepare('INSERT INTO blood_inventory (blood_type_id, quantity_ml, expiration_date, hospital_id, updated_at) VALUES (?,?,?,?,NOW())');
    $stmt->execute([$bt, $qty, $exp, $hospital_id]);
    $pdo->commit();
  } catch (Throwable $e) { $pdo->rollBack(); echo '<div class="text-red-700">'.$e->getMessage().'</div>'; }
}

$rows = db()->query('SELECT bi.*, bt.name type_name FROM blood_inventory bi JOIN blood_types bt ON bt.id=bi.blood_type_id ORDER BY bi.expiration_date IS NULL, bi.expiration_date')->fetchAll();
$types = db()->query('SELECT * FROM blood_types ORDER BY name')->fetchAll();
?>
<h1 class="text-xl font-semibold mb-4">Blood Inventory</h1>
<div class="bg-white p-4 rounded shadow border mb-6">
  <form method="post" class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div>
      <label class="block text-sm">Blood Type</label>
      <select name="blood_type_id" class="border rounded p-2 w-full" required>
        <?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-sm">Quantity (ml)</label>
      <input type="number" name="quantity_ml" class="border rounded p-2 w-full" required>
    </div>
    <div>
      <label class="block text-sm">Expiration Date</label>
      <input type="date" name="expiration_date" class="border rounded p-2 w-full">
    </div>
    <div class="flex items-end"><button class="bg-red-700 text-white px-4 py-2 rounded w-full">Add Stock</button></div>
  </form>
</div>
<div class="bg-white p-4 rounded shadow border overflow-x-auto">
  <table class="w-full text-left text-sm">
    <thead><tr class="border-b"><th class="py-2">Type</th><th>Quantity (ml)</th><th>Expiration</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr class="border-b">
          <td class="py-2"><?= e($r['type_name']) ?></td>
          <td><?= e($r['quantity_ml']) ?></td>
          <td><?= e($r['expiration_date'] ?: '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__.'/../partials/footer.php'; ?>
