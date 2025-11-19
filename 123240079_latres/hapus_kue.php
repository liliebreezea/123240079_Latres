<?php
require_once 'koneksi.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$stmt = $mysqli->prepare("SELECT foto FROM kue WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($foto);
if ($stmt->fetch()) {
    $stmt->close();
    $del = $mysqli->prepare("DELETE FROM kue WHERE id = ?");
    $del->bind_param('i', $id);
    if ($del->execute()) {
        if ($foto && file_exists(__DIR__.'/uploads/'.$foto)) {
            @unlink(__DIR__.'/uploads/'.$foto);
        }
    }
    $del->close();
}
header('Location: dashboard.php');
exit;

