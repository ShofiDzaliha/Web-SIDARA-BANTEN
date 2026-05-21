<?php
$page_title='Laporan';
include 'layout/header.php';

$stockRegion=$_GET['stock_wilayah']??'';

$reqRegion=$_GET['req_wilayah']??'';
$reqPeriod=$_GET['req_periode']??'bulan';
$reqFrom=$_GET['req_dari']??default_date_from($reqPeriod);
$reqTo=$_GET['req_sampai']??default_date_to($reqPeriod);

$donorRegion=$_GET['donor_wilayah']??'';
$donorPeriod=$_GET['donor_periode']??'bulan';
$donorFrom=$_GET['donor_dari']??default_date_from($donorPeriod);
$donorTo=$_GET['donor_sampai']??default_date_to($donorPeriod);

$stockWhere='1=1';
if($stockRegion!=='') {
    $stockWhere.=" AND bs.region='".mysqli_real_escape_string($conn,$stockRegion)."'";
}

$stocks=mysqli_query($conn,"
    SELECT bs.region, bg.group_name, bs.quantity, bs.minimum_stock, bs.updated_at 
    FROM blood_stock bs 
    JOIN blood_groups bg ON bg.id=bs.blood_group_id 
    WHERE $stockWhere 
    ORDER BY bs.region,bg.id
");

$reqWhere=report_date_condition('br.created_at',$reqFrom,$reqTo);
if($reqRegion!=='') {
    $reqWhere.=" AND br.region='".mysqli_real_escape_string($conn,$reqRegion)."'";
}

$requests=mysqli_query($conn,"
    SELECT br.*, bg.group_name, u.name AS handler 
    FROM blood_requests br 
    JOIN blood_groups bg ON bg.id=br.blood_group_id 
    LEFT JOIN users u ON u.id=br.handled_by 
    WHERE $reqWhere 
    ORDER BY br.created_at DESC
");

$donorWhere=report_date_condition('d.created_at',$donorFrom,$donorTo);
if($donorRegion!=='') {
    $donorWhere.=" AND d.city='".mysqli_real_escape_string($conn,$donorRegion)."'";
}

$donors=mysqli_query($conn,"
    SELECT d.*, bg.group_name, mu.username AS member_username 
    FROM donors d 
    JOIN blood_groups bg ON bg.id=d.blood_group_id 
    LEFT JOIN member_users mu ON mu.id=d.member_user_id 
    WHERE $donorWhere 
    ORDER BY d.created_at DESC
");

$donorsTotal=get_count($conn,'donors');
$requestsTotal=get_count($conn,'blood_requests');
$stockTotal=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(quantity),0) total FROM blood_stock"))['total'];
$done=get_count($conn,'blood_requests',"status='Selesai'");

$stockQuery = build_query_string([
    'type'=>'stok',
    'stock_wilayah'=>$stockRegion
]);

$reqQuery = build_query_string([
    'type'=>'permintaan',
    'req_wilayah'=>$reqRegion,
    'req_periode'=>$reqPeriod,
    'req_dari'=>$reqFrom,
    'req_sampai'=>$reqTo
]);

$donorQuery = build_query_string([
    'type'=>'pendonor',
    'donor_wilayah'=>$donorRegion,
    'donor_periode'=>$donorPeriod,
    'donor_dari'=>$donorFrom,
    'donor_sampai'=>$donorTo
]);
?>

<div class="toolbar">
    <h2>Laporan Sistem SIDARA BANTEN</h2>
</div>

<div class="dashboard-cards">
    <div class="metric">
        <span>Donor</span>
        <strong><?= e($donorsTotal) ?></strong>
    </div>

    <div class="metric">
        <span>Stok Darah</span>
        <strong><?= e($stockTotal) ?></strong>
    </div>

    <div class="metric">
        <span>Permintaan</span>
        <strong><?= e($requestsTotal) ?></strong>
    </div>

    <div class="metric">
        <span>Selesai</span>
        <strong><?= e($done) ?></strong>
    </div>
</div>

<div class="card" id="laporan-stok" style="margin-bottom:22px;scroll-margin-top:24px">
    <h3>1. Laporan Stok Darah per Wilayah</h3>

    <form method="get" action="reports.php#laporan-stok" class="filter-row" style="margin-bottom:14px">
        <input type="hidden" name="req_wilayah" value="<?= e($reqRegion) ?>">
        <input type="hidden" name="req_periode" value="<?= e($reqPeriod) ?>">
        <input type="hidden" name="req_dari" value="<?= e($reqFrom) ?>">
        <input type="hidden" name="req_sampai" value="<?= e($reqTo) ?>">

        <input type="hidden" name="donor_wilayah" value="<?= e($donorRegion) ?>">
        <input type="hidden" name="donor_periode" value="<?= e($donorPeriod) ?>">
        <input type="hidden" name="donor_dari" value="<?= e($donorFrom) ?>">
        <input type="hidden" name="donor_sampai" value="<?= e($donorTo) ?>">

        <select name="stock_wilayah">
            <option value="">Semua wilayah</option>
            <?= region_options($stockRegion) ?>
        </select>

        <button class="btn" type="submit">Filter Stok</button>
    </form>

    <div class="report-actions">
        <a class="btn btn-light" href="../reports/laporan_cetak.php?<?= e($stockQuery) ?>" target="_blank">Print PDF Stok</a>
        <a class="btn btn-secondary" href="../exports/report_csv.php?<?= e($stockQuery) ?>">Export CSV/Excel Stok</a>
    </div>

    <div class="table-wrap" style="box-shadow:none;margin-top:14px">
        <table>
            <thead>
                <tr>
                    <th>Wilayah</th>
                    <th>Golongan</th>
                    <th>Jumlah Stok</th>
                    <th>Batas Minimum</th>
                    <th>Status</th>
                    <th>Diperbarui</th>
                </tr>
            </thead>

            <tbody>
                <?php while($s=mysqli_fetch_assoc($stocks)): ?>
                    <?php [$label,$class]=stock_status($s['quantity'],$s['minimum_stock']); ?>
                    <tr>
                        <td><?= e($s['region']) ?></td>
                        <td><?= e($s['group_name']) ?></td>
                        <td><?= e($s['quantity']) ?></td>
                        <td><?= e($s['minimum_stock']) ?></td>
                        <td>
                            <span class="badge badge-<?= e($class) ?>"><?= e($label) ?></span>
                        </td>
                        <td><?= e(date('d/m/Y H:i',strtotime($s['updated_at']))) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" id="laporan-permintaan" style="margin-bottom:22px;scroll-margin-top:24px">
    <h3>2. Laporan Permintaan Darah per Wilayah dan Rentang Tanggal</h3>

    <form method="get" action="reports.php#laporan-permintaan" class="filter-row" style="margin-bottom:14px">
        <input type="hidden" name="stock_wilayah" value="<?= e($stockRegion) ?>">

        <input type="hidden" name="donor_wilayah" value="<?= e($donorRegion) ?>">
        <input type="hidden" name="donor_periode" value="<?= e($donorPeriod) ?>">
        <input type="hidden" name="donor_dari" value="<?= e($donorFrom) ?>">
        <input type="hidden" name="donor_sampai" value="<?= e($donorTo) ?>">

        <select name="req_wilayah">
            <option value="">Semua wilayah</option>
            <?= region_options($reqRegion) ?>
        </select>

        <select name="req_periode">
            <option value="hari" <?= $reqPeriod==='hari'?'selected':'' ?>>Per Hari</option>
            <option value="minggu" <?= $reqPeriod==='minggu'?'selected':'' ?>>Per Minggu</option>
            <option value="bulan" <?= $reqPeriod==='bulan'?'selected':'' ?>>Per Bulan</option>
            <option value="tahun" <?= $reqPeriod==='tahun'?'selected':'' ?>>Per Tahun</option>
            <option value="semua" <?= $reqPeriod==='semua'?'selected':'' ?>>Semua Data</option>
        </select>

        <input class="input" type="date" name="req_dari" value="<?= e($reqFrom) ?>" title="Dari tanggal">
        <input class="input" type="date" name="req_sampai" value="<?= e($reqTo) ?>" title="Sampai tanggal">

        <button class="btn" type="submit">Filter Permintaan</button>
    </form>

    <div class="date-range-help">
        Tanggal laporan dicetak dari <strong><?= e($reqFrom ?: 'awal data') ?></strong> sampai <strong><?= e($reqTo ?: 'akhir data') ?></strong>.
    </div>

    <div class="report-actions">
        <a class="btn btn-light" href="../reports/laporan_cetak.php?<?= e($reqQuery) ?>" target="_blank">Print PDF Permintaan</a>
        <a class="btn btn-secondary" href="../exports/report_csv.php?<?= e($reqQuery) ?>">Export CSV/Excel Permintaan</a>
    </div>

    <div class="table-wrap" style="box-shadow:none;margin-top:14px">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pemohon</th>
                    <th>Pasien</th>
                    <th>RS/Klinik</th>
                    <th>Wilayah</th>
                    <th>Gol.</th>
                    <th>Jumlah</th>
                    <th>Urgensi</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th>Keterangan Pemohon</th>
                    <th>Keterangan Petugas</th>
                </tr>
            </thead>

            <tbody>
                <?php while($r=mysqli_fetch_assoc($requests)): ?>
                    <tr>
                        <td><?= e($r['request_code']) ?></td>
                        <td><?= e(date('d/m/Y H:i',strtotime($r['created_at']))) ?></td>
                        <td>
                            <?= e($r['requester_name']) ?><br>
                            <small><?= e($r['phone']) ?></small>
                        </td>
                        <td><?= e($r['patient_name']) ?></td>
                        <td><?= e($r['hospital_name']) ?></td>
                        <td><?= e($r['region']) ?></td>
                        <td><?= e($r['group_name']) ?></td>
                        <td><?= e($r['quantity']) ?></td>
                        <td><?= e($r['urgency']) ?></td>
                        <td>
                            <span class="status-label <?= request_status_class($r['status']) ?>"><?= e($r['status']) ?></span>
                        </td>
                        <td><?= e($r['handler']??'-') ?></td>
                        <td><?= e($r['notes']) ?></td>
                        <td><?= e($r['officer_note'] ?: '-') ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" id="laporan-pendonor" style="scroll-margin-top:24px">
    <h3>3. Laporan Pendonor per Wilayah dan Rentang Tanggal</h3>

    <form method="get" action="reports.php#laporan-pendonor" class="filter-row" style="margin-bottom:14px">
        <input type="hidden" name="stock_wilayah" value="<?= e($stockRegion) ?>">

        <input type="hidden" name="req_wilayah" value="<?= e($reqRegion) ?>">
        <input type="hidden" name="req_periode" value="<?= e($reqPeriod) ?>">
        <input type="hidden" name="req_dari" value="<?= e($reqFrom) ?>">
        <input type="hidden" name="req_sampai" value="<?= e($reqTo) ?>">

        <select name="donor_wilayah">
            <option value="">Semua wilayah</option>
            <?= region_options($donorRegion) ?>
        </select>

        <select name="donor_periode">
            <option value="hari" <?= $donorPeriod==='hari'?'selected':'' ?>>Per Hari</option>
            <option value="minggu" <?= $donorPeriod==='minggu'?'selected':'' ?>>Per Minggu</option>
            <option value="bulan" <?= $donorPeriod==='bulan'?'selected':'' ?>>Per Bulan</option>
            <option value="tahun" <?= $donorPeriod==='tahun'?'selected':'' ?>>Per Tahun</option>
            <option value="semua" <?= $donorPeriod==='semua'?'selected':'' ?>>Semua Data</option>
        </select>

        <input class="input" type="date" name="donor_dari" value="<?= e($donorFrom) ?>" title="Dari tanggal">
        <input class="input" type="date" name="donor_sampai" value="<?= e($donorTo) ?>" title="Sampai tanggal">

        <button class="btn" type="submit">Filter Donor</button>
    </form>

    <div class="date-range-help">
        Tanggal laporan dicetak dari <strong><?= e($donorFrom ?: 'awal data') ?></strong> sampai <strong><?= e($donorTo ?: 'akhir data') ?></strong>.
    </div>

    <div class="report-actions">
        <a class="btn btn-light" href="../reports/laporan_cetak.php?<?= e($donorQuery) ?>" target="_blank">Print PDF Pendonor</a>
        <a class="btn btn-secondary" href="../exports/report_csv.php?<?= e($donorQuery) ?>">Export CSV/Excel Pendonor</a>
    </div>

    <div class="table-wrap" style="box-shadow:none;margin-top:14px">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal Daftar</th>
                    <th>Tenggat</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Gender</th>
                    <th>HP</th>
                    <th>Email</th>
                    <th>Wilayah</th>
                    <th>Gol.</th>
                    <th>Berat</th>
                    <th>Donor Terakhir</th>
                    <th>Screening</th>
                    <th>Status Proses</th>
                    <th>Keterangan Petugas</th>
                    <th>Akun User</th>
                </tr>
            </thead>

            <tbody>
                <?php while($d=mysqli_fetch_assoc($donors)): ?>
                    <tr>
                        <td><?= e($d['donor_code']) ?></td>
                        <td><?= e(date('d/m/Y H:i',strtotime($d['created_at']))) ?></td>
                        <td><?= e($d['registration_deadline']?date('d/m/Y H:i',strtotime($d['registration_deadline'])):'-') ?></td>
                        <td><?= e($d['full_name']) ?></td>
                        <td><?= e($d['nik']) ?></td>
                        <td><?= e($d['gender']) ?></td>
                        <td><?= e($d['phone']) ?></td>
                        <td><?= e($d['email']) ?></td>
                        <td><?= e($d['city']) ?></td>
                        <td><?= e($d['group_name']) ?></td>
                        <td><?= e($d['weight']) ?></td>
                        <td><?= e($d['last_donation_date'] ?: '-') ?></td>
                        <td><?= e($d['status']) ?></td>
                        <td>
                            <span class="status-label <?= request_status_class($d['process_status'] ?? 'Menunggu') ?>">
                                <?= e($d['process_status'] ?? 'Menunggu') ?>
                            </span>
                        </td>
                        <td><?= e($d['officer_note'] ?: '-') ?></td>
                        <td><?= e($d['member_username']??'-') ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'layout/footer.php'; ?>