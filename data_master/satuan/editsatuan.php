<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../helpers/header.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "ID tidak valid"; exit; }

$stmt = $conn->prepare("SELECT idsatuan, nama_satuan, `status` FROM satuan WHERE idsatuan=?");
$stmt->bind_param('i', $id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_satuan']);
    $status = isset($_POST['status']) && $_POST['status']=='1' ? 1 : 0;
    $up = $conn->prepare("UPDATE satuan SET nama_satuan=?, `status`=? WHERE idsatuan=?");
    $up->bind_param('sii', $nama, $status, $id);
    if ($up->execute()) { header('Location: index.php'); exit; } else $err = $up->error;
}
?>
<div class="content">
  <div class="card-custom">
<h3>Edit Satuan</h3>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label>Nama Satuan</label>
    <input name="nama_satuan" class="form-control" value="<?= htmlspecialchars($row['nama_satuan']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
      <option value="1" <?= $row['status']==1?'selected':'' ?>>Aktif</option>
      <option value="0" <?= $row['status']==0?'selected':'' ?>>Tidak Aktif</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="index.php">Batal</a>
</form>
</div>
</div>
