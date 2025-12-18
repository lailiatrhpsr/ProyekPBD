<?php
require_once __DIR__ . '/../../db.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_vendor']);
    $badan = $_POST['badan_hukum'] ?? 'T';
    $status = isset($_POST['status']) && $_POST['status']=='1' ? 1 : 0;

    if ($nama === '') $err = 'Nama wajib';
    else {
        $stmt = $conn->prepare("INSERT INTO vendor (nama_vendor, badan_hukum, `status`) VALUES (?, ?, ?)");
        $stmt->bind_param('ssi', $nama, $badan, $status);
        if ($stmt->execute()) { header('Location: indexvendor.php'); exit; } else $err = $stmt->error;
    }
}
require_once __DIR__ . '/../../helpers/header.php';
?>
<div class="content">
  <div class="card-custom">
<h3>Tambah Vendor</h3>
<?php if($err): ?><div class="alert alert-danger"><?=htmlspecialchars($err)?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label>Nama Vendor</label><input class="form-control" name="nama_vendor"></div>
  <div class="mb-3"><label>Badan Hukum</label>
    <select name="badan_hukum" class="form-select"><option value="Y">Y</option><option value="T">T</option></select>
  </div>
  <div class="mb-3"><label>Status</label>
    <select name="status" class="form-select"><option value="1">Aktif</option><option value="0">Tidak Aktif</option></select>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="indexvendor.php">Batal</a>
</form>
</div>
</div>
