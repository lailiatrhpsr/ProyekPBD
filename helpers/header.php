<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include_once __DIR__ . '/../db.php';
include_once __DIR__ . '/auth.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Almastore Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #1e293b;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      flex-direction: column;
      padding-top: 1rem;
    }
    .sidebar .logo {
      font-size: 1.5rem;
      font-weight: bold;
      text-align: center;
      margin-bottom: 1rem;
    }
    .sidebar a {
      color: #cbd5e1;
      text-decoration: none;
      padding: 10px 15px;
      display: block;
      border-radius: 8px;
      margin: 2px 1px;
      margin-bottom: 8px;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background-color: #274794ff;
      color: white;
    }
    .topbar {
      margin-left: 0px;
      background-color: #3c4a69ff;
      color: white;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: fixed;
      top: 0;
      right: 0;
      left: 250px;
      z-index: 1000;
    }
    .content {
      margin-left: 130px;
      margin-top: 30px;
      padding: 5px ;
      min-height: 100vh;
      background-color: #f4f6f9;
      flex: 1;
    }
    .card-custom {
      background: white;
      border-radius: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      padding: 20px 20px;
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
    }
    .btn {
      border-radius: 8px;
      font-weight: 500;
      padding: 6px 12px;
    }
    .btn-warning {
      background-color: #226398ff !important;
      border: none;
      color: white !important;
      transition: 0.2s;
    }
    .btn-warning:hover {
      background-color: #174a7c !important;
    }
    .btn-danger {
      background-color: #4a5282ff !important;
      border: none;
      color: white !important;
      transition: 0.2s;
    }
    .btn-danger:hover {
      background-color: #605abfff !important;
    }
    .btn-primary {
      background-color: #2563eb !important;
      border: none;
      color: white !important;
    }
    .btn-primary:hover {
      background-color: #1e40af !important;
    }
    .btn-success {
      background-color: #3c4a69ff !important; 
      border: none;
      color: white;
    }

    .btn-success:hover {
      background-color: #3c4a69ff !important;
    }

  </style>
</head>
<body>
  <div class="d-flex">
  <div class="sidebar">
    <div class="logo">🛒 Almastore</div>
    <div class="text-center mb-3">
      👤 <?= $_SESSION['username'] ?? 'Guest' ?><br>
      <a href="/storebeda/login.php" class="text-white text-decoration-underline small">Logout</a>
    </div>
    <hr class="border-secondary mx-3">

    <nav class="flex-0 mt-2 px-2 space-y-4">
                <span class="px-2 text-xs uppercase font-semibold text-gray-400">Menu Utama</span>

      <a href="<?= BASE_URL ?>index.php" class="active">
      <i class="bi bi-house-door me-2 gap-2"></i>Dashboard </a>


      <!-- Data Master -->
      <!-- SUPERADMIN = bisa lihat Data Master -->
      <?php if (is_superadmin()) : ?>
      <div class="accordion" id="sidebarMenu">
        <button class="btn btn-light w-100 text-start" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuMaster">
          📁 Data Master
        </button>

        <div class="collapse" id="menuMaster" data-bs-parent="#sidebarMenu">
          <a href="<?= BASE_URL ?>data_master/barang/indexbarang.php">📦 Barang</a>
          <a href="<?= BASE_URL ?>data_master/user/indexuser.php">👥 User</a>
          <a href="<?= BASE_URL ?>data_master/vendor/indexvendor.php">🤝 Vendor</a>
          <a href="<?= BASE_URL ?>data_master/satuan/indexsatuan.php">☘   Satuan</a>
          <a href="<?= BASE_URL ?>data_master/margin_penjualan/marginpenjualan.php">📊 Margin</a>
          <a href="<?= BASE_URL ?>data_master/role/indexrole.php">🔐 Role</a>
        </div>
      </div>
      <?php endif; ?>

      <!-- Data Transaksi -->
      <?php if (is_superadmin() || is_admin()) : ?>

          <!-- Data Transaksi (Hanya untuk admin & superadmin) -->
          <button class="btn btn-light w-100 text-start mt-2 mb-2" 
                  type="button"
                  data-bs-toggle="collapse" 
                  data-bs-target="#menuTransaksi">
              📁 Data Transaksi
          </button>

          <div class="collapse" id="menuTransaksi" data-bs-parent="#sidebarMenu">
              <a href="<?= BASE_URL ?>data_transaksi/pengadaan/pengadaan.php">📦 Pengadaan</a>
              <a href="<?= BASE_URL ?>data_transaksi/penerimaan/penerimaan.php">📦 Penerimaan</a>
              <a href="<?= BASE_URL ?>data_transaksi/penjualan/penjualan.php">📦 Penjualan</a>
              <a href="<?= BASE_URL ?>data_transaksi/retur/retur.php">📦 Retur</a>
              <a href="<?= BASE_URL ?>data_transaksi/kartu_stok/kartustok.php">📊 Kartu Stok</a>
          </div>

      <?php endif; ?>
      </div>
    </nav>
  </div>
  </div>

  <div class="topbar">
    <div><i class="bi bi-list me-2"></i>Dashboard Almastore</div>
    <div><i class="bi bi-bell"></i></div>
  </div>
  

  <!-- Konten halaman dimulai di sini -->
  <div class="content">
