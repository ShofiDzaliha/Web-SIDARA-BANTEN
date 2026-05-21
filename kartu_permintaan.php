<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$member = current_member();
$kode = $_GET['kode'] ?? '';
$stmt = mysqli_prepare($conn, "SELECT br.*, bg.group_name FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id WHERE br.request_code=? AND br.member_user_id=? LIMIT 1");
$mid = (int)$member['id'];
mysqli_stmt_bind_param($stmt, 'si', $kode, $mid);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { die('Kartu permintaan darah tidak ditemukan atau bukan milik akun Anda.'); }
if (in_array($data['status'], ['Selesai','Ditolak'], true)) { die('Kartu permintaan darah tidak dapat ditampilkan kembali karena status sudah ' . e($data['status']) . '.'); }
$page_title = 'Kartu Permintaan Darah';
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
        <h1 style="text-align:center;margin-bottom:4px">Kartu Permintaan Darah</h1>
        <p style="text-align:center" class="muted">Bukti pengajuan permintaan darah wilayah Provinsi Banten</p>
        <div class="card" style="box-shadow:none;margin:20px 0;background:#fff1f2">
            <h2 style="margin:0;color:#991b1b">Kode Permintaan: <?= e($data['request_code']) ?></h2>
            <p class="muted">Tanggal/Jam Permintaan: <?= e(date('d/m/Y H:i', strtotime($data['created_at']))) ?> WIB</p>
        </div>
        <table>
            <tr><th>Nama Pemohon</th><td><?= e($data['requester_name']) ?></td></tr>
            <tr><th>Nama Pasien</th><td><?= e($data['patient_name']) ?></td></tr>
            <tr><th>Rumah Sakit/Klinik</th><td><?= e($data['hospital_name']) ?></td></tr>
            <tr><th>No. HP/WhatsApp</th><td><?= e($data['phone']) ?></td></tr>
            <tr><th>Kota/Kabupaten</th><td><?= e($data['region']) ?></td></tr>
            <tr><th>Golongan Darah</th><td><?= e($data['group_name']) ?></td></tr>
            <tr><th>Jumlah Kantong</th><td><?= e($data['quantity']) ?> kantong</td></tr>
            <tr><th>Tingkat Urgensi</th><td><?= e($data['urgency']) ?></td></tr>
            <tr><th>Status</th><td><span class="status-label <?= request_status_class($data['status']) ?>"><?= e($data['status']) ?></span></td></tr>
            <tr><th>Keterangan Pemohon</th><td><?= e($data['notes'] ?: '-') ?></td></tr>
            <tr><th>Keterangan Petugas</th><td><?= e($data['officer_note'] ?: '-') ?></td></tr>
        </table>
        <div class="signature-section">
            <div class="signature-row">
                <div class="signature-box">
                    <div class="signature-title">Ttd Penanggung Jawab</div>
                    <div class="signature-line">( <?= e($data['requester_name']) ?> )</div>
                </div>
                <div class="signature-box">
                    <div class="signature-title">Ttd Petugas</div>
                    <div class="signature-line">( ........................................ )</div>
                </div>
            </div>
        </div>
        <div class="alert alert-warning"><strong>Catatan:</strong> Kartu ini adalah bukti pengajuan permintaan darah. Petugas SIDARA BANTEN akan melakukan verifikasi status dan ketersediaan stok sesuai wilayah.</div>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
