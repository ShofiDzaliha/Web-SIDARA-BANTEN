<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$page_title='Akun Admin/Petugas';
include 'layout/header.php';
$msg='';
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; if($id!==(int)$user['id']){ mysqli_query($conn,"DELETE FROM users WHERE id=$id"); $msg=alert('success','Akun berhasil dihapus.'); } }
if(isset($_GET['toggle'])){ $id=(int)$_GET['toggle']; mysqli_query($conn,"UPDATE users SET is_active=1-is_active WHERE id=$id AND id<>".(int)$user['id']); $msg=alert('success','Status akun diperbarui.'); }
$edit=null;
if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $edit=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id")); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id']??0); $name=trim($_POST['name']); $username=trim($_POST['username']); $email=trim($_POST['email']); $role=$_POST['role'];
    if(!in_array($role,['admin','petugas'],true)) $role='petugas';
    if($id>0){
        if(!empty($_POST['password'])){
            $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt=mysqli_prepare($conn,"UPDATE users SET name=?, username=?, email=?, role=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,'sssssi',$name,$username,$email,$role,$pass,$id);
        } else {
            $stmt=mysqli_prepare($conn,"UPDATE users SET name=?, username=?, email=?, role=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,'ssssi',$name,$username,$email,$role,$id);
        }
    } else {
        $pass=password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt=mysqli_prepare($conn,"INSERT INTO users (name,username,email,password,role) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,'sssss',$name,$username,$email,$pass,$role);
    }
    $msg=mysqli_stmt_execute($stmt)?alert('success','Akun admin/petugas berhasil disimpan.'):alert('danger','Akun gagal disimpan. Username mungkin sudah digunakan.');
}
$users=mysqli_query($conn,"SELECT * FROM users ORDER BY created_at DESC");
?>
<?= $msg ?>
<div class="grid grid-2">
    <div class="card"><h3><?= $edit?'Edit Akun':'Tambah Akun Admin/Petugas' ?></h3><form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= e($edit['id']??0) ?>">
        <div class="form-group"><label>Nama</label><input class="input" name="name" required value="<?= e($edit['name']??'') ?>"></div>
        <div class="form-group"><label>Username</label><input class="input" name="username" required value="<?= e($edit['username']??'') ?>"></div>
        <div class="form-group"><label>Email</label><input class="input" type="email" name="email" value="<?= e($edit['email']??'') ?>"></div>
        <div class="form-group"><label>Role</label><select name="role"><option value="admin" <?= (($edit['role']??'')==='admin')?'selected':'' ?>>Admin</option><option value="petugas" <?= (($edit['role']??'')==='petugas')?'selected':'' ?>>Petugas</option></select></div>
        <div class="form-group full"><label>Password <?= $edit?'Baru (kosongkan jika tidak diganti)':'' ?></label><input class="input" type="password" name="password" <?= $edit?'':'required' ?>></div>
        <div class="form-group full"><button class="btn" type="submit">Simpan Akun</button></div>
    </form></div>
    <div class="card"><h3>Keterangan Hak Akses</h3><p><strong>Admin:</strong> dapat mengelola semua menu, termasuk akun admin/petugas dan akun users website.<br><strong>Petugas:</strong> dapat mengelola data donor, stok darah, permintaan darah, validasi donor, notifikasi, dan laporan.</p></div>
</div>
<div class="table-wrap" style="margin-top:20px"><table><thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php while($u=mysqli_fetch_assoc($users)): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= $u['is_active']?'Aktif':'Nonaktif' ?></td><td><a class="btn small btn-light" href="?edit=<?= e($u['id']) ?>">Edit</a> <?php if($u['id']!=$user['id']): ?><a class="btn small btn-light" href="?toggle=<?= e($u['id']) ?>">Ubah Status</a> <a class="btn small btn-danger" onclick="return confirmAction('Hapus akun ini?')" href="?delete=<?= e($u['id']) ?>">Hapus</a><?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php include 'layout/footer.php'; ?>
