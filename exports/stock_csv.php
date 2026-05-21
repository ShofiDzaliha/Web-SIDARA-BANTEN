<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_login();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_stok_sidara_banten.csv');
$output=fopen('php://output','w');
fputcsv($output,['Wilayah','Golongan Darah','Jumlah Stok','Batas Minimum','Status','Diperbarui']);
$q=mysqli_query($conn,"SELECT bs.region, bg.group_name, bs.quantity, bs.minimum_stock, bs.updated_at FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id ORDER BY bs.region,bg.id");
while($r=mysqli_fetch_assoc($q)){
    [$label,$class]=stock_status($r['quantity'],$r['minimum_stock']);
    fputcsv($output,[$r['region'],$r['group_name'],$r['quantity'],$r['minimum_stock'],$label,$r['updated_at']]);
}
fclose($output);
?>
