<?php
include 'db.php';
include 'helpers/auth.php';


if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}

$iduser = $_SESSION['iduser'];

/* ================================
   DASHBOARD STATISTIC CARD
================================ */
if (is_superadmin()) {
    // superadmin → lihat semua
    $total_barang     = $conn->query("SELECT COUNT(*) AS jml FROM barang")->fetch_assoc()['jml'];
    $total_vendor     = $conn->query("SELECT COUNT(*) AS jml FROM vendor")->fetch_assoc()['jml'];
    $total_penjualan  = $conn->query("SELECT COUNT(*) AS jml FROM penjualan")->fetch_assoc()['jml'];
    $total_pengadaan  = $conn->query("SELECT COUNT(*) AS jml FROM pengadaan")->fetch_assoc()['jml'];
} else {
    // admin → lihat miliknya sendiri
    $total_barang     = $conn->query("SELECT COUNT(*) AS jml FROM barang")->fetch_assoc()['jml'];
    $total_vendor     = $conn->query("SELECT COUNT(*) AS jml FROM vendor")->fetch_assoc()['jml'];

    $q1 = $conn->prepare("SELECT COUNT(*) AS jml FROM penjualan WHERE iduser=?");
    $q1->bind_param("i", $iduser);
    $q1->execute();
    $total_penjualan = $q1->get_result()->fetch_assoc()['jml'];

    $q2 = $conn->prepare("SELECT COUNT(*) AS jml FROM pengadaan WHERE user_iduser=?");
    $q2->bind_param("i", $iduser);
    $q2->execute();
    $total_pengadaan = $q2->get_result()->fetch_assoc()['jml'];
}

/* ================================
   GRAFIK PENJUALAN BULANAN
================================ */
if (is_superadmin()) {
    $chart = $conn->query("
        SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan,
               SUM(total_nilai) AS total
        FROM penjualan
        GROUP BY bulan
        ORDER BY bulan ASC
    ");
} else {
    $chart = $conn->prepare("
        SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan,
               SUM(total_nilai) AS total
        FROM penjualan
        WHERE iduser=?
        GROUP BY bulan
        ORDER BY bulan ASC
    ");
    $chart->bind_param("i", $iduser);
    $chart->execute();
    $chart = $chart->get_result();
}

$data_label = [];
$data_total = [];
while ($c = $chart->fetch_assoc()) {
    $data_label[] = $c['bulan'];
    $data_total[] = $c['total'];
}

/* ================================
   TABEL RINGKAS PENJUALAN & PENGADAAN
================================ */
if (is_superadmin()) {
    $penjualan_ringkas = $conn->query("
        SELECT * FROM v_penjualan_detail
        ORDER BY idpenjualan DESC LIMIT 5
    ");

    $pengadaan_ringkas = $conn->query("
        SELECT * FROM v_pengadaan_detail
        ORDER BY idpengadaan DESC LIMIT 5
    ");
} else {
    $penjualan_ringkas = $conn->prepare("
        SELECT * FROM v_penjualan_detail
        WHERE iduser = ?
        ORDER BY idpenjualan DESC LIMIT 5
    ");
    $penjualan_ringkas->bind_param("i", $iduser);
    $penjualan_ringkas->execute();
    $penjualan_ringkas = $penjualan_ringkas->get_result();

    $pengadaan_ringkas = $conn->prepare("
        SELECT * FROM v_pengadaan_detail
        WHERE user_iduser = ?
        ORDER BY idpengadaan DESC LIMIT 5
    ");
    $pengadaan_ringkas->bind_param("i", $iduser);
    $pengadaan_ringkas->execute();
    $pengadaan_ringkas = $pengadaan_ringkas->get_result();
}

include 'helpers/header.php';
?>
<style>
    /* --- CARD STATISTIK FANCY --- */
    .stat-card {
        padding: 24px;
        border-radius: 22px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        backdrop-filter: blur(6px);
        transition: 0.35s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    }

    .stat-icon {
        font-size: 42px;
        opacity: 0.25;
        position: absolute;
        bottom: -10px;
        right: 10px;
    }

    /* --- SPACING ANTARA CARD DAN GRAFIK --- */
    .gap-section {
        margin-top: 50px !important;
    }

</style>

<!-- Font Awesome Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="content p-3">

<!-- Card Welcome -->
  <div class="mt-2 mb-3">
    <h2 class="fw-bold text-primary">Selamat Datang, <?= $_SESSION['username'] ?> 👋</h2>
    <p class="text-muted">Ringkasan aktivitas di Almastore.</p>
  </div>

  <!-- STATISTIC CARD -->
  <div class="row g-4 mt-2">
    <div class="col-md-3">
        <div class="stat-card"
            style="background: linear-gradient(135deg, #f08bb5ff, #b74f60ff);">
            <h5>Total Barang</h5>
            <h2 class="fw-bold"><?= $total_barang ?></h2>
            <i class="fas fa-boxes stat-icon"></i>
        </div>
    </div>


    <div class="col-md-3">
            <div class="stat-card"
                style="background: linear-gradient(135deg, #6b2b7eff, #c77fb6ff);">
        <h5>Total Vendor</h5>
        <h2 class="fw-bold"><?= $total_vendor ?></h2>
        <i class="fas fa-handshake stat-icon"></i>
      </div>
    </div>

    <div class="col-md-3">
            <div class="stat-card"
                style="background: linear-gradient(135deg, #ea9179ff, #b13434ff);">
        <h5>Total Penjualan</h5>
        <h2 class="fw-bold"><?= $total_penjualan ?></h2>
        <i class="fas fa-receipt stat-icon"></i>
      </div>
    </div>

    <div class="col-md-3">
            <div class="stat-card"
                style="background: linear-gradient(135deg, #645959ff, #cbb984ff);">
        <h5>Total Pengadaan</h5>
        <h2 class="fw-bold"><?= $total_pengadaan ?></h2>
        <i class="fas fa-truck-loading stat-icon"></i>
      </div>
    </div>
  </div>

  <!-- GRAFIK -->
  <div class="card p-4 shadow-sm mb-4 gap-section">
    <h5 class="mb-3">📈 Grafik Penjualan Bulanan</h5>
    <canvas id="chartPenjualan"></canvas> 
  </div>

  <!-- RINGKAS PENJUALAN -->
  <div class="row">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm mb-4">
        <h5>🧾 Penjualan Terbaru</h5>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>ID</th><th>User</th><th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php while($p = $penjualan_ringkas->fetch_assoc()): ?>
              <tr>
                <td><?= $p['idpenjualan'] ?></td>
                <td><?= $p['username'] ?></td>
                <td>Rp<?= number_format($p['total_nilai']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- RINGKAS PENGADAAN -->
    <div class="col-md-6">
      <div class="card p-3 shadow-sm mb-4">
        <h5>📦 Pengadaan Terbaru</h5>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>ID</th><th>Vendor</th><th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php while($g = $pengadaan_ringkas->fetch_assoc()): ?>
              <tr>
                <td><?= $g['idpengadaan'] ?></td>
                <td><?= $g['nama_vendor'] ?></td>
                <td>Rp<?= number_format($g['total_nilai']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</div>

<!-- SCRIPT GRAFIK -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartPenjualan');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($data_label) ?>,
    datasets: [{
      label: 'Total Penjualan',
      data: <?= json_encode($data_total) ?>,
      borderWidth: 2
    }]
  }
});
</script>

