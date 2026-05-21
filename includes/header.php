<?php
require_once __DIR__ . '/functions.php';
$member = current_member();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>SIDARA BANTEN</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="public-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php"><span class="brand-icon">❤</span><span>SIDARA BANTEN</span></a>
        <nav class="public-nav">
            <a href="index.php">Beranda</a>
            <a href="cek_stok.php">Cek Stok</a>
            <a href="daftar_donor.php">Daftar Donor</a>
            <a href="permintaan_darah.php">Butuh Darah</a>
            <?php if ($member): ?>
                <a href="riwayat_user.php">Riwayat Saya</a>
            <?php endif; ?>
            <a href="edukasi_donor.php">Edukasi</a>
            <a href="kontak.php">Kontak</a>
            <?php if ($member): ?>
                <div class="member-menu">
                    <button class="member-trigger" type="button">
                        <span class="member-avatar"><?= e(member_initials($member['full_name'] ?? $member['username'] ?? 'U')) ?></span>
                        <span>Profil</span>
                    </button>
                    <div class="member-dropdown">
                        <div class="profile-mini">
                            <strong><?= e($member['full_name'] ?? '-') ?></strong>
                            <small>@<?= e($member['username'] ?? '-') ?> · <?= e($member['city'] ?? '-') ?></small>
                        </div>
                        <a href="user_profile.php">Setting Profil</a>
                        <a href="riwayat_user.php">Riwayat Pendaftaran & Permintaan</a>
                        <a href="user_logout.php">Keluar User</a>
                    </div>
                </div>
            <?php else: ?>
                <a class="btn btn-outline-light" href="user_login.php">Login/Registrasi User</a>
            <?php endif; ?>
            <a class="btn btn-outline-light" href="login.php">Masuk Admin</a>
        </nav>
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
    </div>
</header>
<main>
