<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title = 'Beranda';
$stocks = mysqli_query($conn, "SELECT bg.group_name, SUM(bs.quantity) AS quantity, MIN(bs.minimum_stock) AS minimum_stock FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id GROUP BY bg.id, bg.group_name ORDER BY bg.id");
$totalDonor = get_count($conn, 'donors');
$totalStock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) AS total FROM blood_stock"))['total'];
$totalRequest = get_count($conn, 'blood_requests');
include 'includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Sistem Informasi Bank Darah Banten</span>
            <h1>Kelola donor, stok, dan permintaan darah secara lebih cepat.</h1>
            <p>SIDARA BANTEN membantu petugas dan masyarakat memahami ketersediaan darah per kota/kabupaten, melakukan pendaftaran donor, serta mengajukan kebutuhan darah secara online.</p>
            <div class="hero-actions">
                <a class="btn btn-light" href="daftar_donor.php">Daftar Jadi Donor</a>
                <a class="btn btn-outline-light" href="permintaan_darah.php">Ajukan Permintaan Darah</a>
            </div>
        </div>
        <div class="hero-card">
            <div class="blood-drop"></div>
            <h2 style="text-align:center;margin:0 0 18px">Ringkasan Layanan</h2>
            <div class="stat-mini">
                <div><strong><?= e($totalDonor) ?></strong><span>Donor Terdata</span></div>
                <div><strong><?= e($totalStock) ?></strong><span>Kantong Darah</span></div>
                <div><strong><?= e($totalRequest) ?></strong><span>Permintaan</span></div>
                <div><strong>8</strong><span>Golongan Darah</span></div>
            </div>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <h2 class="section-title">Status Stok Darah</h2>
        <p class="section-subtitle">Pantau ringkasan ketersediaan darah berdasarkan golongan. Untuk rincian per kota/kabupaten, gunakan menu Cek Stok.</p>
        <div class="grid grid-4">
            <?php while($s = mysqli_fetch_assoc($stocks)): [$label,$class]=stock_status($s['quantity'],$s['minimum_stock']); $percent=min(100, round(($s['quantity']/max(1,$s['minimum_stock']*2))*100)); ?>
            <div class="card stock-card">
                <div class="stock-top">
                    <span class="stock-group"><?= e($s['group_name']) ?></span>
                    <span class="badge badge-<?= e($class) ?>"><?= e($label) ?></span>
                </div>
                <p><strong><?= e($s['quantity']) ?></strong> kantong tersedia</p>
                <div class="progress"><span style="width:<?= $percent ?>%"></span></div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<section class="section" style="background:#fff">
    <div class="container">
        <h2 class="section-title">Fitur Sistem</h2>
        <div class="grid grid-3">
            <div class="card"><h3>Manajemen Stok Darah</h3><p>Petugas dapat menambah, mengurangi, dan memantau stok darah berdasarkan golongan darah.</p></div>
            <div class="card"><h3>Permintaan Darah Online</h3><p>Masyarakat dapat mengirim permintaan darah lengkap dengan rumah sakit, pasien, golongan darah, dan urgensi.</p></div>
            <div class="card"><h3>Validasi Donor</h3><p>Sistem membantu screening awal berdasarkan usia, berat badan, riwayat donor, dan catatan kesehatan.</p></div>
            <div class="card"><h3>Riwayat Donor</h3><p>Data donor dilengkapi histori donor sehingga petugas dapat melihat jadwal donor berikutnya.</p></div>
            <div class="card"><h3>Notifikasi Donor</h3><p>Petugas dapat membuat pengingat donor melalui email, WhatsApp, atau telepon.</p></div>
            <div class="card"><h3>Laporan</h3><p>Laporan donor, stok, dan permintaan dapat dicetak ke PDF melalui browser atau diekspor ke CSV/Excel.</p></div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
