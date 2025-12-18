<?php
include '../../helpers/header.php';
include '../../db.php';

$status = $_GET['status'] ?? 'aktif';

// Pilih view sesuai filter
if ($status == 'semua') {
    $query = "SELECT * FROM v_satuan ORDER BY idsatuan";
} else {
    $query = "SELECT * FROM v_satuan_aktif ORDER BY idsatuan";
}
$data = $conn->query($query);
?>
<div class="content">
<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-primary mb-0">📦 Data Satuan</h3>
    <form method="GET" class="d-flex align-items-center">
      <label class="me-2 fw-semibold">Tampilkan:</label>
      <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
        <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="semua" <?= $status == 'semua' ? 'selected' : '' ?>>Semua</option>
      </select>
    </form>
  </div>

  <div class="mb-3">
    <a href="tambahsatuan.php" class="btn btn-primary btn-sm">+ Tambah Satuan</a>
  </div>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <?php if ($status == 'semua'): ?>
          <th>Status</th>
        <?php endif; ?>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($data && $data->num_rows > 0): ?>
        <?php while($row = $data->fetch_assoc()): ?>
          <tr>
            <td><?= $row['idsatuan'] ?></td>
            <td><?= htmlspecialchars($row['nama_satuan']) ?></td>
            <?php if ($status == 'semua'): ?>
              <td><?= $row['status']=='1' ? 'Aktif' : 'Tidak Aktif' ?></td>
            <?php endif; ?>
            <td>
              <a class="btn btn-sm btn-info" href="editsatuan.php?id=<?= $row['idsatuan'] ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="deletesatuan.php?id=<?= $row['idsatuan'] ?>" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="<?= $status=='semua' ? 4 : 3 ?>">Tidak ada data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>
