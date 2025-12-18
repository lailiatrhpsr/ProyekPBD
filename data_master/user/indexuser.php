<?php 
include '../../db.php'; 
include '../../helpers/header.php';
?>

<body class="p-4">
<div class="content">
  <div class="card-custom">

    <h2 class="fw-bold text-primary mb-3">👤 Data User</h2>
    <a href="../../index.php" class="btn btn-secondary mb-3">← Kembali</a>

    <!-- Form pencarian -->
    <form class="mb-3" method="get">
      <div class="row g-2 w-50">
        <div class="col">
          <input type="text" name="q" class="form-control" 
                 placeholder="Cari username..." 
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        </div>
        <div class="col-auto">
          <button class="btn btn-outline-primary">Cari</button>
        </div>
      </div>
    </form>

    <!-- Tabel user -->
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Role</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $q = trim($_GET['q'] ?? '');
        if ($q !== '') {
            $stmt = $conn->prepare("CALL sp_search_user(?)");
            $stmt->bind_param('s', $q);
            $stmt->execute();
            $res = $stmt->get_result();
        } else {
            $res = $conn->query("SELECT iduser, username, nama_role FROM v_user ORDER BY iduser");
        }

        if ($res && $res->num_rows > 0):
          while($row = $res->fetch_assoc()):
        ?>
        <tr>
          <td><?= $row['iduser'] ?></td>
          <td><?= htmlspecialchars($row['username']) ?></td>
          <td><?= htmlspecialchars($row['nama_role']) ?></td>
        </tr>
        <?php 
          endwhile;
        else: 
        ?>
        <tr><td colspan="3" class="text-center">Tidak ada data</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

  </div>
</div>  
</body>
