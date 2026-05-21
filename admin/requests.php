<?php
$page_title='Permintaan Darah';
include 'layout/header.php';
$msg='';
$statusOptions = ['Menunggu','Diproses','Selesai','Ditolak'];

if(isset($_POST['update_status'])){
    $id=(int)$_POST['id'];
    $status=$_POST['status'];
    $officerNote=trim($_POST['officer_note'] ?? '');
    if(!in_array($status, $statusOptions, true)){
        $msg=alert('danger','Status tidak valid.');
    } else {
        $req=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM blood_requests WHERE id=$id"));
        if($req){
            $old=$req['status'];
            $bg=(int)$req['blood_group_id'];
            $qty=(int)$req['quantity'];
            $region=mysqli_real_escape_string($conn,$req['region']);
            $uid=(int)$user['id'];
            $safeNote=mysqli_real_escape_string($conn,$officerNote);
            if($status==='Selesai' && $old!=='Selesai'){
                $stock=mysqli_fetch_assoc(mysqli_query($conn,"SELECT quantity FROM blood_stock WHERE blood_group_id=$bg AND region='$region'"));
                if(!$stock || (int)$stock['quantity'] < $qty){
                    $msg=alert('danger','Stok wilayah tersebut tidak cukup untuk menyelesaikan permintaan.');
                } else {
                    mysqli_query($conn,"UPDATE blood_stock SET quantity=quantity-$qty WHERE blood_group_id=$bg AND region='$region'");
                    $ref=mysqli_real_escape_string($conn,$req['request_code']);
                    mysqli_query($conn,"INSERT INTO stock_transactions (region,blood_group_id,type,quantity,source,reference_code,notes,created_by) VALUES ('$region',$bg,'Keluar',$qty,'Permintaan Darah','$ref','Stok keluar otomatis karena permintaan selesai',$uid)");
                    mysqli_query($conn,"UPDATE blood_requests SET status='Selesai', officer_note='$safeNote', handled_by=$uid WHERE id=$id");
                    $msg=alert('success','Status permintaan diubah menjadi Selesai dan stok wilayah terkait sudah dikurangi.');
                }
            } else {
                $safeStatus=mysqli_real_escape_string($conn,$status);
                mysqli_query($conn,"UPDATE blood_requests SET status='$safeStatus', officer_note='$safeNote', handled_by=$uid WHERE id=$id");
                $msg=alert('success','Status dan keterangan permintaan berhasil diperbarui.');
            }
        }
    }
}
$filterStatus=$_GET['status']??'';
$filterRegion=$_GET['wilayah']??'';
$where='1=1';
if($filterStatus!=='' && in_array($filterStatus,$statusOptions,true)) $where.=" AND br.status='".mysqli_real_escape_string($conn,$filterStatus)."'";
if($filterRegion!=='') $where.=" AND br.region='".mysqli_real_escape_string($conn,$filterRegion)."'";
if(!empty($_GET['q'])){ $q=mysqli_real_escape_string($conn,$_GET['q']); $where.=" AND (br.request_code LIKE '%$q%' OR br.requester_name LIKE '%$q%' OR br.patient_name LIKE '%$q%' OR br.hospital_name LIKE '%$q%' OR br.phone LIKE '%$q%')"; }
$requests=mysqli_query($conn,"SELECT br.*, bg.group_name, u.name AS handler FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id LEFT JOIN users u ON u.id=br.handled_by WHERE $where ORDER BY br.created_at DESC");
?>
<?= $msg ?>
<div class="toolbar"><h2>Permintaan Darah</h2><form method="get" class="filter-row"><input class="input" name="q" placeholder="Cari kode, pemohon, pasien, RS" value="<?= e($_GET['q']??'') ?>"><select name="wilayah"><option value="">Semua wilayah</option><?= region_options($filterRegion) ?></select><select name="status"><option value="">Semua status</option><?php foreach($statusOptions as $s): ?><option value="<?= e($s) ?>" <?= $filterStatus===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Filter</button></form></div>
<div class="table-wrap">
<table>
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pemohon/Pasien</th><th>RS/Klinik</th><th>Wilayah</th><th>Gol.</th><th>Jumlah</th><th>Urgensi</th><th>Status</th><th>Keterangan Petugas</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r=mysqli_fetch_assoc($requests)): ?>
        <tr>
            <td><?= e($r['request_code']) ?></td>
            <td><?= e(date('d/m/Y H:i',strtotime($r['created_at']))) ?></td>
            <td><strong><?= e($r['requester_name']) ?></strong><br><small>Pasien: <?= e($r['patient_name']) ?><br><?= e($r['phone']) ?></small></td>
            <td><?= e($r['hospital_name']) ?></td>
            <td><?= e($r['region']) ?></td>
            <td><?= e($r['group_name']) ?></td>
            <td><?= e($r['quantity']) ?></td>
            <td><span class="badge <?= $r['urgency']==='Darurat'?'badge-danger':($r['urgency']==='Mendesak'?'badge-warning':'badge-info') ?>"><?= e($r['urgency']) ?></span></td>
            <td><span class="status-label <?= request_status_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
            <td class="officer-note"><?= e($r['officer_note'] ?: '-') ?></td>
            <td>
                <?php if($r['status']==='Selesai'): ?>
                    <span class="final-action final-success" title="Permintaan sudah selesai">✓ Selesai</span>
                <?php elseif($r['status']==='Ditolak'): ?>
                    <span class="final-action final-danger" title="Permintaan ditolak">× Ditolak</span>
                <?php else: ?>
                    <form method="post" class="filter-row action-form">
                        <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                        <select name="status">
                            <?php foreach($statusOptions as $s): ?>
                                <option value="<?= e($s) ?>" <?= $r['status']===$s?'selected':'' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <textarea name="officer_note" placeholder="Keterangan untuk user"><?= e($r['officer_note']) ?></textarea>
                        <button class="btn small" name="update_status" value="1">Update</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php include 'layout/footer.php'; ?>
