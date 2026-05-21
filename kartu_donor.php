<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$member = current_member();
$kode = $_GET['kode'] ?? '';
$stmt = mysqli_prepare($conn, "SELECT d.*, bg.group_name FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id WHERE d.donor_code=? AND d.member_user_id=? LIMIT 1");
$mid = (int)$member['id'];
mysqli_stmt_bind_param($stmt, 'si', $kode, $mid);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { die('Kartu donor tidak ditemukan atau bukan milik akun Anda.'); }
if (in_array($data['process_status'] ?? 'Menunggu', ['Selesai','Ditolak'], true)) { die('Kartu pendaftaran tidak dapat ditampilkan kembali karena status sudah ' . e($data['process_status']) . '.'); }
$page_title = 'Kartu Pendaftaran Donor';
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <div class="toolbar no-print"><a class="btn btn-light" href="riwayat_user.php">Kembali ke Riwayat</a><button class="btn" onclick="window.print()">Download/Cetak PDF</button></div>
    <div class="print-area service-card-print">
        <div class="card-brand">
            <img src="assets/img/logo-sidara-banten.png" alt="Logo SIDARA BANTEN">
            <div class="card-brand-text">
                <h2>SIDARA BANTEN</h2>
                <p>Sistem Informasi Donor dan Bank Darah Banten</p>
            </div>
        </div>
        <h1 style="text-align:center;margin-bottom:4px">Kartu Pendaftaran Donor Darah</h1>
        <p style="text-align:center" class="muted">Bukti pendaftaran pendonor darah wilayah Provinsi Banten</p>
        <div class="card" style="box-shadow:none;margin:20px 0;background:#fff1f2">
            <h2 style="margin:0;color:#991b1b">Kode Donor: <?= e($data['donor_code']) ?></h2>
            <p class="muted">Tanggal/Jam Pendaftaran: <?= e(date('d/m/Y H:i', strtotime($data['created_at']))) ?> WIB</p>
        </div>
        <table>
            <tr><th>Nama Lengkap</th><td><?= e($data['full_name']) ?></td></tr>
            <tr><th>NIK</th><td><?= e($data['nik'] ?: '-') ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($data['gender']) ?></td></tr>
            <tr><th>Tanggal Lahir</th><td><?= e(date('d/m/Y', strtotime($data['birth_date']))) ?></td></tr>
            <tr><th>No. HP/WhatsApp</th><td><?= e($data['phone']) ?></td></tr>
            <tr><th>Email</th><td><?= e($data['email'] ?: '-') ?></td></tr>
            <tr><th>Kota/Kabupaten</th><td><?= e($data['city']) ?></td></tr>
            <tr><th>Alamat</th><td><?= e($data['address']) ?></td></tr>
            <tr><th>Golongan Darah</th><td><?= e($data['group_name']) ?></td></tr>
            <tr><th>Berat Badan</th><td><?= e($data['weight']) ?> kg</td></tr>
            <tr><th>Donor Terakhir</th><td><?= e($data['last_donation_date'] ? date('d/m/Y', strtotime($data['last_donation_date'])) : '-') ?></td></tr>
            <tr><th>Catatan Kesehatan</th><td><?= e($data['health_notes'] ?: '-') ?></td></tr>
            <tr><th>Status Screening Awal</th><td><strong><?= e($data['status']) ?></strong></td></tr>
            <tr><th>Status Proses</th><td><span class="status-label <?= request_status_class($data['process_status'] ?? 'Menunggu') ?>"><?= e($data['process_status'] ?? 'Menunggu') ?></span></td></tr>
            <tr><th>Keterangan Petugas</th><td><?= e($data['officer_note'] ?: '-') ?></td></tr>
            <tr><th>Tenggat Donor</th><td><strong><?= e(date('d/m/Y H:i', strtotime($data['registration_deadline']))) ?> WIB</strong></td></tr>
        </table>
        <div class="signature-section">
            <div class="signature-row">
                <div class="signature-box">
                    <div class="signature-title">Ttd Pendonor</div>
                    <div class="signature-line">( <?= e($data['full_name']) ?> )</div>
                </div>
                <div class="signature-box">
                    <div class="signature-title">Ttd Petugas</div>
                    <div class="signature-line">( ........................................ )</div>
                </div>
            </div>
        </div>
        <div class="alert alert-warning"><strong>Catatan:</strong> Tenggat waktu donor adalah 1 minggu sejak pendaftaran. Silakan donor di wilayah terdekat Anda di Provinsi Banten. Pemeriksaan akhir tetap dilakukan oleh petugas kesehatan sebelum proses donor.</div>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
