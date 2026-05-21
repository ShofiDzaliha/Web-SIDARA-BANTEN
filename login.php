<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']); $password=$_POST['password'];
    $stmt=mysqli_prepare($conn,"SELECT * FROM users WHERE username=? AND is_active=1 LIMIT 1");
    mysqli_stmt_bind_param($stmt,'s',$username);
    mysqli_stmt_execute($stmt);
    $res=mysqli_stmt_get_result($stmt);
    $user=mysqli_fetch_assoc($res);
    if($user && password_verify($password,$user['password'])){
        $_SESSION['user']=['id'=>$user['id'],'name'=>$user['name'],'username'=>$user['username'],'role'=>$user['role']];
        redirect('admin/dashboard.php');
    } else $error='Username atau password admin/petugas tidak sesuai.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login Admin - SIDARA BANTEN</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-box">
    <a class="brand" href="index.php" style="color:#991b1b"><span class="brand-icon" style="background:#fee2e2">❤</span><span>SIDARA BANTEN</span></a>
    <h1>Masuk Panel</h1><p class="muted">Gunakan akun admin atau petugas.</p>
    <?php if($error): ?><?= alert('danger',$error) ?><?php endif; ?>
    <form method="post" class="form-grid">
        <div class="form-group full"><label>Username</label><input class="input" name="username" required></div>
        <div class="form-group full"><label>Password</label><input class="input" type="password" name="password" required></div>
        <div class="form-group full"><button class="btn" type="submit">Masuk</button></div>
    </form>
    <div class="card" style="margin-top:18px;background:#fff1f2;box-shadow:none"><strong>Hak Akses:</strong><br>admin<br>petugas</div>
</div></body></html>
