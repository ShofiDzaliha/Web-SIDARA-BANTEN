<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_role(['admin','petugas']);
$user = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>Admin SIDARA BANTEN</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<aside class="sidebar">
    <a class="brand admin-brand" href="dashboard.php"><span class="brand-icon">❤</span><span>SIDARA BANTEN</span></a>
    <div class="user-panel">
        <strong><?= e($user['name']) ?></strong>
        <small><?= e(ucfirst($user['role'])) ?></small>
    </div>
    <nav class="side-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="donors.php">Data Donor</a>
        <a href="stock.php">Stok Darah</a>
        <a href="requests.php">Permintaan Darah</a>
        <a href="screenings.php">Validasi Donor</a>
        <a href="notifications.php">Notifikasi Donor</a>
        <a href="reports.php">Laporan</a>
        <?php if ($user['role'] === 'admin'): ?>
            <a href="users.php">Akun Admin/Petugas</a>
            <a href="member_users.php">Akun Users</a>
        <?php endif; ?>
        <a href="../index.php" target="_blank">Lihat Website</a>
        <a href="../logout.php">Keluar</a>
    </nav>
</aside>
<section class="admin-main">
    <header class="topbar">
        <button class="btn btn-light small" onclick="toggleSidebar()">☰</button>
        <div>
            <strong><?= isset($page_title) ? e($page_title) : 'Dashboard' ?></strong>
            <small>Panel pengelolaan bank darah Provinsi Banten</small>
        </div>
    </header>
    <div class="admin-content">
