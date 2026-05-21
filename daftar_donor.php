<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$page_title = 'Daftar Donor';
$message = '';
$member = current_member();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $nik = trim($_POST['nik']);
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $blood_group_id = (int)$_POST['blood_group_id'];
    $weight = (float)$_POST['weight'];
    $last_donation_date = $_POST['last_donation_date'] ?: null;
    $health_notes = trim($_POST['health_notes']);
    if (!is_valid_banten_region($city)) {
        $message = alert('danger', 'Kota/kabupaten harus berada di Provinsi Banten.');
    } else {
        $age = (new DateTime($birth_date))->diff(new DateTime())->y;
        [$status, $note] = eligibility_result($age, $weight, $last_donation_date, $health_notes);
        $code = generate_code('DNR');
        $deadline = date('Y-m-d H:i:s', strtotime('+7 days'));
        $member_id = (int)$member['id'];
        $stmt = mysqli_prepare($conn, "INSERT INTO donors (donor_code, member_user_id, full_name, nik, gender, birth_date, phone, email, address, city, blood_group_id, weight, last_donation_date, health_notes, status, registration_deadline) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sissssssssidssss', $code, $member_id, $full_name, $nik, $gender, $birth_date, $phone, $email, $address, $city, $blood_group_id, $weight, $last_donation_date, $health_notes, $status, $deadline);
        if (mysqli_stmt_execute($stmt)) {
            redirect('kartu_donor.php?kode=' . urlencode($code));
        } else {
            $message = alert('danger', 'Pendaftaran gagal. Periksa data yang diisi.');
        }
    }
}
$groups = mysqli_query($conn, "SELECT * FROM blood_groups ORDER BY id");
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Daftar Menjadi Donor Darah</h1>
    <p class="section-subtitle">Isi data dengan benar. Wilayah layanan program ini khusus Provinsi Banten.</p>
    <div class="card form-card">
        <?= $message ?>
        <div class="alert alert-warning">Anda login sebagai <?= e($member['full_name']) ?>. Setelah pendaftaran dikirim, sistem akan membuat kartu pendaftaran donor yang bisa dicetak atau disimpan sebagai PDF.</div>
        <form method="post" class="form-grid">
            <div class="form-group"><label>Nama Lengkap</label><input class="input" name="full_name" value="<?= e($member['full_name'] ?? '') ?>" required></div>
            <div class="form-group"><label>NIK</label><input class="input" name="nik"></div>
            <div class="form-group"><label>Jenis Kelamin</label><select name="gender" required><option>Laki-laki</option><option>Perempuan</option></select></div>
            <div class="form-group"><label>Tanggal Lahir</label><input class="input" type="date" name="birth_date" required></div>
            <div class="form-group"><label>No. HP/WhatsApp</label><input class="input" name="phone" value="<?= e($member['phone'] ?? '') ?>" required></div>
            <div class="form-group"><label>Email</label><input class="input" type="email" name="email" value="<?= e($member['email'] ?? '') ?>"></div>
            <div class="form-group"><label>Kota/Kabupaten</label><select name="city" required><option value="">Pilih wilayah Banten</option><?= region_options($member['city'] ?? '') ?></select></div>
            <div class="form-group"><label>Golongan Darah</label><select name="blood_group_id" required><?php while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>"><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Berat Badan (kg)</label><input class="input" type="number" step="0.1" name="weight" required></div>
            <div class="form-group"><label>Tanggal Donor Terakhir</label><input class="input" type="date" name="last_donation_date"></div>
            <div class="form-group full"><label>Alamat</label><textarea name="address" required></textarea></div>
            <div class="form-group full"><label>Catatan Kesehatan</label><textarea name="health_notes" placeholder="Isi 'Tidak ada' jika tidak memiliki riwayat penyakit/keluhan."></textarea></div>
            <div class="form-group full"><button class="btn" type="submit">Kirim Pendaftaran</button></div>
        </form>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
