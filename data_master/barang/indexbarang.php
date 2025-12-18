<?php
include '../../helpers/header.php';
include '../../db.php';

$status = $_GET['status'] ?? 'aktif';

// Tentukan view berdasarkan status
$query = ($status === 'semua')
    ? "SELECT * FROM v_barang ORDER BY idbarang"
    : "SELECT * FROM v_barang_aktif ORDER BY idbarang";

$data = $conn->query($query);

if (!empty($_SESSION['success'])) {
  echo '<div class="alert alert-success">'.htmlspecialchars($_SESSION['success']).'</div>';
  unset($_SESSION['success']);
}
if (!empty($_SESSION['error'])) {
  echo '<div class="alert alert-danger">'.htmlspecialchars($_SESSION['error']).'</div>';
  unset($_SESSION['error']);
}
?>

<div class="content">
  <div class="card-custom">

    <!-- Header Judul & Filter -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold text-primary mb-0">📦 Data Barang</h3>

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
      <a href="tambahbarang.php" class="btn btn-primary btn-sm">+ Tambah Barang</a>
    </div>

    <!-- Tabel Data Barang -->
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th>ID</th>
          <th>Jenis</th>
          <th>Nama Barang</th>
          <th>Satuan</th>
          <th>Harga</th>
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
              <td><?= $row['idbarang'] ?></td>
              <td><?= htmlspecialchars($row['jenis']) ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['nama_satuan']) ?></td>
              <td><?= number_format($row['harga'], 0, ',', '.') ?></td>

              <?php if ($status === 'semua'): ?>
                <td>
                  <?= $row['status'] == 1
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Tidak Aktif</span>'
                  ?>
                </td>
              <?php endif; ?>

              <td>
                <a href="editbarang.php?id=<?= $row['idbarang'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="hapusbarang.php" onsubmit="return confirm('Hapus barang ini? Aksi tidak bisa dibatalkan.');" style="display:inline">
                  <input type="hidden" name="id" value="<?= (int)$row['idbarang'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>

        <?php else: ?>
          <tr>
            <td colspan="<?= ($status === 'semua' ? 7 : 6) ?>" class="text-center text-muted">
              Tidak ada data.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

  </div>
</div>
