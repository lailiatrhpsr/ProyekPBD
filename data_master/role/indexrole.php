<?php include '../../db.php'; 
include '../../helpers/header.php';
?>
<!DOCTYPE html>
<html lang="id">
    <div class="content">
<head>
<meta charset="UTF-8">
<title>Data Role</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="card-custom">

<h2>Data Role</h2>
<a href="../../index.php" class="btn btn-secondary mb-3">← Kembali</a>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Role</th>
</tr>
</thead>

<tbody>
<?php
$query = mysqli_query($conn, "SELECT * FROM v_role ORDER BY idrole");
while ($row = mysqli_fetch_assoc($query)) {
    echo "
    <tr>
        <td>{$row['idrole']}</td>
        <td>{$row['nama_role']}</td>
    </tr>";
}
?>
</tbody>
</table>
</div>
</div>
</body>
</html>
