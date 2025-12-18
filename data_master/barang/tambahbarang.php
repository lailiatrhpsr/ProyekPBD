<?php
// tambahbarang.php
include '../../db.php';
include '../../helpers/auth.php';


$err = '';

/* Ambil daftar satuan untuk select (id + nama satuan) */
$satuanList = [];
$rs = $conn->query("SELECT idsatuan, nama_satuan FROM satuan ORDER BY nama_satuan ASC");
if ($rs) {
    while ($r = $rs->fetch_assoc()) {
        $satuanList[] = $r;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil input dan sanitasi
    $nama = trim($_POST['nama_barang'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $idsatuan = intval($_POST['idsatuan'] ?? 0);
    $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;
    $harga = $_POST['harga'] ?? '';

    // validasi sederhana
    if ($nama === '') {
        $err = 'Nama barang tidak boleh kosong.';
    } elseif (!is_numeric($harga) || (float)$harga < 0) {
        $err = 'Harga harus berupa angka >= 0.';
    } elseif ($jenis === '') {
        $err = 'Jenis barang harus diisi.';
    } elseif ($idsatuan <= 0) {
        $err = 'Pilih satuan barang.';
    } else {
        $harga = (int) round($harga);

        // Prepared statement: masukkan semua kolom wajib
        $stmt = $conn->prepare("
          INSERT INTO barang (nama, jenis, idsatuan, status, harga)
          VALUES (?, ?, ?, ?, ?)
        ");
        if ($stmt) {
            $stmt->bind_param('ssiii', $nama, $jenis, $idsatuan, $status, $harga);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: indexbarang.php");
                exit;
            } else {
                $err = 'Gagal menyimpan data: ' . $stmt->error;
                $stmt->close();
            }
        } else {
            $err = 'Gagal menyiapkan query: ' . $conn->error;
        }
    }
}
include '../../helpers/header.php';
?>

<div class="content p-4">
  <div class="card mx-auto shadow-sm" style="max-width:900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">➕ Tambah Barang</h4>
        <small class="text-muted">Tambahkan barang baru ke dalam katalog</small>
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
        <!-- Nama Barang -->
        <div class="col-md-8">
          <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
          <input type="text" name="nama_barang" id="nama_barang" class="form-control form-control-lg"
                 required maxlength="255" value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>">
          <div class="invalid-feedback">Nama barang wajib diisi.</div>
        </div>

        <!-- Jenis -->
        <div class="col-md-4">
          <label for="jenis" class="form-label fw-semibold">Jenis</label>
          <input type="text" name="jenis" id="jenis" class="form-control" maxlength="10"
                 required value="<?= htmlspecialchars($_POST['jenis'] ?? '') ?>">
          <div class="form-text">Kode atau kategori singkat (mis. A, B, makanan).</div>
        </div>

        <!-- Satuan (pilih menampilkan nama satuan) -->
        <div class="col-md-6">
          <label for="idsatuan" class="form-label fw-semibold">Satuan</label>
          <select name="idsatuan" id="idsatuan" class="form-select" required>
            <option value="">-- Pilih Satuan --</option>
            <?php foreach ($satuanList as $s): ?>
              <option value="<?= (int)$s['idsatuan'] ?>"
                <?= (isset($_POST['idsatuan']) && intval($_POST['idsatuan']) === (int)$s['idsatuan']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['nama_satuan']) ?> (ID: <?= (int)$s['idsatuan'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Pilih satuan untuk barang.</div>
        </div>

        <!-- Harga -->
        <div class="col-md-6">
          <label for="harga" class="form-label fw-semibold">Harga</label>
          <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="number" name="harga" id="harga" class="form-control" min="0" step="1"
                   required value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>">
          </div>
          <div class="form-text">Masukkan harga satuan (tanpa pemisah ribuan).</div>
          <div class="invalid-feedback">Harga harus berupa angka dan minimal 0.</div>
        </div>

        <!-- Status -->
        <div class="col-md-4">
          <label for="status" class="form-label fw-semibold">Status</label>
          <select name="status" id="status" class="form-select">
            <option value="1" <?= (isset($_POST['status']) && $_POST['status']=='1') ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= (isset($_POST['status']) && $_POST['status']=='0') ? 'selected' : '' ?>>Tidak Aktif</option>
          </select>
        </div>

        <!-- Tombol Aksi -->
        <div class="col-12 mt-3 d-flex justify-content-end gap-2">
          <a href="indexbarang.php" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>

    <div class="card-footer text-muted small">
      Pastikan data benar sebelum menyimpan.
    </div>
  </div>
</div>

<script>
(function () {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>