<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../helpers/header.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "ID tidak valid"; exit; }

$stmt = $conn->prepare("SELECT idvendor, nama_vendor, badan_hukum, `status` FROM vendor WHERE idvendor=?");
$stmt->bind_param('i', $id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_vendor']);
    $badan = $_POST['badan_hukum'] ?? 'T';
    $status = isset($_POST['status']) && $_POST['status']=='1' ? 1 : 0;
    $up = $conn->prepare("UPDATE vendor SET nama_vendor=?, badan_hukum=?, `status`=? WHERE idvendor=?");
    $up->bind_param('ssii', $nama, $badan, $status, $id);
    if ($up->execute()) { header('Location: indexvendor.php'); exit; } else $err = $up->error;
}
?>
<div class="content p-4">
  <div class="card shadow-sm mx-auto" style="max-width:900px;">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">Edit Vendor</h4>
      </div>
      <div>
        <a href="indexvendor.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
      </div>
    </div>

    <div class="card-body">
      <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>">

        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label fw-semibold">Nama Vendor</label>
            <input name="nama_vendor" class="form-control form-control-lg" value="<?= htmlspecialchars($row['nama_vendor']) ?>" required maxlength="255" />
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select form-select-lg">
              <option value="1" <?= intval($row['status']) === 1 ? 'selected' : '' ?>>Aktif</option>
              <option value="0" <?= intval($row['status']) === 0 ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Badan Hukum</label>
            <div class="input-group">
              <select name="badan_hukum" class="form-select">
                <option value="Y" <?= $row['badan_hukum'] === 'Y' ? 'selected' : '' ?>>PT / CV</option>
                <option value="T" <?= $row['badan_hukum'] === 'T' ? 'selected' : '' ?>>UD</option>
              </select>
              <span class="input-group-text text-muted">Tipe</span>
            </div>
            <div class="form-text">Pilih bentuk badan usaha vendor.</div>
          </div>

          <div class="col-md-6 d-flex align-items-end justify-content-end">
            <div class="d-flex gap-2">
              <a href="indexvendor.php" class="btn btn-outline-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
/* Styling kecil untuk mempercantik form */
.card-header h4 { font-weight: 700; }
.form-label.fw-semibold { font-weight: 600; }
.card { border-radius: 10px; }
.btn-primary { min-width: 140px; }
@media (max-width: 576px) {
  .card { margin: 0 12px; }
}
</style>
