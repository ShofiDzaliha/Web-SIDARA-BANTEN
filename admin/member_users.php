<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title='Akun Users';
include 'layout/header.php';
$msg='';
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; mysqli_query($conn,"DELETE FROM member_users WHERE id=$id"); $msg=alert('success','Akun user berhasil dihapus.'); }
if(isset($_GET['toggle'])){ $id=(int)$_GET['toggle']; mysqli_query($conn,"UPDATE member_users SET is_active=1-is_active WHERE id=$id"); $msg=alert('success','Status akun user diperbarui.'); }
$edit=null;
if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM member_users WHERE id=$id")); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $full_name=trim($_POST['full_name']); $username=trim($_POST['username']); $email=trim($_POST['email']); $phone=trim($_POST['phone']); $city=trim($_POST['city']); $address=trim($_POST['address']);
    if(!is_valid_banten_region($city)){
        $msg=alert('danger','Wilayah harus kota/kabupaten di Provinsi Banten.');
    } else {
        if($id>0){
            if(!empty($_POST['password'])){
                $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt=mysqli_prepare($conn,"UPDATE member_users SET full_name=?, username=?, email=?, phone=?, city=?, address=?, password=? WHERE id=?");
                mysqli_stmt_bind_param($stmt,'sssssssi',$full_name,$username,$email,$phone,$city,$address,$pass,$id);
            } else {
                $stmt=mysqli_prepare($conn,"UPDATE member_users SET full_name=?, username=?, email=?, phone=?, city=?, address=? WHERE id=?");
                mysqli_stmt_bind_param($stmt,'ssssssi',$full_name,$username,$email,$phone,$city,$address,$id);
            }
        } else {
            $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt=mysqli_prepare($conn,"INSERT INTO member_users (full_name,username,email,phone,city,address,password) VALUES (?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,'sssssss',$full_name,$username,$email,$phone,$city,$address,$pass);
        }
        $msg=mysqli_stmt_execute($stmt)?alert('success','Akun user berhasil disimpan.'):alert('danger','Akun user gagal disimpan. Username mungkin sudah digunakan.');
    }
}
$where='1=1'; if(!empty($_GET['q'])){ $q=mysqli_real_escape_string($conn,$_GET['q']); $where="(full_name LIKE '%$q%' OR username LIKE '%$q%' OR email LIKE '%$q%' OR phone LIKE '%$q%' OR city LIKE '%$q%')"; }
$members=mysqli_query($conn,"SELECT * FROM member_users WHERE $where ORDER BY created_at DESC");
?>
<?= $msg ?>
<div class="toolbar"><h2>Kelola Akun Users Website</h2><form method="get" class="filter-row"><input class="input" name="q" placeholder="Cari nama, username, email, HP, wilayah" value="<?= e($_GET['q']??'') ?>"><button class="btn" type="submit">Cari</button></form></div>
<div class="grid grid-2">
    <div class="card"><h3><?= $edit?'Edit User Website':'Tambah User Website' ?></h3><form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= e($edit['id']??0) ?>">
        <div class="form-group"><label>Nama Lengkap</label><input class="input" name="full_name" required value="<?= e($edit['full_name']??'') ?>"></div>
        <div class="form-group"><label>Username</label><input class="input" name="username" required value="<?= e($edit['username']??'') ?>"></div>
        <div class="form-group"><label>Email</label><input class="input" type="email" name="email" value="<?= e($edit['email']??'') ?>"></div>
        <div class="form-group"><label>No. HP/WhatsApp</label><input class="input" name="phone" required value="<?= e($edit['phone']??'') ?>"></div>
        <div class="form-group full"><label>Kota/Kabupaten</label><select name="city"><option value="">Pilih wilayah</option><?= region_options($edit['city']??'') ?></select></div>
        <div class="form-group full"><label>Alamat</label><textarea name="address"><?= e($edit['address']??'') ?></textarea></div>
        <div class="form-group full"><label>Password <?= $edit?'Baru (kosongkan jika tidak diganti)':'' ?></label><input class="input" type="password" name="password" <?= $edit?'':'required' ?>></div>
        <div class="form-group full"><button class="btn" type="submit">Simpan User</button></div>
    </form></div>
    <div class="card"><h3>Fungsi Akun User</h3><p>Akun user dipakai masyarakat untuk login sebelum mengirim pendaftaran donor dan permintaan darah. Akun ini tidak bisa masuk ke panel admin/petugas.</p></div>
</div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>HP</th><th>Wilayah</th><th>Status</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead><tbody>
<?php while($m=mysqli_fetch_assoc($members)): ?><tr><td><?= e($m['full_name']) ?></td><td><?= e($m['username']) ?></td><td><?= e($m['email']) ?></td><td><?= e($m['phone']) ?></td><td><?= e($m['city']) ?></td><td><?= $m['is_active']?'Aktif':'Nonaktif' ?></td><td><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></td><td><a class="btn small btn-light" href="?edit=<?= e($m['id']) ?>">Edit</a> <a class="btn small btn-light" href="?toggle=<?= e($m['id']) ?>">Ubah Status</a> <a class="btn small btn-danger" onclick="return confirmAction('Hapus akun user ini?')" href="?delete=<?= e($m['id']) ?>">Hapus</a></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php include 'layout/footer.php'; ?>
