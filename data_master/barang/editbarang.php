
<?php
include '../../db.php';
include '../../helpers/auth.php';
include '../../helpers/header.php';

$id = (int)($_GET['id'] ?? 0); // amankan input
if ($id <= 0) {
    echo '<div class="content p-4"><div class="alert alert-danger">ID tidak valid.</div></div>';
    exit;
}

$data = $conn->query("SELECT * FROM barang WHERE idbarang=$id")->fetch_assoc();
if (!$data) {
    echo '<div class="content p-4"><div class="alert alert-warning">Data barang tidak ditemukan.</div></div>';
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $jenis  = trim($_POST['jenis'] ?? '');
    $idsatuan = (int)($_POST['idsatuan'] ?? 0);
    $status = (int)($_POST['status'] ?? 0);
    $harga  = (int)($_POST['harga'] ?? 0);

    // sederhana: validasi minimal sebelum update
    if ($nama === '') {
        $err = 'Nama barang tidak boleh kosong.';
    } else {
        $stmt = $conn->prepare("UPDATE barang 
            SET nama=?, jenis=?, idsatuan=?, status=?, harga=? 
            WHERE idbarang=?");
        $stmt->bind_param("siiiii", $nama, $jenis, $idsatuan, $status, $harga, $id);
        if ($stmt->execute()) {
            header("Location: indexbarang.php");
            exit;
        } else {
            $err = $stmt->error;
        }
    }
}
?>

<div class="content p-4">
  <div class="card mx-auto shadow-sm" style="max-width:900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">Edit Barang</h4>
        <small class="text-muted">Perbarui informasi barang dengan hati-hati</small>
      </div>
      <div>
        <a href="indexbarang.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
      </div>
    </div>

    <div class="card-body">
      <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>

      <form method="POST" class="row g-3 needs-validation" novalidate>
        <div class="col-12 col-md-8">
          <label class="form-label">Nama Barang</label>
          <input type="text" name="nama" class="form-control form-control-lg" required maxlength="255"
                 value="<?= htmlspecialchars($data['nama']) ?>">
          <div class="invalid-feedback">Nama barang wajib diisi.</div>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Jenis</label>
          <input type="text" name="jenis" class="form-control" maxlength="1"
                 value="<?= htmlspecialchars($data['jenis']) ?>">
          <div class="form-text">Gunakan kode jenis (1 karakter) jika diperlukan.</div>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Satuan (ID)</label>
          <input type="number" name="idsatuan" class="form-control" min="0"
                 value="<?= htmlspecialchars($data['idsatuan']) ?>">
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Harga</label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga" class="form-control" min="0" step="1"
                   value="<?= htmlspecialchars($data['harga']) ?>">
          </div>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="1" <?= isset($data['status']) && $data['status'] == 1 ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= isset($data['status']) && $data['status'] == 0 ? 'selected' : '' ?>>Tidak Aktif</option>
          </select>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
          <a href="indexbarang.php" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>

    <div class="card-footer text-muted small">
      ID Barang: <?= htmlspecialchars($data['idbarang']) ?> • Terakhir diupdate: <?= htmlspecialchars($data['updated_at'] ?? '-') ?>
    </div>
  </div>
</div>

<script>
// Simple client-side bootstrap validation
(function () {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>