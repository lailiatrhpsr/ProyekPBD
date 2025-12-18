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

// Buat penjualan baru
if (isset($_POST['buat_penjualan'])) {
  $margin_id = intval($_POST['idmargin_penjualan']);

  if ($user_id <= 0) {
    $error = "User tidak valid. Silakan login ulang.";
  } else {
    // Panggil SP untuk buat header penjualan
    $stmt = $conn->prepare("CALL sp_insert_penjualan(?, ?)");
    $stmt->bind_param("ii", $user_id, $margin_id);
    $stmt->execute();
    while ($conn->more_results() && $conn->next_result()) {}

    // Ambil ID penjualan terakhir dari user ini
    $q = $conn->prepare("SELECT idpenjualan FROM penjualan WHERE iduser=? ORDER BY idpenjualan DESC LIMIT 1");
    $q->bind_param("i", $user_id);
    $q->execute();
    $r = $q->get_result()->fetch_assoc();

    if (!empty($r['idpenjualan'])) {
      echo "<script>window.location.href='tambahpenjualan.php?id={$r['idpenjualan']}';</script>";
      exit;
    } else {
      $error = "Gagal membuat penjualan.";
    }
  }
}

// Ambil semua penjualan (header)
if (is_superadmin()) {
    $penjualan = $conn->query("
        SELECT pj.idpenjualan, pj.created_at, pj.subtotal_nilai, pj.ppn, pj.total_nilai,
               u.username, m.persen AS margin
        FROM penjualan pj
        JOIN user u ON pj.iduser = u.iduser
        JOIN margin_penjualan m ON pj.idmargin_penjualan = m.idmargin_penjualan
        ORDER BY pj.idpenjualan DESC
    ");
} elseif (is_admin()) {
    $stmt2 = $conn->prepare("
        SELECT pj.idpenjualan, pj.created_at, pj.subtotal_nilai, pj.ppn, pj.total_nilai,
               u.username, m.persen AS margin
        FROM penjualan pj
        JOIN user u ON pj.iduser = u.iduser
        JOIN margin_penjualan m ON pj.idmargin_penjualan = m.idmargin_penjualan
        WHERE pj.iduser = ?
        ORDER BY pj.idpenjualan DESC
    ");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $penjualan = $stmt2->get_result();
}

// Ambil margin aktif untuk dropdown
$margin = $conn->query("
  SELECT * FROM margin_penjualan
  WHERE status = 1
");
$total_penjualan = 0;
$rows = [];
while ($row = $penjualan->fetch_assoc()) {
  $rows[] = $row;
  $total_penjualan += (int)$row['total_nilai'];
}
$penjualan = new ArrayIterator($rows);

include '../../helpers/header.php';
?>
<div class="content p-4">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">
      🧾 Data Penjualan
    </h2>
    <span class="text-muted">Kelola transaksi penjualan dengan mudah</span>
  </div>

  <!-- Ringkasan -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card border-success shadow-sm">
        <div class="card-body text-center">
          <h6 class="text-muted">Total Penjualan</h6>
          <h4 class="fw-bold text-success">Rp<?= number_format($total_penjualan, 0, ',', '.') ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Form tambah penjualan -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold">➕ Tambah Penjualan Baru</div>
    <div class="card-body">
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Pilih Margin</label>
          <select name="idmargin_penjualan" class="form-select" required>
            <option value="">-- Pilih Margin --</option>
            <?php while($m = $margin->fetch_assoc()): ?>
              <option value="<?= $m['idmargin_penjualan'] ?>">
                <?= htmlspecialchars($m['persen']) ?>%
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <button type="submit" name="buat_penjualan" class="btn btn-success w-100">
            <i class="bi bi-plus-circle"></i> Buat Penjualan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel penjualan -->
  <div class="card shadow-sm">
    <div class="card-header bg-light fw-bold">📊 Riwayat Penjualan</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>User</th>
            <th>Margin</th>
            <th>Subtotal</th>
            <th>PPN</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td class="fw-bold">#<?= $row['idpenjualan'] ?></td>
              <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
              <td><?= htmlspecialchars($row['username'] ?? '-') ?></td>
              <td><span class="badge bg-info"><?= htmlspecialchars($row['margin']) ?>%</span></td>
              <td>Rp<?= number_format($row['subtotal_nilai'] ?? 0, 0, ',', '.') ?></td>
              <td>Rp<?= number_format($row['ppn'] ?? 0, 0, ',', '.') ?></td>
              <td class="fw-bold text-success">Rp<?= number_format($row['total_nilai'] ?? 0, 0, ',', '.') ?></td>
              <td>
                <a href="detailpenjualan.php?id=<?= $row['idpenjualan'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i> Detail
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
