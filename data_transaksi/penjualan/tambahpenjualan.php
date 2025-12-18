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

if (isset($_POST['buat_penjualan'])) {
  $margin_id = intval($_POST['idmargin_penjualan']);
  $stmt = $conn->prepare("CALL sp_insert_penjualan(?, ?)");
  $stmt->bind_param("ii", $user_id, $margin_id);
  $stmt->execute();
  while ($conn->more_results() && $conn->next_result()) {}

  $q = $conn->prepare("SELECT idpenjualan FROM penjualan WHERE iduser=? ORDER BY idpenjualan DESC LIMIT 1");
  $q->bind_param("i", $user_id);
  $q->execute();
  $r = $q->get_result()->fetch_assoc();

  if (!empty($r['idpenjualan'])) {
    header("Location: tambahpenjualan.php?id={$r['idpenjualan']}");
    exit;
  } else {
    $error = "Gagal membuat penjualan.";
  }
}

/* Ambil header penjualan jika sudah ada */
$idpenjualan = intval($_GET['id'] ?? 0);
$header = null;
if ($idpenjualan > 0) {
  $stmtH = $conn->prepare("
    SELECT pj.idpenjualan, pj.created_at, pj.subtotal_nilai, pj.ppn, pj.total_nilai,
           u.username, m.persen AS margin
    FROM penjualan pj
    JOIN user u ON pj.iduser = u.iduser
    JOIN margin_penjualan m ON pj.idmargin_penjualan = m.idmargin_penjualan
    WHERE pj.idpenjualan = ?
    LIMIT 1
  ");
  $stmtH->bind_param("i", $idpenjualan);
  $stmtH->execute();
  $header = $stmtH->get_result()->fetch_assoc();
  $stmtH->close();
}

/* Barang aktif untuk dropdown (ambil stok akhir) */
$barang = $conn->query("
  SELECT b.idbarang, b.nama,
         IFNULL((SELECT SUM(masuk) - SUM(keluar) FROM kartu_stok ks WHERE ks.idbarang = b.idbarang), 0) AS stok
  FROM barang b
  WHERE b.status='1'
  ORDER BY b.nama ASC
");

/* Tambah detail penjualan (dengan validasi stok server-side) */
if (isset($_POST['tambah_detail']) && $idpenjualan > 0) {
  $idbarang = intval($_POST['idbarang']);
  $jumlah   = intval($_POST['jumlah']);

  // ambil stok terbaru untuk idbarang
  $stmtSt = $conn->prepare("SELECT IFNULL(SUM(masuk)-SUM(keluar),0) AS stok FROM kartu_stok WHERE idbarang = ?");
  $stmtSt->bind_param("i", $idbarang);
  $stmtSt->execute();
  $resSt = $stmtSt->get_result()->fetch_assoc();
  $current_stok = isset($resSt['stok']) ? intval($resSt['stok']) : 0;
  $stmtSt->close();

  if ($jumlah <= 0) {
    $error = "Jumlah harus lebih besar dari 0.";
  } elseif ($jumlah > $current_stok) {
    $error = "Jumlah ($jumlah) melebihi stok saat ini ($current_stok).";
  } else {
    $stmt = $conn->prepare("CALL sp_insert_detail_penjualan(?, ?, ?)");
    $stmt->bind_param("iii", $idpenjualan, $idbarang, $jumlah);
    $stmt->execute();
    while ($conn->more_results() && $conn->next_result()) {}
    header("Location: tambahpenjualan.php?id=$idpenjualan");
    exit;
  }
}

/* Detail penjualan untuk tabel item */
$detail = $conn->query("
  SELECT b.nama AS nama_barang, dp.jumlah, dp.harga_satuan, dp.subtotal
  FROM detail_penjualan dp
  JOIN barang b ON dp.idbarang = b.idbarang
  WHERE dp.penjualan_idpenjualan = $idpenjualan
");

include '../../helpers/header.php';
?>
<style>
/* kecilkan tampilan stok agar rapi */
#stok-display { min-width: 120px; }
</style>

<div class="content p-4">
  <h2 class="fw-bold text-primary mb-3">➕ Tambah Penjualan</h2>

  <?php if (!$header): ?>
    <!-- Form buat header -->
    <form method="POST" class="row g-3 mb-4">
      <div class="col-md-4">
        <label class="form-label">Pilih Margin</label>
        <select name="idmargin_penjualan" class="form-select" required>
          <option value="">-- Pilih Margin --</option>
          <?php
          $margin = $conn->query("SELECT * FROM margin_penjualan WHERE status=1");
          while($m = $margin->fetch_assoc()): ?>
            <option value="<?= (int)$m['idmargin_penjualan'] ?>"><?= htmlspecialchars($m['persen']) ?>%</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" name="buat_penjualan" class="btn btn-success w-100">Buat Penjualan</button>
      </div>
    </form>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

  <?php else: ?>
    <!-- Ringkasan header penjualan -->
    <div class="card mb-4">
      <div class="card-body">
        <strong>ID Penjualan:</strong> #<?= htmlspecialchars($header['idpenjualan']) ?> |
        <strong>User:</strong> <?= htmlspecialchars($header['username']) ?> |
        <strong>Margin:</strong> <?= htmlspecialchars($header['margin']) ?>% |
        <strong>Tanggal:</strong> <?= htmlspecialchars($header['created_at']) ?>
      </div>
    </div>

    <!-- Form tambah item -->
    <div class="card mb-4">
      <div class="card-header">Tambah Item Penjualan</div>
      <div class="card-body">
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3 align-items-end" id="form-tambah-item">
          <div class="col-md-5">
            <label class="form-label">Barang</label>
            <div class="d-flex">
              <select id="select-barang" name="idbarang" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                // reset pointer jika perlu
                if ($barang && $barang->num_rows > 0) {
                  $barang->data_seek(0);
                  while($b = $barang->fetch_assoc()): ?>
                    <option value="<?= (int)$b['idbarang'] ?>" data-stok="<?= (int)$b['stok'] ?>">
                      <?= htmlspecialchars($b['nama']) ?>
                    </option>
                  <?php endwhile;
                }
                ?>
              </select>

              <div id="stok-display" class="ms-3 align-self-center small text-muted">Stok: -</div>
            </div>
          </div>

          <div class="col-md-3">
            <label class="form-label">Jumlah</label>
            <input id="input-jumlah" type="number" name="jumlah" min="1" class="form-control" required>
          </div>

          <div class="col-md-2">
            <button id="btn-tambah" type="submit" name="tambah_detail" class="btn btn-success w-100">Tambah</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel item -->
    <div class="card">
      <div class="card-header">Daftar Item</div>
      <div class="card-body">
        <table class="table table-bordered table-hover">
          <thead><tr><th>Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php if ($detail && $detail->num_rows > 0): ?>
              <?php while($row = $detail->fetch_assoc()): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                  <td><?= (int)$row['jumlah'] ?></td>
                  <td>Rp<?= number_format((float)$row['harga_satuan'],0,',','.') ?></td>
                  <td>Rp<?= number_format((float)$row['subtotal'],0,',','.') ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center text-muted">Belum ada item</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-4">
      <a href="detailpenjualan.php?id=<?= htmlspecialchars($header['idpenjualan']) ?>" class="btn btn-primary">Selesai ➡ Lihat Detail</a>
    </div>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const selectBarang = document.getElementById('select-barang');
  const stokDisplay = document.getElementById('stok-display');
  const inputJumlah = document.getElementById('input-jumlah');
  const btnTambah = document.getElementById('btn-tambah');

  function setStokInfo(stok) {
    if (stok === null || stok === undefined) {
      stokDisplay.textContent = 'Stok: -';
      inputJumlah.removeAttribute('max');
      inputJumlah.removeAttribute('disabled');
      btnTambah.removeAttribute('disabled');
      return;
    }
    stokDisplay.textContent = 'Stok: ' + Number(stok).toLocaleString('id-ID');
    if (Number(stok) <= 0) {
      inputJumlah.setAttribute('disabled', 'disabled');
      btnTambah.setAttribute('disabled', 'disabled');
    } else {
      inputJumlah.removeAttribute('disabled');
      btnTambah.removeAttribute('disabled');
      inputJumlah.setAttribute('max', stok);
      if (Number(inputJumlah.value) > Number(stok)) {
        inputJumlah.value = stok;
      }
    }
  }

  // inisialisasi
  setStokInfo(null);

  if (selectBarang) {
    selectBarang.addEventListener('change', function(){
      const opt = this.selectedOptions[0];
      if (!opt || !opt.value) {
        setStokInfo(null);
        return;
      }
      const stok = opt.dataset.stok !== undefined ? parseInt(opt.dataset.stok, 10) : null;
      setStokInfo(stok);
    });
  }

  if (inputJumlah) {
    inputJumlah.addEventListener('input', function(){
      const max = parseInt(this.getAttribute('max') || '0', 10);
      if (max > 0 && Number(this.value) > max) {
        this.value = max;
      }
      if (Number(this.value) <= 0) {
        this.value = 1;
      }
    });
  }
});
</script>
      