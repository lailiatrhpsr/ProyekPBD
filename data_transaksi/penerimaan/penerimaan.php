<?php
session_start();
include '../../db.php';
include '../../helpers/auth.php';


// Cek login
if (!isset($_SESSION['iduser'])) {
    header("Location: ../../login.php");
    exit;
}
$user_id = $_SESSION['iduser'];

// Buat penerimaan baru
if (isset($_POST['buat_penerimaan'])) {
  $pengadaan_id = intval($_POST['pengadaan_id']);
  $user_id      = intval($_SESSION['iduser']);

  $stmt = $conn->prepare("CALL sp_insert_penerimaan(?, ?)");
  $stmt->bind_param("ii", $pengadaan_id, $user_id);
  $stmt->execute();
  while ($conn->more_results() && $conn->next_result()) {}

  $q = $conn->prepare("SELECT idpenerimaan FROM penerimaan WHERE iduser=? ORDER BY idpenerimaan DESC LIMIT 1");
  $q->bind_param("i", $user_id);
  $q->execute();
  $r = $q->get_result()->fetch_assoc();

  if ($r && isset($r['idpenerimaan'])) {
    header("Location: tambahpenerimaan.php?id=" . $r['idpenerimaan']);
    exit;
  } else {
    $error = "Gagal membuat penerimaan.";
  }
}

// Ambil semua penerimaan
if (is_superadmin()) {
    $penerimaan = $conn->query("
        SELECT * FROM v_penerimaan_detail
        ORDER BY idpenerimaan DESC
    ");

// ADMIN → hanya lihat pengadaannya sendiri
} elseif (is_admin()) {
    $stmt2 = $conn->prepare("
        SELECT * FROM   v_penerimaan_detail
        WHERE iduser = ?
        ORDER BY idpenerimaan DESC
    ");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $penerimaan = $stmt2->get_result();
}

// Ambil pengadaan aktif
$pengadaan = $conn->query("
  SELECT * from v_pengadaan_aktif
");

include '../../helpers/header.php';
?>

<div class="content p-4">
  <div class="card-custom">
  <h2 class="fw-bold text-primary mb-4">📦 Data Penerimaan</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

<hr class="my-4">
  <!-- Form tambah penerimaan -->
  <h5 class="mb-3">Tambah Penerimaan Baru</h5>
  <form method="POST" class="row g-3 align-items-end">
    <div class="col-md-6">
      <label class="form-label">Pilih Pengadaan</label>
      <select name="pengadaan_id" class="form-select" required>
        <option value="">-- Pilih Pengadaan --</option>
        <?php while($p = $pengadaan->fetch_assoc()): ?>
          <option value="<?= $p['idpengadaan'] ?>">#<?= $p['idpengadaan'] ?> - <?= htmlspecialchars($p['nama_vendor']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" name="buat_penerimaan" class="btn btn-success w-100">Buat Penerimaan</button>
    </div>
  </form>

  <!-- Tabel penerimaan -->
   <hr class="my-4">
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Tanggal</th>
        <th>Vendor</th>
        <th>User</th>
        <th>Status</th>
        <th>Total Pengadaan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $penerimaan->fetch_assoc()): ?>
        <tr>
          <td><?= $row['idpenerimaan'] ?></td>
          <td><?= $row['created_at'] ?></td>
          <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td>
            <?php 
              if ($row['status'] == '0') {
                echo '<span class="badge bg-warning">Proses</span>';
              } elseif ($row['status'] == '1') {
                echo '<span class="badge bg-success">Selesai</span>';
              } else {
                echo '<span class="badge bg-secondary">Draft</span>'; // atau sesuai kebutuhan
              }
            ?>
          </td>
          <td>Rp<?= number_format($row['total_nilai']) ?></td>
          <td><a href="detailpenerimaan.php?id=<?= $row['idpenerimaan'] ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</div>
