<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_login();
$type=$_GET['type']??'ringkasan';
$title='Laporan SIDARA BANTEN';
$where='1=1';
$query=null;
if($type==='stok'){
    $title='Laporan Stok Darah SIDARA BANTEN';
    $region=$_GET['stock_wilayah']??'';
    if($region!=='') $where.=" AND bs.region='".mysqli_real_escape_string($conn,$region)."'";
    $query=mysqli_query($conn,"SELECT bs.region, bg.group_name, bs.quantity, bs.minimum_stock, bs.updated_at FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id WHERE $where ORDER BY bs.region,bg.id");
}elseif($type==='permintaan'){
    $title='Laporan Permintaan Darah SIDARA BANTEN';
    $region=$_GET['req_wilayah']??''; $period=$_GET['req_periode']??'bulan'; $from=$_GET['req_dari']??default_date_from($period); $to=$_GET['req_sampai']??default_date_to($period);
    $where=report_date_condition('br.created_at',$from,$to);
    if($region!=='') $where.=" AND br.region='".mysqli_real_escape_string($conn,$region)."'";
    $query=mysqli_query($conn,"SELECT br.*, bg.group_name, u.name AS handler FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id LEFT JOIN users u ON u.id=br.handled_by WHERE $where ORDER BY br.created_at DESC");
}elseif($type==='pendonor'){
    $title='Laporan Pendonor SIDARA BANTEN';
    $region=$_GET['donor_wilayah']??''; $period=$_GET['donor_periode']??'bulan'; $from=$_GET['donor_dari']??default_date_from($period); $to=$_GET['donor_sampai']??default_date_to($period);
    $where=report_date_condition('d.created_at',$from,$to);
    if($region!=='') $where.=" AND d.city='".mysqli_real_escape_string($conn,$region)."'";
    $query=mysqli_query($conn,"SELECT d.*, bg.group_name, mu.username AS member_username FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id LEFT JOIN member_users mu ON mu.id=d.member_user_id WHERE $where ORDER BY d.created_at DESC");
}else{
    $query=mysqli_query($conn,"SELECT bs.region, bg.group_name, bs.quantity, bs.minimum_stock, bs.updated_at FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id ORDER BY bs.region,bg.id");
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title><?= e($title) ?></title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container section">
    <div class="toolbar no-print"><a class="btn btn-light" href="../admin/reports.php">Kembali</a><button class="btn" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="print-area">
        <div class="card-brand">
            <img src="../assets/img/logo-sidara-banten.png" alt="Logo SIDARA BANTEN">
            <div class="card-brand-text"><h2>SIDARA BANTEN</h2><p>Sistem Informasi Donor dan Bank Darah Banten</p></div>
        </div>
        <h1 style="text-align:center;margin-bottom:4px"><?= e($title) ?></h1>
        <p style="text-align:center" class="muted">Tanggal cetak: <?= date('d/m/Y H:i') ?> WIB</p>
        <?php if($type==='stok' || $type==='ringkasan'): ?>
            <h2>Data Stok Darah</h2>
            <table><thead><tr><th>Wilayah</th><th>Golongan</th><th>Jumlah</th><th>Batas Minimum</th><th>Status</th><th>Diperbarui</th></tr></thead><tbody>
            <?php while($s=mysqli_fetch_assoc($query)): [$label,$class]=stock_status($s['quantity'],$s['minimum_stock']); ?><tr><td><?= e($s['region']) ?></td><td><?= e($s['group_name']) ?></td><td><?= e($s['quantity']) ?></td><td><?= e($s['minimum_stock']) ?></td><td><?= e($label) ?></td><td><?= e(date('d/m/Y H:i',strtotime($s['updated_at']))) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        <?php elseif($type==='permintaan'): ?>
            <h2>Data Permintaan Darah</h2>
            <table><thead><tr><th>Kode</th><th>Tanggal</th><th>Pemohon</th><th>Pasien</th><th>RS/Klinik</th><th>Wilayah</th><th>Gol.</th><th>Jumlah</th><th>Urgensi</th><th>Status</th><th>Petugas</th><th>Keterangan Pemohon</th><th>Keterangan Petugas</th></tr></thead><tbody>
            <?php while($r=mysqli_fetch_assoc($query)): ?><tr><td><?= e($r['request_code']) ?></td><td><?= e(date('d/m/Y H:i',strtotime($r['created_at']))) ?></td><td><?= e($r['requester_name']) ?><br><?= e($r['phone']) ?></td><td><?= e($r['patient_name']) ?></td><td><?= e($r['hospital_name']) ?></td><td><?= e($r['region']) ?></td><td><?= e($r['group_name']) ?></td><td><?= e($r['quantity']) ?></td><td><?= e($r['urgency']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['handler']??'-') ?></td><td><?= e($r['notes']) ?></td><td><?= e($r['officer_note'] ?: '-') ?></td></tr><?php endwhile; ?>
            </tbody></table>
        <?php elseif($type==='pendonor'): ?>
            <h2>Data Pendonor</h2>
            <table><thead><tr><th>Kode</th><th>Tanggal Daftar</th><th>Tenggat</th><th>Nama</th><th>NIK</th><th>Gender</th><th>HP</th><th>Email</th><th>Wilayah</th><th>Gol.</th><th>Berat</th><th>Donor Terakhir</th><th>Screening</th><th>Status Proses</th><th>Keterangan Petugas</th><th>Akun User</th></tr></thead><tbody>
            <?php while($d=mysqli_fetch_assoc($query)): ?><tr><td><?= e($d['donor_code']) ?></td><td><?= e(date('d/m/Y H:i',strtotime($d['created_at']))) ?></td><td><?= e($d['registration_deadline']?date('d/m/Y H:i',strtotime($d['registration_deadline'])):'-') ?></td><td><?= e($d['full_name']) ?></td><td><?= e($d['nik']) ?></td><td><?= e($d['gender']) ?></td><td><?= e($d['phone']) ?></td><td><?= e($d['email']) ?></td><td><?= e($d['city']) ?></td><td><?= e($d['group_name']) ?></td><td><?= e($d['weight']) ?></td><td><?= e($d['last_donation_date'] ?: '-') ?></td><td><?= e($d['status']) ?></td><td><?= e($d['process_status'] ?? 'Menunggu') ?></td><td><?= e($d['officer_note'] ?: '-') ?></td><td><?= e($d['member_username']??'-') ?></td></tr><?php endwhile; ?>
            </tbody></table>
        <?php endif; ?>
    </div>
</div>
</body></html>
