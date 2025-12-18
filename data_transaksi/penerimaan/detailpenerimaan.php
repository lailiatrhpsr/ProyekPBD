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
$stmt = $conn->prepare("SELECT * FROM v_penerimaan_detail WHERE idpenerimaan = ? LIMIT 1");
$stmt->bind_param("i", $idpenerimaan);
$stmt->execute();
$header = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$header) {
  header("Location: penerimaan.php");
  exit;
}

/* Aksi: tandai penerimaan selesai (hanya jika status masih proses) */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selesaikan']) && $header['status'] == '0') {
  $upd = $conn->prepare("UPDATE penerimaan SET status = '1' WHERE idpenerimaan = ?");
  $upd->bind_param("i", $idpenerimaan);
  $upd->execute();
  $upd->close();
  header("Location: detailpenerimaan.php?id=$idpenerimaan");
  exit;
}

/* Aksi: tambah detail penerimaan (hanya jika status masih proses) */
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_detail']) && $header['status'] == '0') {
  $idbarang = intval($_POST['idbarang'] ?? 0);
  $jumlah   = intval($_POST['jumlah'] ?? 0);

  if ($idbarang <= 0 || $jumlah <= 0) {
    $error = "Pilih barang dan masukkan jumlah yang valid.";
  } else {
    // Validasi dan ambil data barang pengadaan via stored procedure sp_barang_pengadaan
    $sp = $conn->prepare("CALL sp_barang_pengadaan(?)");
    $sp->bind_param("i", $header['idpengadaan']);
    $sp->execute();
    $barangList = $sp->get_result();

    $valid = false; 
    $harga = 0; 
    $jumlah_dipesan = 0;

    while ($b = $barangList->fetch_assoc()) {
      if ((int)$b['idbarang'] === $idbarang) {
        $valid = true;
        $harga = (int)$b['harga'];                
        $jumlah_dipesan = (int)$b['jumlah_dipesan'];
        break;
      }
    }
    // flush SP result sets
    while ($conn->more_results() && $conn->next_result()) {}

    if (!$valid) {
      $error = "Barang ini tidak termasuk dalam pengadaan.";
    } else {
      // Hitung total sudah diterima untuk barang ini pada penerimaan ini
      $q2 = $conn->prepare("SELECT COALESCE(SUM(jumlah_terima), 0) AS total_terima FROM detail_penerimaan WHERE idpenerimaan = ? AND barang_idbarang = ?");
      $q2->bind_param("ii", $idpenerimaan, $idbarang);
      $q2->execute();
      $total_terima = (int)$q2->get_result()->fetch_assoc()['total_terima'];
      $q2->close();

      if ($total_terima + $jumlah > $jumlah_dipesan) {
        $error = "Jumlah penerimaan melebihi jumlah dipesan (sudah diterima: $total_terima, dipesan: $jumlah_dipesan).";
      } else {
        $subtotal = $jumlah * $harga;
        $ins = $conn->prepare("
          INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
          VALUES (?, ?, ?, ?, ?)
        ");
        $ins->bind_param("iiiii", $idpenerimaan, $idbarang, $jumlah, $harga, $subtotal);
        $ins->execute();
        $ins->close();

        header("Location: detailpenerimaan.php?id=$idpenerimaan");
        exit;
      }
    }
  }
}

/* Ambil semua baris detail penerimaan dari view */
$detailStmt = $conn->prepare("SELECT * FROM v_penerimaan_detail WHERE idpenerimaan = ?");
$detailStmt->bind_param("i", $idpenerimaan);
$detailStmt->execute();
$detailResult = $detailStmt->get_result();

$total = 0;
$rows = [];
while ($r = $detailResult->fetch_assoc()) {
  $rows[] = $r;
  $total += (int)$r['sub_total_terima'];
}
$detailStmt->close();

/* Jika status masih proses, ambil daftar barang pengadaan untuk tabel & dropdown via SP */
$barangPengadaan = null;
if ($header['status'] == '0') {
  $sp2 = $conn->prepare("CALL sp_barang_pengadaan(?)");
  $sp2->bind_param("i", $header['idpengadaan']);
  $sp2->execute();
  $barangPengadaan = $sp2->get_result();
  // flush SP result sets
  while ($conn->more_results() && $conn->next_result()) {}
}

include '../../helpers/header.php';
?>

<div class="content p-4">
  <div class="card-custom">
    <h2 class="fw-bold text-primary mb-3">📦 Detail Penerimaan #<?= htmlspecialchars($header['idpenerimaan']) ?></h2>

    <p class="text-muted">
      <strong>ID Pengadaan:</strong> #<?= htmlspecialchars($header['idpengadaan']) ?><br>
      <strong>Vendor:</strong> <?= htmlspecialchars($header['nama_vendor']) ?><br>
      <strong>User Pencatat:</strong> <?= htmlspecialchars($header['username']) ?><br>
      <strong>Tanggal Dibuat:</strong> <?= htmlspecialchars($header['created_at']) ?><br>
      <strong>Status:</strong>
      <?= $header['status'] == '1' ? '<span class="badge bg-success">Selesai</span>' : '<span class="badge bg-warning">Proses</span>' ?>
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

    <?php if ($header['status'] == '0'): ?>
      <!-- Form tambah barang diterima -->
      <div class="card mb-3">
        <div class="card-header">🛒 Tambah Barang Diterima</div>
        <div class="card-body">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST" class="row g-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label">Barang</label>
              <select name="idbarang" id="idbarang" class="form-select" required onchange="updateHarga()">
                <option value="">-- Pilih Barang --</option>
                <?php if ($barangPengadaan && $barangPengadaan->num_rows > 0): ?>
                  <?php while ($b = $barangPengadaan->fetch_assoc()): ?>
                    <option value="<?= $b['idbarang'] ?>" data-harga="<?= $b['harga'] ?>">
                     <?= htmlspecialchars($b['nama_barang']) ?> - (<?= $b['jumlah_dipesan'] ?> )
                    </option>
                  <?php endwhile; ?>
                <?php endif; ?>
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
              const opt = select.options[select.selectedIndex];
              const harga = opt ? opt.getAttribute('data-harga') : null;
              document.getElementById('harga_satuan').value = harga ? 'Rp' + parseInt(harga).toLocaleString('id-ID') : '';
            }
          </script>
        </div>
      </div>
    <?php endif; ?>

    <!-- Tabel detail penerimaan -->
    <div class="card">
      <div class="card-header">📋 Barang yang Sudah Diterima</div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Barang</th>
              <th>Jumlah Diterima</th>
              <th>Satuan</th>
              <th>Harga Satuan</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($rows) > 0): ?>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                  <td><?= (int)$row['jumlah_terima'] ?></td>
                  <td><?= htmlspecialchars($row['nama_satuan']) ?></td>
                  <td>Rp<?= number_format((int)$row['harga_satuan_terima'], 0, ',', '.') ?></td>
                  <td>Rp<?= number_format((int)$row['sub_total_terima'], 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-muted">Belum ada barang yang dicatat.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Tombol aksi -->
    <div class="d-flex justify-content-between mt-4">
      <a href="penerimaan.php" class="btn btn-secondary">⬅ Kembali ke Penerimaan</a>

      <?php if ($header['status'] == '0'): ?>
        <form method="POST" onsubmit="return confirm('Tandai penerimaan ini selesai?');">
          <button type="submit" name="selesaikan" class="btn btn-primary">✅ Tandai Penerimaan Selesai</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
