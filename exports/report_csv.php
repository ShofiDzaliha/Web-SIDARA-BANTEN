<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_login();
$type=$_GET['type']??'stok';
$filename='laporan_sidara_banten.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename='.$filename);
$output=fopen('php://output','w');
if($type==='stok'){
    $where='1=1'; $region=$_GET['stock_wilayah']??''; if($region!=='') $where.=" AND bs.region='".mysqli_real_escape_string($conn,$region)."'";
    fputcsv($output,['Wilayah','Golongan Darah','Jumlah Stok','Batas Minimum','Status','Diperbarui']);
    $q=mysqli_query($conn,"SELECT bs.region, bg.group_name, bs.quantity, bs.minimum_stock, bs.updated_at FROM blood_stock bs JOIN blood_groups bg ON bg.id=bs.blood_group_id WHERE $where ORDER BY bs.region,bg.id");
    while($r=mysqli_fetch_assoc($q)){[$label,$class]=stock_status($r['quantity'],$r['minimum_stock']);fputcsv($output,[$r['region'],$r['group_name'],$r['quantity'],$r['minimum_stock'],$label,$r['updated_at']]);}
}elseif($type==='permintaan'){
    $region=$_GET['req_wilayah']??''; $period=$_GET['req_periode']??'bulan'; $from=$_GET['req_dari']??default_date_from($period); $to=$_GET['req_sampai']??default_date_to($period);
    $where=report_date_condition('br.created_at',$from,$to); if($region!=='') $where.=" AND br.region='".mysqli_real_escape_string($conn,$region)."'";
    fputcsv($output,['Kode','Tanggal','Pemohon','Pasien','RS/Klinik','HP','Wilayah','Golongan','Jumlah','Urgensi','Status','Petugas','Keterangan Pemohon','Keterangan Petugas']);
    $q=mysqli_query($conn,"SELECT br.*, bg.group_name, u.name AS handler FROM blood_requests br JOIN blood_groups bg ON bg.id=br.blood_group_id LEFT JOIN users u ON u.id=br.handled_by WHERE $where ORDER BY br.created_at DESC");
    while($r=mysqli_fetch_assoc($q)){fputcsv($output,[$r['request_code'],$r['created_at'],$r['requester_name'],$r['patient_name'],$r['hospital_name'],$r['phone'],$r['region'],$r['group_name'],$r['quantity'],$r['urgency'],$r['status'],$r['handler']??'-',$r['notes'],$r['officer_note']]);}
}elseif($type==='pendonor'){
    $region=$_GET['donor_wilayah']??''; $period=$_GET['donor_periode']??'bulan'; $from=$_GET['donor_dari']??default_date_from($period); $to=$_GET['donor_sampai']??default_date_to($period);
    $where=report_date_condition('d.created_at',$from,$to); if($region!=='') $where.=" AND d.city='".mysqli_real_escape_string($conn,$region)."'";
    fputcsv($output,['Kode Donor','Tanggal Pendaftaran','Tenggat','Nama','NIK','Gender','Tanggal Lahir','HP','Email','Wilayah','Golongan Darah','Berat','Donor Terakhir','Screening','Status Proses','Keterangan Petugas','Akun User']);
    $q=mysqli_query($conn,"SELECT d.*, bg.group_name, mu.username AS member_username FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id LEFT JOIN member_users mu ON mu.id=d.member_user_id WHERE $where ORDER BY d.created_at DESC");
    while($r=mysqli_fetch_assoc($q)){fputcsv($output,[$r['donor_code'],$r['created_at'],$r['registration_deadline'],$r['full_name'],$r['nik'],$r['gender'],$r['birth_date'],$r['phone'],$r['email'],$r['city'],$r['group_name'],$r['weight'],$r['last_donation_date'],$r['status'],$r['process_status']??'Menunggu',$r['officer_note'],$r['member_username']??'-']);}
}
fclose($output);
?>
