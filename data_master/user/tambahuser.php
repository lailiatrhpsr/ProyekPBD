<?php
session_start();
if (!isset($_SESSION['iduser'])) { header("Location: ../login.php"); exit; }
include '../db.php';
if (isset($_POST['simpan'])) {
    $id = (int)$_POST['iduser'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = md5($_POST['password']);
    $idrole = (int)$_POST['idrole'];
    mysqli_query($conn, "INSERT INTO `user` (iduser, username, `password`, idrole, nama) VALUES ($id, '$username', '$password', $idrole, '$nama')");
    header("Location: index.php"); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tambah User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
  <div class="content">
  <div class="card-custom">
  <h3>Tambah User</h3>
  <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>
  <form method="post">
    <div class="mb-3"><label>ID User</label><input name="iduser" class="form-control" type="number" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Nama</label><input name="nama" class="form-control"></div>
    <div class="mb-3"><label>Password</label><input name="password" class="form-control" required></div>
    <div class="mb-3"><label>Role (idrole)</label><input name="idrole" class="form-control" type="number" required></div>
    <button class="btn btn-primary" name="simpan">Simpan</button>
  </form>
</div>
</div>
</body></html>