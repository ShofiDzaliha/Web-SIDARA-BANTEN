<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_login();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=laporan_donor_sidara_banten.csv');
$output=fopen('php://output','w');
fputcsv($output,['Kode Donor','Tanggal Pendaftaran','Tenggat','Nama','NIK','Gender','Tanggal Lahir','HP','Email','Wilayah','Golongan Darah','Berat','Donor Terakhir','Status']);
$q=mysqli_query($conn,"SELECT d.*, bg.group_name FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id ORDER BY d.created_at DESC");
while($r=mysqli_fetch_assoc($q)){
    fputcsv($output,[$r['donor_code'],$r['created_at'],$r['registration_deadline'],$r['full_name'],$r['nik'],$r['gender'],$r['birth_date'],$r['phone'],$r['email'],$r['city'],$r['group_name'],$r['weight'],$r['last_donation_date'],$r['status']]);
}
fclose($output);
?>
