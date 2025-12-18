<?php
session_start();
include '../../db.php';

if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$iduser = $_SESSION['iduser'];

$idpengadaan = intval($_GET['id'] ?? 0);
if ($idpengadaan <= 0) {
  header("Location: pengadaan.php");
  exit;
}

// Ambil header pengadaan
$head = $conn->prepare("
  SELECT * FROM v_pengadaan_detail WHERE idpengadaan = ?
");
$head->bind_param("i", $idpengadaan);
$head->execute();
$header = $head->get_result()->fetch_assoc();
if (!$header) {
  header("Location: pengadaan.php");
  exit;
}

// List detail pengadaan
$detail = $conn->prepare("
  SELECT * FROM v_pengadaan_detail WHERE idpengadaan = ?");
$detail->bind_param("i", $idpengadaan);
$detail->execute();
$detailResult = $detail->get_result();
include '../../helpers/header.php';
?>

<div class="content">

  <!-- Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="fw-bold text-primary mb-1">Detail Pengadaan #<?= $header['idpengadaan'] ?></h2>
        <div class="text-muted">
          Vendor: <strong><?= htmlspecialchars($header['nama_vendor']) ?></strong> |
          Status: <strong><?= htmlspecialchars($header['status']) ?></strong> |
          Tanggal: <?= htmlspecialchars($header['timestamp'] ?? '-') ?>
        </div>
      </div>
      <div>
        <a href="pengadaan.php" class="btn btn-secondary">← Kembali</a>
      </div>
    </div>

    <!-- Ringkasan total -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
  <span>Subtotal</span>
  <strong>Rp<?= number_format($header['subtotal_nilai'] ?? 0) ?></strong>
</div>
<div class="d-flex justify-content-between">
  <span>PPN (10%)</span>
  <strong>Rp<?= number_format($header['ppn'] ?? 0) ?></strong>
</div>

            <hr>
            <div class="d-flex justify-content-between"><span>Total</span><strong class="text-primary">Rp<?= number_format($header['total_nilai']) ?></strong></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tabel detail -->
    <div class="card">
      <div class="card-header">Detail Barang</div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead><tr><th>Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php while($row = $detailResult->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td>Rp<?= number_format($row['harga_satuan']) ?></td>
                <td>Rp<?= number_format($row['sub_total']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
  </div>
</div>
