<?php
$page_title='Stok Darah';
include 'layout/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $region=trim($_POST['region']); $bg=(int)$_POST['blood_group_id']; $type=$_POST['type']; $qty=(int)$_POST['quantity']; $source=trim($_POST['source']); $notes=trim($_POST['notes']);
    if(!is_valid_banten_region($region)){
        $msg=alert('danger','Wilayah harus kota/kabupaten di Provinsi Banten.');
    } elseif($qty>0){
        if($type==='Masuk') mysqli_query($conn,"UPDATE blood_stock SET quantity=quantity+$qty WHERE blood_group_id=$bg AND region='".mysqli_real_escape_string($conn,$region)."'");
        else mysqli_query($conn,"UPDATE blood_stock SET quantity=GREATEST(quantity-$qty,0) WHERE blood_group_id=$bg AND region='".mysqli_real_escape_string($conn,$region)."'");
        $ref=generate_code('STK');
        $stmt=mysqli_prepare($conn,"INSERT INTO stock_transactions (region,blood_group_id,type,quantity,source,reference_code,notes,created_by) VALUES (?,?,?,?,?,?,?,?)");
        $uid=(int)$user['id'];
        mysqli_stmt_bind_param($stmt,'sisisssi',$region,$bg,$type,$qty,$source,$ref,$notes,$uid);
        mysqli_stmt_execute($stmt);
        $msg=alert('success','Transaksi stok berhasil disimpan.');
    }
}
$filterRegion=$_GET['wilayah']??'';
$filterBg=(int)($_GET['golongan']??0);
$where=[];
if($filterRegion!=='') $where[]="bs.region='".mysqli_real_escape_string($conn,$filterRegion)."'";
if($filterBg>0) $where[]="bs.blood_group_id=$filterBg";
$whereSql=$where?' WHERE '.implode(' AND ',$where):'';
$groups=mysqli_query($conn,"SELECT * FROM blood_groups ORDER BY id");
$stocks=mysqli_query($conn,"SELECT bs.*, bg.group_name FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id $whereSql ORDER BY bs.region,bg.id");
$trs=mysqli_query($conn,"SELECT st.*, bg.group_name, u.name FROM stock_transactions st JOIN blood_groups bg ON bg.id=st.blood_group_id LEFT JOIN users u ON u.id=st.created_by ORDER BY st.created_at DESC LIMIT 40");
?>
<?= $msg ?>
<div class="grid grid-2">
    <div class="card"><h3>Update Stok Darah</h3>
        <form method="post" class="form-grid">
            <div class="form-group"><label>Wilayah</label><select name="region" required><option value="">Pilih wilayah Banten</option><?= region_options() ?></select></div>
            <div class="form-group"><label>Golongan Darah</label><select name="blood_group_id"><?php while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>"><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Jenis Transaksi</label><select name="type"><option>Masuk</option><option>Keluar</option></select></div>
            <div class="form-group"><label>Jumlah Kantong</label><input class="input" type="number" min="1" name="quantity" required></div>
            <div class="form-group"><label>Sumber/Kebutuhan</label><input class="input" name="source" placeholder="Donasi, permintaan RS, stok opname" required></div>
            <div class="form-group full"><label>Catatan</label><textarea name="notes"></textarea></div>
            <div class="form-group full"><button class="btn" type="submit">Simpan Transaksi</button></div>
        </form>
    </div>
    <div class="card"><h3>Filter Status Ketersediaan</h3>
        <form method="get" class="form-grid">
            <div class="form-group full"><label>Wilayah</label><select name="wilayah"><option value="">Semua wilayah</option><?= region_options($filterRegion) ?></select></div>
            <div class="form-group full"><label>Golongan Darah</label><select name="golongan"><option value="0">Semua golongan</option><?php mysqli_data_seek($groups,0); while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>" <?= $filterBg===$g['id']?'selected':'' ?>><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group full"><button class="btn btn-secondary" type="submit">Tampilkan Stok</button></div>
        </form>
    </div>
</div>
<div class="grid grid-4" style="margin-top:20px">
<?php while($s=mysqli_fetch_assoc($stocks)): [$label,$class]=stock_status($s['quantity'],$s['minimum_stock']); ?>
    <div class="card stock-card"><div class="stock-top"><span class="stock-group"><?= e($s['group_name']) ?></span><span class="badge badge-<?= e($class) ?>"><?= e($label) ?></span></div><p><strong><?= e($s['quantity']) ?></strong> kantong</p><p class="muted"><?= e($s['region']) ?><br>Minimum: <?= e($s['minimum_stock']) ?></p></div>
<?php endwhile; ?>
</div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Tanggal</th><th>Wilayah</th><th>Gol.</th><th>Jenis</th><th>Jumlah</th><th>Sumber</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
<?php while($t=mysqli_fetch_assoc($trs)): ?><tr><td><?= e(date('d/m/Y H:i',strtotime($t['created_at']))) ?></td><td><?= e($t['region']) ?></td><td><?= e($t['group_name']) ?></td><td><?= e($t['type']) ?></td><td><?= e($t['quantity']) ?></td><td><?= e($t['source']) ?></td><td><?= e($t['name']??'-') ?></td><td><?= e($t['notes']) ?></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php include 'layout/footer.php'; ?>
