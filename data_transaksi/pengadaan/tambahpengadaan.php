<?php 
session_start();
include '../../db.php';
include '../../helpers/auth.php';

if (!isset($_SESSION['iduser'])) {
  header("Location: ../../login.php");
  exit;
}

$user_id = intval($_SESSION['iduser']);
$idpengadaan = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = "";

// Ambil header pengadaan langsung dari tabel
$q = $conn->prepare("SELECT * FROM pengadaan WHERE idpengadaan=? LIMIT 1");
$q->bind_param("i", $idpengadaan);
$q->execute();
$pengadaan_header = $q->get_result()->fetch_assoc();
$q->close();

if (!$pengadaan_header) {
  die("Pengadaan tidak ditemukan.");
}

// Update vendor jika dipilih
if (isset($_POST['pilih_vendor'])) {
  $vendor_id = intval($_POST['vendor_id']);
  if ($vendor_id > 0) {
    $stmt = $conn->prepare("UPDATE pengadaan SET vendor_idvendor=? WHERE idpengadaan=?");
    $stmt->bind_param("ii", $vendor_id, $idpengadaan);
    $stmt->execute();
    $stmt->close();
    header("Location: tambahpengadaan.php?id=" . $idpengadaan);
    exit;
  } else {
    $error = "Vendor harus dipilih.";
  }
}

// Tambah detail barang
if (isset($_POST['tambah_detail'])) {
  $idbarang = intval($_POST['idbarang']);
  $jumlah   = intval($_POST['jumlah']);

  if ($idbarang <= 0 || $jumlah <= 0) {
    $error = "Barang dan jumlah harus diisi.";
  } else {
    $stmt = $conn->prepare("CALL sp_insert_detail_pengadaan(?, ?, ?)");
    $stmt->bind_param("iii", $idpengadaan, $idbarang, $jumlah);
    $stmt->execute();
    $stmt->close();
    header("Location: tambahpengadaan.php?id=" . $idpengadaan);
    exit;
  }
}

// Ambil vendor aktif
$vendor = $conn->query("SELECT * FROM v_vendor_aktif ORDER BY nama_vendor ASC");

// Ambil barang aktif
$barang = $conn->query("SELECT * FROM v_barang_aktif ORDER BY nama ASC");

// Ambil detail pengadaan dari view
$stmt2 = $conn->prepare("SELECT * FROM v_pengadaan_detail WHERE idpengadaan=?");
$stmt2->bind_param("i", $idpengadaan);
$stmt2->execute();
$detail = $stmt2->get_result();
$stmt2->close();

include '../../helpers/header.php';
?>

<div class="content">
  <div class="card-custom">
    <h2 class="fw-bold text-primary mb-4">📝 Detail Pengadaan #<?= $idpengadaan ?></h2>
    <p><strong>User:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
    <p><strong>Status:</strong> <?= $pengadaan_header['status'] == '1' ? 'Selesai' : 'Proses' ?></p>
    <p><strong>Total:</strong> Rp<?= number_format($pengadaan_header['total_nilai'], 0, ',', '.') ?></p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form pilih vendor jika masih dummy -->
    <?php if ($pengadaan_header['vendor_idvendor'] == 1): ?>
      <form method="POST" class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Pilih Vendor</label>
          <select name="vendor_id" class="form-select" required>
            <option value="">-- Pilih Vendor --</option>
            <?php while($v = $vendor->fetch_assoc()): ?>
              <option value="<?= $v['idvendor'] ?>"><?= htmlspecialchars($v['nama_vendor']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <button type="submit" name="pilih_vendor" class="btn btn-primary w-100">Simpan Vendor</button>
        </div>
      </form>
    <?php else: ?>
      <p><strong>Vendor:</strong> 
        <?php 
          $v = $conn->query("SELECT nama_vendor FROM vendor WHERE idvendor=" . intval($pengadaan_header['vendor_idvendor']))->fetch_assoc();
          echo htmlspecialchars($v['nama_vendor']);
        ?>
      </p>
    <?php endif; ?>

    <!-- Form tambah detail barang -->
    <h5 class="mt-4">Tambah Detail Barang</h5>
    <form method="POST" class="row g-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label">Pilih Barang</label>
        <select name="idbarang" class="form-select" required>
          <option value="">-- Pilih Barang --</option>
          <?php while($b = $barang->fetch_assoc()): ?>
            <option value="<?= $b['idbarang'] ?>"><?= htmlspecialchars($b['nama']) ?> (<?= $b['nama_satuan'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" min="1" required>
      </div>
      <div class="col-md-3">
        <button type="submit" name="tambah_detail" class="btn btn-success w-100">Tambah</button>
      </div>
    </form>

    <!-- Tabel detail barang -->
    <h5 class="mt-4">Daftar Barang</h5>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID Detail</th>
          <th>Barang</th>
          <th>Jumlah</th>
          <th>Harga Satuan</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $detail->fetch_assoc()): ?>
          <tr>
            <td><?= $row['iddetail_pengadaan'] ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp<?= number_format($row['harga_satuan'], 0, ',', '.') ?></td>
            <td>Rp<?= number_format($row['sub_total'], 0, ',', '.') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <!-- Tombol kembali -->
    <div class="mt-4">
    <a href="pengadaan.php" class="btn btn-secondary">⬅ Kembali ke Pengadaan</a>
    </div>

  </div>
</div>
