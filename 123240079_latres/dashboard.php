<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ambil data kue
$result = $mysqli->query("SELECT * FROM kue ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Katalog Kue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.card-img-top{height:150px;object-fit:cover}</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand" href="#">Katalog Kue</a>
    <div>
      <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="mb-3">
    <a href="tambah_kue.php" class="btn btn-primary">Tambah Kue</a>
  </div>

  <div class="row">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="col-md-3 mb-4">
        <div class="card">
          <?php if($row['foto'] && file_exists('uploads/'.$row['foto'])): ?>
            <img src="uploads/<?=htmlspecialchars($row['foto'])?>" class="card-img-top" alt="">
          <?php else: ?>
            <img src="https://via.placeholder.com/300x150?text=No+Image" class="card-img-top" alt="">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($row['nama'])?></h5>
            <p class="card-text">Harga: Rp <?=number_format($row['harga'],0,',','.')?><br>Stok: <?=intval($row['stok'])?></p>
            <a href="edit_kue.php?id=<?=$row['id']?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="hapus_kue.php?id=<?=$row['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kue ini?')">Hapus</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body>
</html>
