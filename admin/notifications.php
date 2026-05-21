<?php
$page_title='Notifikasi Donor';
include 'layout/header.php';
$msg='';
if(isset($_POST['create_notification'])){
    $donor_id=(int)$_POST['donor_id']; $title=trim($_POST['title']); $message=trim($_POST['message']); $channel=$_POST['channel']; $date=$_POST['scheduled_date'];
    $stmt=mysqli_prepare($conn,"INSERT INTO notifications (donor_id,title,message,channel,scheduled_date) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,'issss',$donor_id,$title,$message,$channel,$date);
    $msg=mysqli_stmt_execute($stmt)?alert('success','Notifikasi berhasil dibuat.'):alert('danger','Notifikasi gagal dibuat.');
}
if(isset($_GET['sent'])){
    $id=(int)$_GET['sent']; mysqli_query($conn,"UPDATE notifications SET sent_status='Sudah Dikirim' WHERE id=$id"); $msg=alert('success','Status notifikasi diperbarui menjadi sudah dikirim.');
}
if(isset($_POST['generate_reminders'])){
    $eligible=mysqli_query($conn,"SELECT * FROM donors WHERE status='Layak' AND (last_donation_date IS NULL OR last_donation_date <= DATE_SUB(CURDATE(), INTERVAL 90 DAY))");
    $count=0;
    while($d=mysqli_fetch_assoc($eligible)){
        $title='Pengingat Donor Darah';
        $message='Halo '.$d['full_name'].', berdasarkan data SIDARA Anda sudah dapat melakukan donor darah kembali. Silakan hubungi petugas untuk jadwal donor terdekat.';
        $date=date('Y-m-d'); $channel='WhatsApp'; $donor_id=(int)$d['id'];
        $stmt=mysqli_prepare($conn,"INSERT INTO notifications (donor_id,title,message,channel,scheduled_date) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,'issss',$donor_id,$title,$message,$channel,$date);
        if(mysqli_stmt_execute($stmt)) $count++;
    }
    $msg=alert('success',$count.' pengingat donor berhasil dibuat.');
}
$donors=mysqli_query($conn,"SELECT id,full_name,phone FROM donors ORDER BY full_name");
$list=mysqli_query($conn,"SELECT n.*, d.full_name, d.phone, d.email FROM notifications n JOIN donors d ON d.id=n.donor_id ORDER BY n.created_at DESC");
?>
<?= $msg ?>
<div class="toolbar"><h2>Notifikasi Donor</h2><form method="post"><button class="btn btn-warning" name="generate_reminders" value="1">Buat Pengingat Otomatis</button></form></div>
<div class="card"><h3>Buat Notifikasi Manual</h3><form method="post" class="form-grid">
    <input type="hidden" name="create_notification" value="1">
    <div class="form-group"><label>Donor</label><select name="donor_id"><?php while($d=mysqli_fetch_assoc($donors)): ?><option value="<?= e($d['id']) ?>"><?= e($d['full_name']) ?> - <?= e($d['phone']) ?></option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Media</label><select name="channel"><option>Email</option><option>WhatsApp</option><option>Telepon</option></select></div>
    <div class="form-group"><label>Judul</label><input class="input" name="title" value="Pengingat Donor Darah" required></div>
    <div class="form-group"><label>Tanggal Jadwal</label><input class="input" type="date" name="scheduled_date" value="<?= date('Y-m-d') ?>" required></div>
    <div class="form-group full"><label>Pesan</label><textarea name="message" required>Halo, berdasarkan data SIDARA Anda sudah dapat melakukan donor darah kembali. Silakan hubungi petugas untuk jadwal donor terdekat.</textarea></div>
    <div class="form-group full"><button class="btn" type="submit">Simpan Notifikasi</button></div>
</form></div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Tanggal</th><th>Donor</th><th>Media</th><th>Pesan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php while($n=mysqli_fetch_assoc($list)): ?><tr><td><?= e(date('d/m/Y',strtotime($n['scheduled_date']))) ?></td><td><?= e($n['full_name']) ?><br><small><?= e($n['phone']) ?> | <?= e($n['email']) ?></small></td><td><?= e($n['channel']) ?></td><td><strong><?= e($n['title']) ?></strong><br><?= e($n['message']) ?></td><td><?= e($n['sent_status']) ?></td><td><?php if($n['sent_status']==='Belum Dikirim'): ?><a class="btn small btn-success" href="?sent=<?= e($n['id']) ?>">Tandai Terkirim</a><?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php include 'layout/footer.php'; ?>
