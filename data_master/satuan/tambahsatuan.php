<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../helpers/header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_satuan']);
    $status = isset($_POST['status']) && $_POST['status']=='1' ? 1 : 0;

    if ($nama === '') $err = 'Nama wajib diisi';
    else {
        $stmt = $conn->prepare("INSERT INTO satuan (nama_satuan, `status`) VALUES (?, ?)");
        $stmt->bind_param('si', $nama, $status);
        if ($stmt->execute()) {
            header('Location: index.php'); exit;
        } else $err = $stmt->error;
    }
}
?>
<div class="content">
  <div class="card-custom"> 
<h3>Tambah Satuan</h3>
<?php if($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label>Nama Satuan</label>
    <input name="nama_satuan" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
      <option value="1">Aktif</option>
      <option value="0">Tidak Aktif</option>
    </select>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="indexsatuan.php">Batal</a>
</form>
</div>
</div>
