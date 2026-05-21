<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$page_title='Kontak';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']); $email=trim($_POST['email']); $phone=trim($_POST['phone']); $msg=trim($_POST['message']);
    $stmt=mysqli_prepare($conn,"INSERT INTO contact_messages (name,email,phone,message) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt,'ssss',$name,$email,$phone,$msg);
    $message = mysqli_stmt_execute($stmt) ? alert('success','Pesan berhasil dikirim.') : alert('danger','Pesan gagal dikirim.');
}
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Kontak Layanan</h1>
    <div class="grid grid-2">
        <div class="card">
            <h3>Hubungi Petugas</h3>
            <p>Gunakan form ini untuk bertanya tentang jadwal donor, ketersediaan darah, atau informasi layanan.</p>
            <p><strong>Email:</strong> info@sidara.local<br><strong>Telepon:</strong> 021-0000-0000<br><strong>Alamat:</strong> Unit Layanan Donor Darah Indonesia</p>
        </div>
        <div class="card">
            <?= $message ?>
            <form method="post" class="form-grid">
                <div class="form-group full"><label>Nama</label><input class="input" name="name" required></div>
                <div class="form-group"><label>Email</label><input class="input" type="email" name="email"></div>
                <div class="form-group"><label>No. HP</label><input class="input" name="phone"></div>
                <div class="form-group full"><label>Pesan</label><textarea name="message" required></textarea></div>
                <div class="form-group full"><button class="btn" type="submit">Kirim Pesan</button></div>
            </form>
        </div>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
