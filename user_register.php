<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$error = '';
$next = $_GET['next'] ?? ($_POST['next'] ?? 'index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if (!is_valid_banten_region($city)) {
        $error = 'Kota/kabupaten harus berada di Provinsi Banten.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO member_users (full_name, username, email, phone, city, address, password) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssssss', $full_name, $username, $email, $phone, $city, $address, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['member_user'] = [
                'id' => mysqli_insert_id($conn),
                'full_name' => $full_name,
                'username' => $username,
                'email' => $email,
                'phone' => $phone,
                'city' => $city
            ];
            redirect($next ?: 'index.php');
        } else {
            $error = 'Registrasi gagal. Username mungkin sudah digunakan.';
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registrasi User - SIDARA BANTEN</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-box" style="width:min(720px,100%)">
    <a class="brand" href="index.php" style="color:#991b1b"><span class="brand-icon" style="background:#fee2e2">❤</span><span>SIDARA BANTEN</span></a>
    <h1>Registrasi User</h1><p class="muted">Akun ini digunakan untuk daftar donor dan mengirim permintaan darah.</p>
    <?php if($error): ?><?= alert('danger',$error) ?><?php endif; ?>
    <form method="post" class="form-grid">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="form-group"><label>Nama Lengkap</label><input class="input" name="full_name" required></div>
        <div class="form-group"><label>Username</label><input class="input" name="username" required></div>
        <div class="form-group"><label>Email</label><input class="input" type="email" name="email"></div>
        <div class="form-group"><label>No. HP/WhatsApp</label><input class="input" name="phone" required></div>
        <div class="form-group full"><label>Kota/Kabupaten</label><select name="city" required><option value="">Pilih wilayah Banten</option><?= region_options($_POST['city'] ?? '') ?></select></div>
        <div class="form-group full"><label>Alamat</label><textarea name="address" required><?= e($_POST['address'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Password</label><input class="input" type="password" name="password" required></div>
        <div class="form-group"><label>Konfirmasi Password</label><input class="input" type="password" name="confirm_password" required></div>
        <div class="form-group full"><button class="btn" type="submit">Daftar dan Masuk</button></div>
    </form>
    <p class="muted">Sudah punya akun? <a href="user_login.php?next=<?= e(urlencode($next)) ?>" style="color:#991b1b;font-weight:800">Login user</a></p>
</div></body></html>
