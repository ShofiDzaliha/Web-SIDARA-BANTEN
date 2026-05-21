<?php
$page_title='Dashboard';
include 'layout/header.php';
$totalDonor=get_count($conn,'donors');
$totalStock=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(quantity),0) AS total FROM blood_stock"))['total'];
$totalReq=get_count($conn,'blood_requests');
$totalLow=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM blood_stock WHERE quantity < minimum_stock"));
$stocks=mysqli_query($conn,"SELECT bg.group_name, SUM(bs.quantity) AS quantity, MIN(bs.minimum_stock) AS minimum_stock FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id GROUP BY bg.id, bg.group_name ORDER BY bg.id");
$requests=mysqli_query($conn,"SELECT br.*, bg.group_name FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id ORDER BY br.created_at DESC LIMIT 6");
?>
<div class="dashboard-cards">
    <div class="metric"><span>Total Donor</span><strong><?= e($totalDonor) ?></strong></div>
    <div class="metric"><span>Total Stok Banten</span><strong><?= e($totalStock) ?></strong></div>
    <div class="metric"><span>Permintaan</span><strong><?= e($totalReq) ?></strong></div>
    <div class="metric"><span>Stok Menipis</span><strong><?= e($totalLow) ?></strong></div>
</div>
<div class="grid grid-2">
    <div class="card">
        <h3>Grafik Ringkasan Stok Darah</h3>
        <p class="muted">Ringkasan seluruh wilayah Banten. Detail per kota/kabupaten ada di menu Stok Darah.</p>
        <div class="chart-list">
            <?php while($s=mysqli_fetch_assoc($stocks)): $w=min(100,round(($s['quantity']/max(1,80))*100)); ?>
            <div class="chart-row"><strong><?= e($s['group_name']) ?></strong><div class="bar-bg"><div class="bar-fill" style="width:<?= $w ?>%"></div></div><span><?= e($s['quantity']) ?> kntg</span></div>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="card">
        <h3>Permintaan Terbaru</h3>
        <div class="table-wrap" style="box-shadow:none;border-radius:14px">
            <table><thead><tr><th>Kode</th><th>Wilayah</th><th>Gol.</th><th>Urgensi</th><th>Status</th></tr></thead><tbody>
            <?php while($r=mysqli_fetch_assoc($requests)): ?>
                <tr><td><?= e($r['request_code']) ?></td><td><?= e($r['region']) ?></td><td><?= e($r['group_name']) ?></td><td><?= e($r['urgency']) ?></td><td><span class="status-label <?= request_status_class($r['status']) ?>"><?= e($r['status']) ?></span></td></tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
</div>
<?php include 'layout/footer.php'; ?>
