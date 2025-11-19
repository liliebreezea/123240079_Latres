<?php
require_once 'koneksi.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = "Semua field wajib diisi.";
    }

    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Username sudah dipakai.";
    }
    $stmt->close();

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param('ss', $username, $hash);
        if ($stmt->execute()) {
            header('Location: login.php?registered=1');
            exit;
        } else {
            $errors[] = "Gagal mendaftar: " . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-3">
        <h4 class="card-title">Register</h4>
        <?php foreach($errors as $e): ?>
          <div class="alert alert-danger"><?=htmlspecialchars($e)?></div>
        <?php endforeach; ?>
        <form method="post" action="">
          <div class="mb-2">
            <label>Username</label>
            <input class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <button class="btn btn-success w-100">Register</button>
        </form>
        <hr>
        <a>Sudah punya akun? </a>
        <a href="login.php">Login</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
