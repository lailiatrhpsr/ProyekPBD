<?php
session_start();
include '../../db.php';

// Ambil status filter
$status = $_GET['status'] ?? 'aktif';

if (!isset($_SESSION['iduser'])) {
    header("Location: ../../login.php");
    exit;
}
$error = "";

// Ambil data margin sesuai filter
if ($status == 'semua') {
    $res = $conn->query("SELECT * FROM v_margin ORDER BY idmargin_penjualan DESC");
} else {
    $res = $conn->query("SELECT * FROM v_margin_aktif ORDER BY idmargin_penjualan DESC");
}

// Proses tambah margin baru
if (isset($_POST['tambah_margin'])) {
    $persen = intval($_POST['persen']);
    $iduser = intval($_SESSION['iduser']);

    if ($iduser > 0 && $persen > 0) {
        // Panggil stored procedure
        $stmt = $conn->prepare("CALL sp_insert_margin(?, ?)");
        $stmt->bind_param("ii", $persen, $iduser);

        if ($stmt->execute()) {
            header("Location: marginpenjualan.php?status=aktif");
            exit;
        } else {
            $error = "Gagal menambahkan margin.";
        }
    } else {
        $error = "Data tidak valid.";
    }
}
include '../../helpers/header.php';
?>

<body class="p-4">
<div class="content">
  <div class="card-custom">
<h2 class="fw-bold text-primary mb-3">📊 Data Margin Penjualan</h2>
<a href="../../index.php" class="btn btn-secondary mb-3">← Kembali</a>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="GET" class="d-flex align-items-center mb-3">
  <label class="me-2 fw-semibold">Tampilkan:</label>
  <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
    <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
    <option value="semua" <?= $status == 'semua' ? 'selected' : '' ?>>Semua</option>
  </select>
</form>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
   <th>No</th>
   <th>Tanggal</th>
   <th>Persen (%)</th>
   <th>Status</th>
   <th>Dibuat Oleh</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($row = $res->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['created_at'] ?></td>
    <td><?= $row['persen'] ?></td>
    <td><?= $row['status'] == 1 ? 'Aktif' : 'Nonaktif' ?></td>
    <td><?= htmlspecialchars($row['username']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<hr class="my-4">

<h5 class="mb-3">Tambah Margin Baru</h5>
<form method="POST" class="row g-3 align-items-end">
  <div class="col-md-4">
    <label class="form-label">Persen (%)</label>
    <input type="number" name="persen" class="form-control" min="1" max="100" required>
  </div>
  <div class="col-md-3">
    <button type="submit" name="tambah_margin" class="btn btn-success w-100">Tambah Margin</button>
  </div>
</form>
</div>
</div>
</body>

