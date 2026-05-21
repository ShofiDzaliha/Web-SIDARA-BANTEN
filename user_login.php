<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$error = '';
$next = $_GET['next'] ?? ($_POST['next'] ?? 'index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM member_users WHERE username=? AND is_active=1 LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $member = mysqli_fetch_assoc($res);
    if ($member && password_verify($password, $member['password'])) {
        $_SESSION['member_user'] = [
            'id' => $member['id'],
            'full_name' => $member['full_name'],
            'username' => $member['username'],
            'email' => $member['email'],
            'phone' => $member['phone'],
            'city' => $member['city']
        ];
        redirect($next ?: 'index.php');
    } else {
        $error = 'Username atau password user tidak sesuai.';
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login User - SIDARA BANTEN</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-box">
    <a class="brand" href="index.php" style="color:#991b1b"><span class="brand-icon" style="background:#fee2e2">❤</span><span>SIDARA BANTEN</span></a>
    <h1>Login User</h1><p class="muted">Masuk untuk mengirim pendaftaran donor atau permintaan darah.</p>
    <?php if($error): ?><?= alert('danger',$error) ?><?php endif; ?>
    <form method="post" class="form-grid">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="form-group full"><label>Username</label><input class="input" name="username" required></div>
        <div class="form-group full"><label>Password</label><input class="input" type="password" name="password" required></div>
        <div class="form-group full"><button class="btn" type="submit">Masuk User</button></div>
    </form>
    <div class="card" style="margin-top:18px;background:#fff1f2;box-shadow:none"><strong>Belum punya akun?</strong><br><a href="user_register.php?next=<?= e(urlencode($next)) ?>" style="color:#991b1b;font-weight:800">Registrasi di sini</a><br><br><span class="muted">Akun masyarakat dibuat sendiri melalui halaman registrasi.</span></div>
</div></body></html>
