<?php
require_once __DIR__ . '/../../db.php';
include '../../helpers/header.php';

$status = $_GET['status'] ?? 'aktif';

// Tentukan view berdasarkan status
$query = ($status === 'semua')
    ? "SELECT * FROM v_vendor ORDER BY idvendor"
    : "SELECT * FROM v_vendor_aktif ORDER BY idvendor";

$data = $conn->query($query);
?>

<div class="content">
  <div class="card-custom">
<!-- Header Judul & Filter -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold text-primary mb-0">📦 Data Vendor</h3>

      <form method="GET" class="d-flex align-items-center">
        <label class="me-2 fw-semibold">Tampilkan:</label>
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>Semua</option>
        </select>
      </form>
    </div>

    <!-- Tombol Tambah -->
    <div class="mb-3">
      <a href="tambahvendor.php" class="btn btn-primary btn-sm">+ Tambah Vendor</a>
    </div>

<table class="table table-striped">
<thead>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Badan Hukum</th>
    <?php if ($status === 'semua') : ?>
            <th>Status</th>
          <?php endif; ?>
    <th>Aksi</th>
  </tr>
</thead>
<tbody>
  <?php if ($data->num_rows > 0): ?>
    <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
              <td><?= $row['idvendor'] ?></td>
              <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
              <td><?= htmlspecialchars($row['badan_hukum']) ?></td>
              <?php if ($status === 'semua') : ?>
                <td>
                  <?= $row['status'] == 1
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Tidak Aktif</span>'
                  ?>
                </td>
              <?php endif; ?>
              <td>
                <a href="editvendor.php?id=<?= $row['idvendor'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapusvendor.php?id=<?= $row['idvendor'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                  Hapus
                </a>
              </td>
            </tr>
<?php endwhile; ?>
  <?php else: ?>
    <tr>
      <td colspan="<?= $status === 'semua' ? 4 : 3 ?>" class="text-center">Tidak ada data vendor.</td>
    </tr>
  <?php endif; ?>
</tbody>
</table>
</div>
</div>
