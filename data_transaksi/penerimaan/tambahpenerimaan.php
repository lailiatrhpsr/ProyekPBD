<?php
session_start();
include '../../db.php';
include '../../helpers/auth.php';

$idpenerimaan = intval($_GET['id'] ?? 0);
if ($idpenerimaan <= 0) {
  header("Location: penerimaan.php");
  exit;
}

// Ambil header penerimaan
$header = $conn->query("
  SELECT pr.idpenerimaan, pr.created_at, pr.status,
         v.nama_vendor, p.idpengadaan
  FROM penerimaan pr
  JOIN pengadaan p ON pr.idpengadaan = p.idpengadaan
  JOIN vendor v ON p.vendor_idvendor = v.idvendor
  WHERE pr.idpenerimaan = $idpenerimaan
")->fetch_assoc();

if (!$header) {
  echo "<script>window.location.href='penerimaan.php';</script>";
  exit;
}

// Tandai selesai
if (isset($_POST['selesaikan'])) {
  // Cukup update penerimaan, trigger akan otomatis update pengadaan
  $conn->query("UPDATE penerimaan SET status='1' WHERE idpenerimaan=$idpenerimaan");

  header("Location: tambahpenerimaan.php?id=$idpenerimaan");
  exit;
}

// Tambah detail penerimaan
if (isset($_POST['tambah_detail'])) {
  $idbarang = intval($_POST['idbarang']);
  $jumlah   = intval($_POST['jumlah']);

  // ✅ Validasi: cek apakah barang ini memang ada di pengadaan terkait
  $cek = $conn->prepare("SELECT 1 FROM detail_pengadaan WHERE idpengadaan=? AND idbarang=?");
  $cek->bind_param("ii", $header['idpengadaan'], $idbarang);
  $cek->execute();
  $valid = $cek->get_result()->num_rows > 0;
  $cek->close();

  if (!$valid) {
    $error = "Barang ini tidak termasuk dalam pengadaan.";
  } else {
    // Ambil harga barang dari tabel barang
    $q = $conn->prepare("SELECT harga FROM barang WHERE idbarang=?");
    $q->bind_param("i", $idbarang);
    $q->execute();
    $harga = $q->get_result()->fetch_assoc()['harga'] ?? 0;

    $subtotal = $jumlah * $harga;

    $stmt = $conn->prepare("
      INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
      VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iiiii", $idpenerimaan, $idbarang, $jumlah, $harga, $subtotal);
    $stmt->execute();

    header("Location: tambahpenerimaan.php?id=$idpenerimaan");
    exit;
  }
}

// Ambil barang dari pengadaan via SP
$idpengadaan = intval($header['idpengadaan']); // ambil idpengadaan dari header
$stmt = $conn->prepare("CALL sp_barang_pengadaan(?)");
$stmt->bind_param("i", $idpengadaan);
$stmt->execute();
$barang = $stmt->get_result();
while ($conn->more_results() && $conn->next_result()) {;}


// flush result set SP agar query berikutnya tidak error
while ($conn->more_results() && $conn->next_result()) {;}

// Ambil detail penerimaan
$detail = $conn->query("
  SELECT b.nama AS nama_barang, dp.jumlah_terima, dp.harga_satuan_terima, dp.sub_total_terima
  FROM detail_penerimaan dp
  JOIN barang b ON dp.barang_idbarang = b.idbarang
  WHERE dp.idpenerimaan = $idpenerimaan
");

// Hitung total
$total = $conn->query("
  SELECT SUM(sub_total_terima) AS total FROM detail_penerimaan WHERE idpenerimaan = $idpenerimaan
")->fetch_assoc()['total'] ?? 0;

include '../../helpers/header.php';
?>

<div class="content p-4">
  <div class="card-custom">
  <h2 class="fw-bold text-primary mb-3">📦 Detail Penerimaan #<?= $header['idpenerimaan'] ?></h2>
  <p class="text-muted">
    Vendor: <strong><?= htmlspecialchars($header['nama_vendor']) ?></strong> |
    Tanggal: <?= $header['created_at'] ?> |
    Status: <?= $header['status'] == '1' ? '<span class="badge bg-success">Selesai</span>' : '<span class="badge bg-warning">Proses</span>' ?>
  </p>

  <!-- Ringkasan total -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card border-primary">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <span>Total Diterima</span>
            <strong class="text-primary">Rp<?= number_format($total, 0, ',', '.') ?></strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Form tambah barang -->
  <div class="card mb-3">
    <div class="card-header">🛒 Tambah Barang Diterima</div>
    <div class="card-body">
      <form method="POST" class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Barang</label>
        <select name="idbarang" id="idbarang" class="form-select" required onchange="updateHarga()">
          <option value="">-- Pilih Barang --</option>
          <?php while($b = $barang->fetch_assoc()): ?>
            <option value="<?= $b['idbarang'] ?>" data-harga="<?= $b['harga'] ?>">
              <?= htmlspecialchars($b['nama_barang']) ?> - (<?= $b['jumlah_dipesan'] ?> )
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" min="1" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Harga Satuan</label>
        <input type="text" id="harga_satuan" class="form-control" readonly>
      </div>
      <div class="col-md-3">
        <button type="submit" name="tambah_detail" class="btn btn-success w-100">Catat Penerimaan</button>
      </div>
    </form>

    <script>
    function updateHarga() {
      const select = document.getElementById('idbarang');
      const harga = select.options[select.selectedIndex].getAttribute('data-harga');
      document.getElementById('harga_satuan').value = harga ? 'Rp' + parseInt(harga).toLocaleString('id-ID') : '';
    }
    </script>

    </div>
  </div>

  <!-- Tabel detail -->
  <div class="card">
    <div class="card-header">📋 Barang yang Sudah Diterima</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($detail->num_rows > 0): ?>
            <?php while($row = $detail->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= $row['jumlah_terima'] ?></td>
                <td>Rp<?= number_format($row['harga_satuan_terima'], 0, ',', '.') ?></td>
                <td>Rp<?= number_format($row['sub_total_terima'], 0, ',', '.') ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted">Belum ada barang yang dicatat.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tombol aksi -->
  <div class="d-flex justify-content-between mt-4">
    <a href="penerimaan.php" class="btn btn-secondary">⬅ Kembali ke Penerimaan</a>
    <?php if ($header['status'] != '1'): ?>
      <form method="POST">
        <button type="submit" name="selesaikan" class="btn btn-primary">✅ Tandai Penerimaan Selesai</button>
      </form>
    <?php endif; ?>
  </div>
</div>
  </div>
