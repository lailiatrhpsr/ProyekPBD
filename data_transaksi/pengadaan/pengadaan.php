<?php 
session_start();
include '../../db.php';
include '../../helpers/auth.php';

if (!isset($_SESSION['iduser'])) {
  header("Location: ../../login.php");
  exit;
}
$user_id = intval($_SESSION['iduser']);
$error   = "";

// Buat pengadaan baru (vendor dummy = 1)
if (isset($_POST['buat_pengadaan'])) {
  $stmt = $conn->prepare("CALL sp_insert_pengadaan(1, ?)");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->close();

  // Ambil ID pengadaan terakhir
  $q = $conn->prepare("SELECT idpengadaan FROM pengadaan WHERE user_iduser=? ORDER BY idpengadaan DESC LIMIT 1");
  $q->bind_param("i", $user_id);
  $q->execute();
  $r = $q->get_result()->fetch_assoc();
  $q->close();

  if ($r && isset($r['idpengadaan'])) {
    header("Location: tambahpengadaan.php?id=" . $r['idpengadaan']);
    exit;
  } else {
    $error = "Gagal mendapatkan ID pengadaan baru.";
  }
}

if (is_superadmin()) {
    // Superadmin bisa melihat semua pengadaan
    $pengadaan = $conn->query("SELECT * FROM v_pengadaan_detail ORDER BY idpengadaan DESC");
} elseif (is_admin()) {
    // Admin hanya bisa melihat pengadaan miliknya
    $stmt = $conn->prepare("SELECT * FROM v_pengadaan_detail WHERE user_iduser = ? ORDER BY idpengadaan DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $pengadaan = $stmt->get_result();
} else {
    // Fallback jika role tidak dikenali
    $pengadaan = $conn->query("SELECT * FROM v_pengadaan_detail WHERE 1=0");
}

include '../../helpers/header.php';
?>

<div class="content">
  <div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">📦 Data Pengadaan</h2>
    </div>

    <!-- Tombol tambah pengadaan -->
    <div class="mb-3">
      <form method="POST">
        <button type="submit" name="buat_pengadaan" class="btn btn-success">+ Tambah Pengadaan</button>
      </form>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Tabel pengadaan -->
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th>ID</th>
          <th>Tanggal</th>
          <th>Vendor</th>
          <th>User</th>
          <th>Status</th>
          <th>Total</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $seen = [];
        while($row = $pengadaan->fetch_assoc()):
          if (in_array($row['idpengadaan'], $seen)) continue;
          $seen[] = $row['idpengadaan'];
        ?>
          <tr>
            <td><?= $row['idpengadaan'] ?></td>
            <td><?= date('Y-m-d H:i:s', strtotime($row['timestamp'])) ?></td>
            <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>
              <?php 
                if ($row['status'] == '0') {
                  echo '<span class="badge bg-secondary">Proses</span>';
                } elseif ($row['status'] == '1') {
                  echo '<span class="badge bg-success">Selesai</span>';
                }
              ?>
            </td>
            <td>Rp<?= number_format($row['total_nilai'], 0, ',', '.') ?></td>
            <td>
              <a href="detailpengadaan.php?id=<?= $row['idpengadaan'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>         
</div>


