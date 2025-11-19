<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$stmt = $mysqli->prepare("SELECT nama, harga, stok, foto FROM kue WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($nama, $harga, $stok, $foto);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: dashboard.php'); exit;
}
$stmt->close();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);

    if ($nama === '' || $harga <= 0) $errors[] = "Nama dan harga wajib diisi (harga > 0).";

    if (!empty($_FILES['foto']['name'])) {
        $file = $_FILES['foto'];
        $allowed = ['image/jpeg','image/png','image/gif'];
        if ($file['error'] === 0) {
            if (!in_array($file['type'], $allowed)) {
                $errors[] = "Format file tidak diizinkan. Hanya JPG/PNG/GIF.";
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = "Ukuran file maksimal 2MB.";
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newname = uniqid('kue_') . '.' . $ext;
                $target = __DIR__ . '/uploads/' . $newname;
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors[] = "Gagal menyimpan file.";
                } else {
                    if ($foto && file_exists(__DIR__.'/uploads/'.$foto)) {
                        @unlink(__DIR__.'/uploads/'.$foto);
                    }
                    $foto = $newname;
                }
            }
        } else {
            $errors[] = "Error upload file.";
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
        $stmt->bind_param('siisi', $nama, $harga, $stok, $foto, $id);
        if ($stmt->execute()) {
            header('Location: dashboard.php'); exit;
        } else {
            $errors[] = "Gagal update: " . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Kue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.img-preview{max-width:150px;max-height:150px;object-fit:cover}</style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-3">
    <h4>Edit Kue</h4>
    <?php foreach($errors as $e): ?>
      <div class="alert alert-danger"><?=htmlspecialchars($e)?></div>
    <?php endforeach; ?>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-2"><label>Nama Kue</label><input name="nama" class="form-control" value="<?=htmlspecialchars($nama)?>" required></div>
      <div class="mb-2"><label>Harga</label><input name="harga" type="number" class="form-control" value="<?=intval($harga)?>" required></div>
      <div class="mb-2"><label>Stok</label><input name="stok" type="number" class="form-control" value="<?=intval($stok)?>" required></div>

      <div class="mb-2">
        <label>Foto sekarang</label><br>
        <?php if($foto && file_exists('uploads/'.$foto)): ?>
          <img src="uploads/<?=htmlspecialchars($foto)?>" class="img-preview mb-2" alt="">
        <?php else: ?>
          <div class="mb-2">Tidak ada foto</div>
        <?php endif; ?>
        <label>Ganti foto (opsional)</label>
        <input type="file" name="foto" accept="image/*" class="form-control">
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
</body>
</html>
