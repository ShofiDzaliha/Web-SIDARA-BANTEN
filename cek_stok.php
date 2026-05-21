<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title = 'Cek Stok Darah';
$filterGol = $_GET['golongan'] ?? '';
$filterRegion = $_GET['wilayah'] ?? '';
$where = [];
if ($filterGol !== '') $where[] = "bg.group_name = '" . mysqli_real_escape_string($conn, $filterGol) . "'";
if ($filterRegion !== '') $where[] = "bs.region = '" . mysqli_real_escape_string($conn, $filterRegion) . "'";
$sql = "SELECT bg.group_name, bs.region, bs.quantity, bs.minimum_stock, bs.updated_at FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY bs.region, bg.id";
$stocks = mysqli_query($conn, $sql);
$groups = mysqli_query($conn, "SELECT group_name FROM blood_groups ORDER BY id");
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Cek Ketersediaan Darah SIDARA BANTEN</h1>
    <p class="section-subtitle">Stok darah ditampilkan berdasarkan wilayah kota/kabupaten di Provinsi Banten, bukan digabung menjadi satu.</p>
    <form method="get" class="card toolbar">
        <div class="filter-row">
            <select name="wilayah">
                <option value="">Semua wilayah Banten</option>
                <?= region_options($filterRegion) ?>
            </select>
            <select name="golongan">
                <option value="">Semua golongan darah</option>
                <?php while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['group_name']) ?>" <?= $filterGol===$g['group_name']?'selected':'' ?>><?= e($g['group_name']) ?></option><?php endwhile; ?>
            </select>
            <button class="btn" type="submit">Cari Stok</button>
        </div>
        <a class="btn btn-light" href="permintaan_darah.php">Ajukan Permintaan</a>
    </form>
    <div class="grid grid-4">
        <?php while($s=mysqli_fetch_assoc($stocks)): [$label,$class]=stock_status($s['quantity'],$s['minimum_stock']); ?>
        <div class="card stock-card">
            <div class="stock-top"><span class="stock-group"><?= e($s['group_name']) ?></span><span class="badge badge-<?= e($class) ?>"><?= e($label) ?></span></div>
            <p><strong><?= e($s['quantity']) ?></strong> kantong darah</p>
            <p class="muted">Wilayah: <?= e($s['region']) ?><br>Batas minimum: <?= e($s['minimum_stock']) ?> kantong<br>Diperbarui: <?= e(date('d/m/Y H:i', strtotime($s['updated_at']))) ?></p>
        </div>
        <?php endwhile; ?>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
