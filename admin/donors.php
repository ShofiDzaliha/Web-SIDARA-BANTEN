<?php
$page_title='Data Donor';
include 'layout/header.php';
$msg='';
$processOptions = ['Menunggu','Diproses','Selesai','Ditolak'];
if(isset($_GET['delete']) && $user['role']==='admin'){
    $id=(int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM donors WHERE id=$id");
    $msg=alert('success','Data donor berhasil dihapus.');
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_donor'])){
    $id=(int)($_POST['id'] ?? 0); $full_name=trim($_POST['full_name']); $nik=trim($_POST['nik']); $gender=$_POST['gender']; $birth_date=$_POST['birth_date']; $phone=trim($_POST['phone']); $email=trim($_POST['email']); $address=trim($_POST['address']); $city=trim($_POST['city']); $blood_group_id=(int)$_POST['blood_group_id']; $weight=(float)$_POST['weight']; $last=$_POST['last_donation_date'] ?: null; $health=trim($_POST['health_notes']); $process_status=$_POST['process_status'] ?? 'Menunggu'; $officer_note=trim($_POST['officer_note'] ?? '');
    if(!is_valid_banten_region($city)){
        $msg=alert('danger','Wilayah harus kota/kabupaten di Provinsi Banten.');
    } elseif(!in_array($process_status, $processOptions, true)) {
        $msg=alert('danger','Status proses tidak valid.');
    } else {
        $age=(new DateTime($birth_date))->diff(new DateTime())->y; [$status,$note]=eligibility_result($age,$weight,$last,$health);
        if($id>0){
            $stmt=mysqli_prepare($conn,"UPDATE donors SET full_name=?, nik=?, gender=?, birth_date=?, phone=?, email=?, address=?, city=?, blood_group_id=?, weight=?, last_donation_date=?, health_notes=?, status=?, process_status=?, officer_note=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,'ssssssssidsssssi',$full_name,$nik,$gender,$birth_date,$phone,$email,$address,$city,$blood_group_id,$weight,$last,$health,$status,$process_status,$officer_note,$id);
        } else {
            $code=generate_code('DNR'); $deadline=date('Y-m-d H:i:s', strtotime('+7 days'));
            $stmt=mysqli_prepare($conn,"INSERT INTO donors (donor_code,full_name,nik,gender,birth_date,phone,email,address,city,blood_group_id,weight,last_donation_date,health_notes,status,process_status,officer_note,created_by,registration_deadline) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $uid = (int)$user['id'];
            mysqli_stmt_bind_param($stmt,'sssssssssidsssssis',$code,$full_name,$nik,$gender,$birth_date,$phone,$email,$address,$city,$blood_group_id,$weight,$last,$health,$status,$process_status,$officer_note,$uid,$deadline);
        }
        $msg=mysqli_stmt_execute($stmt)?alert('success','Data donor tersimpan. Status screening: '.$status):alert('danger','Data donor gagal disimpan.');
    }
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_history'])){
    $donor_id=(int)$_POST['donor_id']; $date=$_POST['donation_date']; $bg=(int)$_POST['blood_group_id']; $qty=(int)$_POST['quantity']; $location=trim($_POST['location']); $notes=trim($_POST['notes']);
    $donor=mysqli_fetch_assoc(mysqli_query($conn,"SELECT city FROM donors WHERE id=$donor_id"));
    $region=$donor['city'] ?? '';
    $stmt=mysqli_prepare($conn,"INSERT INTO donation_history (donor_id,donation_date,region,blood_group_id,quantity,location,officer_id,notes) VALUES (?,?,?,?,?,?,?,?)");
    $uid = (int)$user['id'];
    mysqli_stmt_bind_param($stmt,'issiisis',$donor_id,$date,$region,$bg,$qty,$location,$uid,$notes);
    if(mysqli_stmt_execute($stmt)){
        $safeRegion=mysqli_real_escape_string($conn,$region);
        mysqli_query($conn,"UPDATE blood_stock SET quantity=quantity+$qty WHERE blood_group_id=$bg AND region='$safeRegion'");
        $uid=(int)$user['id']; $ref='DNR-'.$donor_id;
        $st=mysqli_prepare($conn,"INSERT INTO stock_transactions (region,blood_group_id,type,quantity,source,reference_code,notes,created_by) VALUES (?,?, 'Masuk', ?, 'Donasi Darah', ?, 'Riwayat donor otomatis', ?)");
        mysqli_stmt_bind_param($st,'siisi',$region,$bg,$qty,$ref,$uid);
        mysqli_stmt_execute($st);
        $safeDate=mysqli_real_escape_string($conn,$date);
        mysqli_query($conn,"UPDATE donors SET last_donation_date='$safeDate', process_status='Selesai', officer_note='Donor darah sudah selesai diproses oleh petugas.' WHERE id=$donor_id");
        $msg=alert('success','Riwayat donor ditambahkan, status proses menjadi Selesai, dan stok darah wilayah donor bertambah.');
    }
}
$edit=null;
if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM donors WHERE id=$id")); }
$groups=mysqli_query($conn,"SELECT * FROM blood_groups ORDER BY id");
$where='1=1';
if(!empty($_GET['q'])){ $q=mysqli_real_escape_string($conn,$_GET['q']); $where="(d.full_name LIKE '%$q%' OR d.phone LIKE '%$q%' OR d.city LIKE '%$q%' OR bg.group_name LIKE '%$q%' OR d.donor_code LIKE '%$q%')"; }
if(!empty($_GET['wilayah'])){ $w=mysqli_real_escape_string($conn,$_GET['wilayah']); $where.=" AND d.city='$w'"; }
if(!empty($_GET['process_status'])){ $ps=mysqli_real_escape_string($conn,$_GET['process_status']); $where.=" AND d.process_status='$ps'"; }
$donors=mysqli_query($conn,"SELECT d.*, bg.group_name FROM donors d JOIN blood_groups bg ON bg.id=d.blood_group_id WHERE $where ORDER BY d.created_at DESC");
?>
<?= $msg ?>
<div class="toolbar"><h2>Data Donor</h2><form method="get" class="filter-row"><input class="input" name="q" placeholder="Cari nama, wilayah, HP, golongan" value="<?= e($_GET['q']??'') ?>"><select name="wilayah"><option value="">Semua wilayah</option><?= region_options($_GET['wilayah']??'') ?></select><select name="process_status"><option value="">Semua status proses</option><?php foreach($processOptions as $s): ?><option value="<?= e($s) ?>" <?= ($_GET['process_status']??'')===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Cari</button></form></div>
<div class="grid grid-2">
    <div class="card">
        <h3><?= $edit?'Edit Donor':'Tambah Donor' ?></h3>
        <form method="post" class="form-grid">
            <input type="hidden" name="save_donor" value="1"><input type="hidden" name="id" value="<?= e($edit['id']??0) ?>">
            <div class="form-group"><label>Nama</label><input class="input" name="full_name" required value="<?= e($edit['full_name']??'') ?>"></div>
            <div class="form-group"><label>NIK</label><input class="input" name="nik" value="<?= e($edit['nik']??'') ?>"></div>
            <div class="form-group"><label>Gender</label><select name="gender"><option <?= (($edit['gender']??'')==='Laki-laki')?'selected':'' ?>>Laki-laki</option><option <?= (($edit['gender']??'')==='Perempuan')?'selected':'' ?>>Perempuan</option></select></div>
            <div class="form-group"><label>Tgl Lahir</label><input class="input" type="date" name="birth_date" required value="<?= e($edit['birth_date']??'') ?>"></div>
            <div class="form-group"><label>HP</label><input class="input" name="phone" required value="<?= e($edit['phone']??'') ?>"></div>
            <div class="form-group"><label>Email</label><input class="input" name="email" value="<?= e($edit['email']??'') ?>"></div>
            <div class="form-group"><label>Kota/Kabupaten</label><select name="city"><option value="">Pilih wilayah</option><?= region_options($edit['city']??'') ?></select></div>
            <div class="form-group"><label>Golongan</label><select name="blood_group_id"><?php mysqli_data_seek($groups,0); while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>" <?= (($edit['blood_group_id']??'')==$g['id'])?'selected':'' ?>><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Berat</label><input class="input" type="number" step="0.1" name="weight" value="<?= e($edit['weight']??'') ?>"></div>
            <div class="form-group"><label>Donor Terakhir</label><input class="input" type="date" name="last_donation_date" value="<?= e($edit['last_donation_date']??'') ?>"></div>
            <div class="form-group"><label>Status Proses</label><select name="process_status"><?php foreach($processOptions as $s): ?><option value="<?= e($s) ?>" <?= (($edit['process_status']??'Menunggu')===$s)?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
            <div class="form-group full"><label>Alamat</label><textarea name="address"><?= e($edit['address']??'') ?></textarea></div>
            <div class="form-group full"><label>Catatan Kesehatan</label><textarea name="health_notes"><?= e($edit['health_notes']??'') ?></textarea></div>
            <div class="form-group full"><label>Keterangan Petugas untuk User</label><textarea name="officer_note" placeholder="Contoh: Silakan datang ke UDD terdekat membawa kartu pendaftaran."><?= e($edit['officer_note']??'') ?></textarea></div>
            <div class="form-group full"><button class="btn" type="submit">Simpan Donor</button></div>
        </form>
    </div>
    <div class="card">
        <h3>Tambah Riwayat Donor</h3>
        <form method="post" class="form-grid"><input type="hidden" name="add_history" value="1">
            <div class="form-group full"><label>Donor</label><select name="donor_id"><?php $ds=mysqli_query($conn,"SELECT id,full_name,city FROM donors ORDER BY full_name"); while($d=mysqli_fetch_assoc($ds)): ?><option value="<?= e($d['id']) ?>"><?= e($d['full_name']) ?> - <?= e($d['city']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Tanggal Donor</label><input class="input" type="date" name="donation_date" value="<?= date('Y-m-d') ?>" required></div>
            <div class="form-group"><label>Golongan</label><select name="blood_group_id"><?php mysqli_data_seek($groups,0); while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>"><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Jumlah Kantong</label><input class="input" type="number" name="quantity" value="1" min="1"></div>
            <div class="form-group"><label>Lokasi</label><input class="input" name="location" value="Unit Donor Darah Wilayah Banten"></div>
            <div class="form-group full"><label>Catatan</label><textarea name="notes"></textarea></div>
            <div class="form-group full"><button class="btn btn-success" type="submit">Tambah Riwayat</button></div>
        </form>
    </div>
</div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Kode</th><th>Nama</th><th>Gol.</th><th>HP</th><th>Wilayah</th><th>Screening</th><th>Status Proses</th><th>Keterangan Petugas</th><th>Donor Terakhir</th><th>Tgl Pendaftaran</th><th>Tenggat</th><th>Aksi</th></tr></thead><tbody>
<?php while($d=mysqli_fetch_assoc($donors)): $ps=$d['process_status']??'Menunggu'; ?>
<tr><td><?= e($d['donor_code']) ?></td><td><?= e($d['full_name']) ?></td><td><?= e($d['group_name']) ?></td><td><?= e($d['phone']) ?></td><td><?= e($d['city']) ?></td><td><?= e($d['status']) ?></td><td><span class="status-label <?= request_status_class($ps) ?>"><?= e($ps) ?></span></td><td class="officer-note"><?= e($d['officer_note'] ?: '-') ?></td><td><?= e($d['last_donation_date'] ? date('d/m/Y', strtotime($d['last_donation_date'])) : '-') ?></td><td><?= e(date('d/m/Y H:i', strtotime($d['created_at']))) ?></td><td><?= e($d['registration_deadline'] ? date('d/m/Y H:i', strtotime($d['registration_deadline'])) : '-') ?></td><td><a class="btn small btn-light" href="?edit=<?= e($d['id']) ?>">Edit</a> <?php if($user['role']==='admin'): ?><a class="btn small btn-danger" onclick="return confirmAction('Hapus donor ini?')" href="?delete=<?= e($d['id']) ?>">Hapus</a><?php endif; ?></td></tr>
<?php endwhile; ?>
</tbody></table></div>
<?php include 'layout/footer.php'; ?>
