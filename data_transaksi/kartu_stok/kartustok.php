<?php
session_start();
include '../../db.php';
include '../../helpers/auth.php';
cek_login();

// Input
$filter = trim($_GET['filter'] ?? 'semua');
$q = trim($_GET['q'] ?? '');

// --- 1) Ringkasan semua barang ---
$allSummary = [];
$bl = $conn->query("
  SELECT b.idbarang,
         b.nama,
         IFNULL((SELECT SUM(masuk) - SUM(keluar)
                 FROM kartu_stok ks2 WHERE ks2.idbarang = b.idbarang), 0) AS stok
  FROM barang b
  ORDER BY b.idbarang ASC
");
if ($bl && $bl->num_rows > 0) {
    while ($b = $bl->fetch_assoc()) {
        $allSummary[] = $b;
    }
}

// --- 2) Ambil transaksi jika filter ≠ barang ---
$stok = null;
if ($filter !== 'barang') {
    $where = [];
    $params = [];
    $types = '';

    if ($filter === 'masuk') {
        $where[] = "jenis_transaksi = '1'";
    } elseif ($filter === 'keluar') {
        $where[] = "jenis_transaksi = '2'";
    }

    if ($q !== '') {
        $where[] = "nama_barang LIKE ?";
        $params[] = "%$q%";
        $types .= 's';
    }

    $sql = "SELECT * FROM v_kartu_barang";
    if (count($where) > 0) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY created_at DESC LIMIT 200";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $stok = $stmt->get_result();
    $stmt->close();
}

include '../../helpers/header.php';
?>

<div class="content p-4">
  <h2 class="fw-bold text-primary mb-4">📊 Kartu Stok Barang</h2>

  <!-- Filter bar -->
  <form method="get" class="mb-3 d-flex gap-2 align-items-center">
    <div class="input-group w-50">
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari barang atau transaksi..." value="<?= htmlspecialchars($q) ?>">
      <button class="btn btn-outline-primary btn-sm" type="submit">Cari</button>
    </div>

    <label class="small text-muted mb-0 ms-2">Filter:</label>
    <select name="filter" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
      <option value="barang" <?= $filter === 'barang' ? 'selected' : '' ?>>Barang</option>
      <option value="semua" <?= ($filter === '' || $filter === 'semua') ? 'selected' : '' ?>>Semua Transaksi</option>
      <option value="masuk" <?= $filter === 'masuk' ? 'selected' : '' ?>>Masuk</option>
      <option value="keluar" <?= $filter === 'keluar' ? 'selected' : '' ?>>Keluar</option>
    </select>

    <a href="kartustok.php" class="btn btn-outline-secondary btn-sm ms-2">Reset</a>
  </form>

  <!-- Tabel Ringkasan Barang -->
  <?php if ($filter === 'barang' && !empty($allSummary)): ?>
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="mb-3">Ringkasan Semua Barang</h5>
        <div class="table-responsive">
          <table class="table table-sm table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:120px">ID Barang</th>
                <th>Nama Barang</th>
                <th style="width:140px" class="text-center">Stok Akhir</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($allSummary as $s): ?>
                <tr>
                  <td class="text-center"><?= htmlspecialchars($s['idbarang']) ?></td>
                  <td><?= htmlspecialchars($s['nama']) ?></td>
                  <td class="text-center"><strong><?= number_format((int)$s['stok'],0,',','.') ?></strong></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Tabel Transaksi -->
  <?php if ($filter !== 'barang'): ?>
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Daftar Transaksi <?= $q !== '' ? "(Hasil Pencarian)" : "" ?></h5>
        <div class="table-responsive">
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:80px">ID</th>
                <th style="width:160px">Tanggal</th>
                <th>Barang</th>
                <th class="text-center"style="width:120px">Jenis</th>
                <th class="text-center" style="width:100px">Masuk</th>
                <th class="text-center" style="width:100px">Keluar</th>
                <th class="text-center" style="width:100px">Stok</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($stok && $stok->num_rows > 0): ?>
                <?php while ($row = $stok->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['idkartu_stok']) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td>
                      <?php if ($row['jenis_transaksi'] == '1'): ?>
                        <span class="badge bg-success">Masuk</span>
                      <?php elseif ($row['jenis_transaksi'] == '2'): ?>
                        <span class="badge bg-danger">Keluar</span>
                      <?php else: ?>
                        <?= htmlspecialchars($row['jenis_transaksi']) ?>
                      <?php endif; ?>
                    </td>
                    <td class="text-center"><?= number_format((float)$row['masuk'],0,',','.') ?></td>
                    <td class="text-center"><?= number_format((float)$row['keluar'],0,',','.') ?></td>
                    <td class="text-center"><strong><?= number_format((float)$row['stock'],0,',','.') ?></strong></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="small text-muted">Hasil dibatasi 200 baris untuk performa. Persempit filter atau gunakan pencarian untuk hasil lebih spesifik.</div>
      </div>
    </div>
  <?php endif; ?>
</div>
