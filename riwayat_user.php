<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$page_title = 'Riwayat Saya';
$member = current_member();
$mid = (int)$member['id'];
$donorRegion = $_GET['donor_wilayah'] ?? '';
$donorStatus = $_GET['donor_status'] ?? '';
$reqRegion = $_GET['req_wilayah'] ?? '';
$reqStatus = $_GET['req_status'] ?? '';
$donorWhere = "d.member_user_id=$mid";
if ($donorRegion !== '') $donorWhere .= " AND d.city='" . mysqli_real_escape_string($conn, $donorRegion) . "'";
if ($donorStatus !== '') $donorWhere .= " AND d.process_status='" . mysqli_real_escape_string($conn, $donorStatus) . "'";
$reqWhere = "br.member_user_id=$mid";
if ($reqRegion !== '') $reqWhere .= " AND br.region='" . mysqli_real_escape_string($conn, $reqRegion) . "'";
if ($reqStatus !== '') $reqWhere .= " AND br.status='" . mysqli_real_escape_string($conn, $reqStatus) . "'";
$donors = mysqli_query($conn, "SELECT d.*, bg.group_name FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id WHERE $donorWhere ORDER BY d.created_at DESC");
$requests = mysqli_query($conn, "SELECT br.*, bg.group_name FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id WHERE $reqWhere ORDER BY br.created_at DESC");
$statusOptions = ['Menunggu','Diproses','Selesai','Ditolak'];
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Riwayat Saya</h1>
    <p class="section-subtitle">Pantau status pendaftaran donor dan permintaan darah yang pernah Anda kirim.</p>

    <div class="card" style="margin-bottom:22px">
        <div class="toolbar"><h3>Riwayat Pendaftaran Donor</h3></div>
        <form method="get" class="filter-row" style="margin-bottom:14px">
            <input type="hidden" name="req_wilayah" value="<?= e($reqRegion) ?>">
            <input type="hidden" name="req_status" value="<?= e($reqStatus) ?>">
            <select name="donor_wilayah"><option value="">Semua wilayah</option><?= region_options($donorRegion) ?></select>
            <select name="donor_status"><option value="">Semua status</option><?php foreach($statusOptions as $s): ?><option value="<?= e($s) ?>" <?= $donorStatus===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select>
            <button class="btn" type="submit">Filter Donor</button>
        </form>
        <div class="table-wrap" style="box-shadow:none"><table><thead><tr><th>Kode</th><th>Tanggal Daftar</th><th>Tenggat</th><th>Wilayah</th><th>Gol.</th><th>Status Proses</th><th>Screening</th><th>Keterangan Petugas</th><th>Aksi</th></tr></thead><tbody>
        <?php if(mysqli_num_rows($donors)===0): ?><tr><td colspan="9">Belum ada riwayat pendaftaran donor.</td></tr><?php endif; ?>
        <?php while($d=mysqli_fetch_assoc($donors)): $ps=$d['process_status'] ?? 'Menunggu'; ?>
            <tr>
                <td><?= e($d['donor_code']) ?></td>
                <td><?= e(date('d/m/Y H:i', strtotime($d['created_at']))) ?></td>
                <td><?= e($d['registration_deadline'] ? date('d/m/Y H:i', strtotime($d['registration_deadline'])) : '-') ?></td>
                <td><?= e($d['city']) ?></td>
                <td><?= e($d['group_name']) ?></td>
                <td><span class="status-label <?= request_status_class($ps) ?>"><?= e($ps) ?></span></td>
                <td><?= e($d['status']) ?></td>
                <td class="officer-note"><?= e($d['officer_note'] ?: '-') ?></td>
                <td>
                    <?php if(in_array($ps, ['Selesai','Ditolak'], true)): ?>
                        <span class="muted">Kartu tidak tersedia</span>
                    <?php else: ?>
                        <a class="btn small" href="kartu_donor.php?kode=<?= e(urlencode($d['donor_code'])) ?>">Lihat Kartu</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody></table></div>
    </div>

    <div class="card">
        <div class="toolbar"><h3>Riwayat Permintaan Darah</h3></div>
        <form method="get" class="filter-row" style="margin-bottom:14px">
            <input type="hidden" name="donor_wilayah" value="<?= e($donorRegion) ?>">
            <input type="hidden" name="donor_status" value="<?= e($donorStatus) ?>">
            <select name="req_wilayah"><option value="">Semua wilayah</option><?= region_options($reqRegion) ?></select>
            <select name="req_status"><option value="">Semua status</option><?php foreach($statusOptions as $s): ?><option value="<?= e($s) ?>" <?= $reqStatus===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select>
            <button class="btn" type="submit">Filter Permintaan</button>
        </form>
        <div class="table-wrap" style="box-shadow:none"><table><thead><tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th>RS/Klinik</th><th>Wilayah</th><th>Gol.</th><th>Jumlah</th><th>Urgensi</th><th>Status</th><th>Keterangan Petugas</th><th>Aksi</th></tr></thead><tbody>
        <?php if(mysqli_num_rows($requests)===0): ?><tr><td colspan="11">Belum ada riwayat permintaan darah.</td></tr><?php endif; ?>
        <?php while($r=mysqli_fetch_assoc($requests)): ?>
            <tr>
                <td><?= e($r['request_code']) ?></td>
                <td><?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
                <td><?= e($r['patient_name']) ?></td>
                <td><?= e($r['hospital_name']) ?></td>
                <td><?= e($r['region']) ?></td>
                <td><?= e($r['group_name']) ?></td>
                <td><?= e($r['quantity']) ?></td>
                <td><?= e($r['urgency']) ?></td>
                <td><span class="status-label <?= request_status_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td class="officer-note"><?= e($r['officer_note'] ?: '-') ?></td>
                <td>
                    <?php if(in_array($r['status'], ['Selesai','Ditolak'], true)): ?>
                        <span class="muted">Kartu tidak tersedia</span>
                    <?php else: ?>
                        <a class="btn small" href="kartu_permintaan.php?kode=<?= e(urlencode($r['request_code'])) ?>">Lihat Kartu</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody></table></div>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
