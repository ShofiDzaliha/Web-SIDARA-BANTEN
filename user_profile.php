<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$page_title = 'Setting Profil User';
$member = current_member();
$msg = '';
$mid = (int)$member['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (!is_valid_banten_region($city)) {
        $msg = alert('danger', 'Kota/kabupaten harus berada di Provinsi Banten.');
    } elseif ($password !== '' && strlen($password) < 6) {
        $msg = alert('danger', 'Password baru minimal 6 karakter.');
    } elseif ($password !== '' && $password !== $confirm) {
        $msg = alert('danger', 'Konfirmasi password baru tidak sama.');
    } else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE member_users SET full_name=?, email=?, phone=?, city=?, address=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssssssi', $full_name, $email, $phone, $city, $address, $hash, $mid);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE member_users SET full_name=?, email=?, phone=?, city=?, address=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'sssssi', $full_name, $email, $phone, $city, $address, $mid);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['member_user']['full_name'] = $full_name;
            $_SESSION['member_user']['email'] = $email;
            $_SESSION['member_user']['phone'] = $phone;
            $_SESSION['member_user']['city'] = $city;
            $msg = alert('success', 'Profil berhasil diperbarui.');
        } else {
            $msg = alert('danger', 'Profil gagal diperbarui.');
        }
    }
}
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM member_users WHERE id=$mid LIMIT 1"));
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Setting Profil User</h1>
    <p class="section-subtitle">Kelola data akun masyarakat yang digunakan untuk daftar donor dan permintaan darah.</p>
    <?= $msg ?>
    <div class="profile-card-grid">
        <div class="profile-summary">
            <div class="profile-large-avatar"><?= e(member_initials($data['full_name'] ?? 'User')) ?></div>
            <h3 style="margin-bottom:4px"><?= e($data['full_name']) ?></h3>
            <p class="muted" style="margin-top:0">@<?= e($data['username']) ?></p>
            <p><strong>Wilayah:</strong><br><?= e($data['city']) ?></p>
            <p><strong>No. HP/WhatsApp:</strong><br><?= e($data['phone']) ?></p>
            <a class="btn btn-light" href="riwayat_user.php">Lihat Riwayat Saya</a>
        </div>
        <div class="card">
            <h3>Ubah Data Profil</h3>
            <form method="post" class="form-grid">
                <div class="form-group"><label>Nama Lengkap</label><input class="input" name="full_name" value="<?= e($data['full_name']) ?>" required></div>
                <div class="form-group"><label>Username</label><input class="input" value="<?= e($data['username']) ?>" disabled></div>
                <div class="form-group"><label>Email</label><input class="input" type="email" name="email" value="<?= e($data['email']) ?>"></div>
                <div class="form-group"><label>No. HP/WhatsApp</label><input class="input" name="phone" value="<?= e($data['phone']) ?>" required></div>
                <div class="form-group full"><label>Kota/Kabupaten</label><select name="city" required><option value="">Pilih wilayah Banten</option><?= region_options($data['city']) ?></select></div>
                <div class="form-group full"><label>Alamat</label><textarea name="address" required><?= e($data['address']) ?></textarea></div>
                <div class="form-group"><label>Password Baru</label><input class="input" type="password" name="password" placeholder="Kosongkan jika tidak diubah"></div>
                <div class="form-group"><label>Konfirmasi Password Baru</label><input class="input" type="password" name="confirm_password" placeholder="Ulangi password baru"></div>
                <div class="form-group full"><button class="btn" type="submit">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
