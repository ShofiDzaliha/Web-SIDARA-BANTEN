<?php
$page_title='Validasi Kelayakan Donor';
include 'layout/header.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $donor_id=$_POST['donor_id']? (int)$_POST['donor_id'] : null; $full=trim($_POST['full_name']); $age=(int)$_POST['age']; $weight=(float)$_POST['weight']; $bp=trim($_POST['blood_pressure']); $hb=(float)$_POST['hemoglobin']; $ill=trim($_POST['illness_history']); $last=$_POST['last_donation_date'] ?: null; [$result,$note]=eligibility_result($age,$weight,$last,$ill);
    $stmt=mysqli_prepare($conn,"INSERT INTO eligibility_screenings (donor_id,full_name,age,weight,blood_pressure,hemoglobin,illness_history,last_donation_date,result,notes) VALUES (?,?,?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,'isidssssss',$donor_id,$full,$age,$weight,$bp,$hb,$ill,$last,$result,$note);
    if(mysqli_stmt_execute($stmt)){ if($donor_id) mysqli_query($conn,"UPDATE donors SET status='$result' WHERE id=$donor_id"); $msg=alert('success','Screening tersimpan. Hasil: '.$result.'. '.$note); }
}
$donors=mysqli_query($conn,"SELECT id,full_name FROM donors ORDER BY full_name");
$list=mysqli_query($conn,"SELECT * FROM eligibility_screenings ORDER BY created_at DESC LIMIT 50");
?>
<?= $msg ?>
<div class="grid grid-2">
<div class="card"><h3>Form Screening Donor</h3><form method="post" class="form-grid">
    <div class="form-group full"><label>Hubungkan dengan donor terdaftar</label><select name="donor_id"><option value="">Tidak terhubung</option><?php while($d=mysqli_fetch_assoc($donors)): ?><option value="<?= e($d['id']) ?>"><?= e($d['full_name']) ?></option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Nama</label><input class="input" name="full_name" required></div>
    <div class="form-group"><label>Usia</label><input class="input" type="number" name="age" required></div>
    <div class="form-group"><label>Berat Badan</label><input class="input" type="number" step="0.1" name="weight" required></div>
    <div class="form-group"><label>Tekanan Darah</label><input class="input" name="blood_pressure" placeholder="120/80"></div>
    <div class="form-group"><label>Hemoglobin</label><input class="input" type="number" step="0.1" name="hemoglobin"></div>
    <div class="form-group"><label>Donor Terakhir</label><input class="input" type="date" name="last_donation_date"></div>
    <div class="form-group full"><label>Riwayat Penyakit/Keluhan</label><textarea name="illness_history" placeholder="Isi 'Tidak ada' jika sehat."></textarea></div>
    <div class="form-group full"><button class="btn" type="submit">Proses Validasi</button></div>
</form></div>
<div class="card"><h3>Aturan Validasi Sistem</h3><p>Sistem menentukan hasil awal berdasarkan usia 17–65 tahun, berat badan minimal 45 kg, jarak donor minimal 90 hari, dan catatan kesehatan. Hasil sistem bukan pengganti pemeriksaan medis.</p></div>
</div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Tanggal</th><th>Nama</th><th>Usia</th><th>Berat</th><th>Hasil</th><th>Catatan</th></tr></thead><tbody><?php while($s=mysqli_fetch_assoc($list)): ?><tr><td><?= e(date('d/m/Y',strtotime($s['created_at']))) ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['age']) ?></td><td><?= e($s['weight']) ?> kg</td><td><?= e($s['result']) ?></td><td><?= e($s['notes']) ?></td></tr><?php endwhile; ?></tbody></table></div>
<?php include 'layout/footer.php'; ?>
