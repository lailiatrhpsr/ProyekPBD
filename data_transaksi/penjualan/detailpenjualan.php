<?php
session_start();
include '../../db.php';
include '../../helpers/auth.php';

$idpenjualan = intval($_GET['id'] ?? 0);
if ($idpenjualan <= 0) {
  header("Location: penjualan.php");
  exit;
}

/* Ambil semua baris dari view untuk penjualan ini (prepared statement) */
$stmt = $conn->prepare("
  SELECT idpenjualan, created_at, iduser, username, nama_barang,
         jumlah, harga_satuan, subtotal, total_nilai, margin
  FROM v_penjualan_detail
  WHERE idpenjualan = ?
  ORDER BY nama_barang ASC
");
$stmt->bind_param("i", $idpenjualan);
$stmt->execute();
$res = $stmt->get_result();

/* Jika tidak ada baris, redirect ke daftar penjualan */
if ($res === false || $res->num_rows === 0) {
  header("Location: penjualan.php");
  exit;
}

/* Kumpulkan data ke array supaya bisa dipakai beberapa kali */
$rows = [];
while ($r = $res->fetch_assoc()) {
  $rows[] = $r;
}
$stmt->close();

/* Ambil header dari baris pertama (view mengulang header di setiap baris) */
$first = $rows[0];
$header = [
  'idpenjualan' => $first['idpenjualan'],
  'created_at'  => $first['created_at'],
  'username'    => $first['username'],
  'margin'      => isset($first['margin']) ? $first['margin'] : 0,
  'total_nilai' => isset($first['total_nilai']) ? $first['total_nilai'] : null,
];

/* Hitung subtotal dari detail (cross-check) */
$calculated_subtotal = 0.0;
foreach ($rows as $r) {
  $calculated_subtotal += (float)$r['subtotal'];
}

/* Pastikan nilai total dan ppn selalu terdefinisi (fallback ke subtotal jika total_nilai null) */
if (isset($header['total_nilai']) && $header['total_nilai'] !== null && $header['total_nilai'] !== '') {
  $display_total = (float)$header['total_nilai'];
} else {
  $display_total = (float)$calculated_subtotal;
}
$display_ppn = $display_total - (float)$calculated_subtotal;
if ($display_ppn < 0) $display_ppn = 0.0;

/* Pastikan numeric */
$display_total = (float)$display_total;
$display_ppn   = (float)$display_ppn;
$calculated_subtotal = (float)$calculated_subtotal;

include '../../helpers/header.php';
?>
<style>
/* Minimal invoice style */
.invoice-wrap { max-width: 980px; margin: 0 auto; }
.invoice-card { border: 0; box-shadow: 0 6px 18px rgba(0,0,0,0.06); border-radius: 8px; overflow: hidden; }
.invoice-header { padding: 22px 28px; border-bottom: 1px solid #eef2f6; background: #fff; }
.invoice-body { padding: 20px 28px; background: #fff; }
.invoice-footer { padding: 18px 28px; border-top: 1px solid #eef2f6; background: #fff; }
.small-muted { color: #6c757d; font-size: 0.9rem; }
.table-compact td, .table-compact th { padding: 10px 12px; vertical-align: middle; }
.right { text-align: right; }
.badge-soft { background: #f1f7ff; color: #0b5ed7; padding: 6px 10px; border-radius: 6px; font-weight:600; }
.print-hide { display: inline-block; }
@media print {
  .print-hide { display: none !important; }
  body { background: #fff; }
}
</style>

<div class="content p-4">
  <div class="invoice-wrap">
    <div class="card invoice-card">
      <!-- Header -->
      <div class="invoice-header d-flex justify-content-between align-items-start">
        <div>
          <h3 class="mb-1" style="letter-spacing: -0.5px;">Invoice Penjualan <span class="small text-muted">#<?= htmlspecialchars($header['idpenjualan']) ?></span></h3>
          <div class="small-muted">Tanggal: <?= date('d M Y H:i', strtotime($header['created_at'])) ?></div>
          <div class="small-muted">Penjual: <strong><?= htmlspecialchars($header['username']) ?></strong></div>
        </div>

        <div class="text-end">
          <div class="badge-soft mb-2">Margin <?= htmlspecialchars($header['margin']) ?>%</div>
          <div class="small-muted">Total</div>
          <div style="font-size:1.25rem; font-weight:700; color:#198754;">Rp<?= number_format($display_total,0,',','.') ?></div>
          <div class="mt-2">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm print-hide">🖨 Cetak</button>
            <a href="penjualan.php" class="btn btn-outline-secondary btn-sm print-hide">⬅ Kembali</a>
          </div>
        </div>
      </div>

      <!-- Body -->
      <div class="invoice-body">
        <div class="row">
          <!-- Left: Item table -->
          <div class="col-md-8">
            <div class="mb-3 small-muted">Rincian Item</div>
            <div class="table-responsive">
              <table class="table table-compact table-hover">
                <thead class="table-light">
                  <tr>
                    <th style="width:60px">No</th>
                    <th>Produk</th>
                    <th class="right" style="width:90px">Qty</th>
                    <th class="right" style="width:150px">Harga Satuan</th>
                    <th class="right" style="width:150px">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                      <td><?= $no++ ?></td>
                      <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                      <td class="right"><?= (int)$row['jumlah'] ?></td>
                      <td class="right">Rp<?= number_format((float)$row['harga_satuan'],0,',','.') ?></td>
                      <td class="right">Rp<?= number_format((float)$row['subtotal'],0,',','.') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Right: Summary -->
          <div class="col-md-4">
            <div class="mb-3 small-muted">Ringkasan Pembayaran</div>
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between small-muted mb-2">
                  <div>Subtotal</div>
                  <div>Rp<?= number_format($calculated_subtotal,0,',','.') ?></div>
                </div>
                <div class="d-flex justify-content-between small-muted mb-2">
                  <div>PPN</div>
                  <div>Rp<?= number_format($display_ppn,0,',','.') ?></div>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                  <div>Total</div>
                  <div class="text-success">Rp<?= number_format($display_total,0,',','.') ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="invoice-footer d-flex justify-content-between align-items-center small-muted">
        <div class="p-3">Dicetak oleh sistem penjualan</div>
        <div class="p-3">ID Transaksi: <?= htmlspecialchars($header['idpenjualan']) ?></div>
      </div>
    </div>
  </div>
</div>
