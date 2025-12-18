<?php
session_start();
include '../../db.php';
include '../../helpers/auth.php';

// Ambil idbarang dari query string
$idbarang = intval($_GET['id'] ?? 0);
if ($idbarang <= 0) {
    header("Location: kartustok.php");
    exit;
}

/* 1) Ambil info barang + stok akhir (pakai fn_get_stock atau agregasi) */
$stmt = $conn->prepare("
    SELECT b.idbarang, b.nama,
           IFNULL((SELECT SUM(masuk) - SUM(keluar) FROM kartu_stok ks2 WHERE ks2.idbarang = b.idbarang), 0) AS stok_akhir
    FROM barang b
    WHERE b.idbarang = ?
    LIMIT 1
");
$stmt->bind_param("i", $idbarang);
$stmt->execute();
$res = $stmt->get_result();
$barang = $res->fetch_assoc() ?: null;
$stmt->close();

if (!$barang) {
    // barang tidak ditemukan
    header("Location: kartustok.php");
    exit;
}

/* 2) Ambil semua transaksi untuk barang ini, urutkan ascending untuk running balance */
$stmt2 = $conn->prepare("
    SELECT ks.idkartu_stok, ks.created_at, ks.jenis_transaksi, ks.masuk, ks.keluar, ks.stock
    FROM kartu_stok ks
    WHERE ks.idbarang = ?
    ORDER BY ks.created_at ASC, ks.idkartu_stok ASC
");
$stmt2->bind_param("i", $idbarang);
$stmt2->execute();
$res2 = $stmt2->get_result();
$transactions = [];
while ($r = $res2->fetch_assoc()) {
    $transactions[] = $r;
}
$stmt2->close();

/* 3) Hitung running balance di PHP (mulai dari 0 atau dari stok awal sebelum periode jika perlu) */
$running = 0;
$rows_with_balance = [];
foreach ($transactions as $t) {
    // pastikan numeric
    $in = (float)($t['masuk'] ?? 0);
    $out = (float)($t['keluar'] ?? 0);
    $running += ($in - $out);
    $t['running_balance'] = $running;
    $rows_with_balance[] = $t;
}

/* include header/layout */
include '../../helpers/header.php';
?>
<style>
.table-fixed th, .table-fixed td { vertical-align: middle; }
.badge-jenis { font-weight:600; padding:6px 8px; border-radius:6px; }
</style>

<div class="content p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="mb-0">Riwayat Transaksi Barang</h3>
      <div class="small text-muted">ID <?= htmlspecialchars($barang['idbarang']) ?> • <?= htmlspecialchars($barang['nama']) ?></div>
    </div>
    <div class="text-end">
      <div class="small text-muted">Stok Akhir</div>
      <div class="h5 mb-0"><?= number_format((int)$barang['stok_akhir'],0,',','.') ?></div>
      <a href="kartustok.php" class="btn btn-sm btn-outline-secondary mt-2">← Kembali</a>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-sm table-bordered table-fixed">
          <thead class="table-light">
            <tr>
              <th style="width:80px">ID</th>
              <th style="width:160px">Tanggal</th>
              <th style="width:120px">Jenis</th>
              <th class="text-end" style="width:100px">Masuk</th>
              <th class="text-end" style="width:100px">Keluar</th>
              <th class="text-end" style="width:120px">Saldo</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rows_with_balance)): ?>
              <?php foreach ($rows_with_balance as $r): ?>
                <tr>
                  <td><?= htmlspecialchars($r['idkartu_stok']) ?></td>
                  <td><?= htmlspecialchars($r['created_at']) ?></td>
                  <td>
                    <?php if ($r['jenis_transaksi'] == '1'): ?>
                      <span class="badge badge-jenis bg-success">Masuk</span>
                    <?php elseif ($r['jenis_transaksi'] == '2'): ?>
                      <span class="badge badge-jenis bg-danger">Keluar</span>
                    <?php else: ?>
                      <span class="badge badge-jenis bg-secondary"><?= htmlspecialchars($r['jenis_transaksi']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end"><?= number_format((float)$r['masuk'],0,',','.') ?></td>
                  <td class="text-end"><?= number_format((float)$r['keluar'],0,',','.') ?></td>
                  <td class="text-end"><strong><?= number_format((float)$r['running_balance'],0,',','.') ?></strong></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi untuk barang ini</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-3 small text-muted">
        Catatan: saldo dihitung dari semua transaksi yang ada di tabel <code>kartu_stok</code> untuk barang ini.
      </div>
    </div>
  </div>
</div>
