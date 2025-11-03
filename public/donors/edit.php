<?php
require_once __DIR__.'/../../lib/auth.php';
require_login();
require_role(['admin','staff']);
$id = intval($_GET['id'] ?? 0);
$types = db()->query('SELECT * FROM blood_types ORDER BY name')->fetchAll();
$stmt = db()->prepare('SELECT * FROM donors WHERE id=?');
$stmt->execute([$id]);
$donor = $stmt->fetch();
if (!$donor) { http_response_code(404); echo 'Not found'; exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt = db()->prepare('UPDATE donors SET first_name=?, last_name=?, date_of_birth=?, gender=?, blood_type_id=?, contact_number=?, email=?, last_donation_date=?, medical_history=?, updated_at=NOW() WHERE id=?');
  try {
    $stmt->execute([
      trim($_POST['first_name']),
      trim($_POST['last_name']),
      $_POST['date_of_birth'] ?: null,
      $_POST['gender'] ?: null,
      intval($_POST['blood_type_id']) ?: null,
      trim($_POST['contact_number']),
      trim($_POST['email']),
      $_POST['last_donation_date'] ?: null,
      trim($_POST['medical_history']),
      $id
    ]);
    header('Location: list.php'); exit;
  } catch (Throwable $e) { $err = $e->getMessage(); }
}
include __DIR__.'/../partials/header.php';
?>
<h1 class="text-xl font-semibold mb-4">Edit Donor</h1>
<?php if ($err): ?><div class="mb-4 text-red-700 bg-red-100 p-3 rounded"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="bg-white p-4 rounded shadow border grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm">First Name</label>
    <input name="first_name" class="border rounded p-2 w-full" value="<?= e($donor['first_name']) ?>" required>
  </div>
  <div>
    <label class="block text-sm">Last Name</label>
    <input name="last_name" class="border rounded p-2 w-full" value="<?= e($donor['last_name']) ?>" required>
  </div>
  <div>
    <label class="block text-sm">Date of Birth</label>
    <input type="date" name="date_of_birth" class="border rounded p-2 w-full" value="<?= e($donor['date_of_birth']) ?>">
  </div>
  <div>
    <label class="block text-sm">Gender</label>
    <select name="gender" class="border rounded p-2 w-full">
      <?php foreach(['','Male','Female','Other'] as $g): ?>
        <option <?= $donor['gender']===$g?'selected':'' ?> value="<?= e($g) ?>"><?= e($g?:'Select') ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="block text-sm">Blood Type</label>
    <select name="blood_type_id" class="border rounded p-2 w-full">
      <option value="">Select</option>
      <?php foreach ($types as $t): ?>
        <option <?= ($donor['blood_type_id']==$t['id'])?'selected':'' ?> value="<?= $t['id'] ?>"><?= e($t['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="block text-sm">Contact Number</label>
    <input name="contact_number" class="border rounded p-2 w-full" value="<?= e($donor['contact_number']) ?>">
  </div>
  <div>
    <label class="block text-sm">Email</label>
    <input type="email" name="email" class="border rounded p-2 w-full" value="<?= e($donor['email']) ?>">
  </div>
  <div>
    <label class="block text-sm">Last Donation Date</label>
    <input type="date" name="last_donation_date" class="border rounded p-2 w-full" value="<?= e($donor['last_donation_date']) ?>">
  </div>
  <div class="md:col-span-2">
    <label class="block text-sm">Medical History</label>
    <textarea name="medical_history" class="border rounded p-2 w-full" rows="3"><?= e($donor['medical_history']) ?></textarea>
  </div>
  <div class="md:col-span-2">
    <button class="bg-red-700 text-white px-4 py-2 rounded">Save</button>
    <a href="list.php" class="ml-2 text-gray-600">Cancel</a>
  </div>
</form>
<?php include __DIR__.'/../partials/footer.php'; ?>
