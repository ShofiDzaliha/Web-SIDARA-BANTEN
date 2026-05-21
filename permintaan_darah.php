<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_member_login();
$page_title = 'Permintaan Darah';
$message = '';
$member = current_member();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = generate_code('REQ');
    $requester_name = trim($_POST['requester_name']);
    $patient_name = trim($_POST['patient_name']);
    $hospital_name = trim($_POST['hospital_name']);
    $phone = trim($_POST['phone']);
    $region = trim($_POST['region']);
    $blood_group_id = (int)$_POST['blood_group_id'];
    $quantity = (int)$_POST['quantity'];
    $urgency = $_POST['urgency'];
    $notes = trim($_POST['notes']);
    $date = date('Y-m-d');
    $member_id = (int)$member['id'];
    if (!is_valid_banten_region($region)) {
        $message = alert('danger', 'Kota/kabupaten harus berada di Provinsi Banten.');
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO blood_requests (request_code, member_user_id, requester_name, patient_name, hospital_name, phone, region, blood_group_id, quantity, urgency, request_date, notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sisssssiisss', $code, $member_id, $requester_name, $patient_name, $hospital_name, $phone, $region, $blood_group_id, $quantity, $urgency, $date, $notes);
        if (mysqli_stmt_execute($stmt)) redirect('kartu_permintaan.php?kode=' . urlencode($code));
        else $message = alert('danger', 'Permintaan gagal dikirim.');
    }
}
$groups = mysqli_query($conn, "SELECT * FROM blood_groups ORDER BY id");
include 'includes/header.php';
?>
<section class="section"><div class="container">
    <h1 class="section-title">Form Permintaan Darah Online</h1>
    <p class="section-subtitle">Gunakan form ini untuk kebutuhan darah di rumah sakit/klinik wilayah Provinsi Banten.</p>
    <div class="card form-card">
        <?= $message ?>
        <div class="alert alert-warning">Anda login sebagai <?= e($member['full_name']) ?>. Setelah permintaan dikirim, sistem akan membuat kartu permintaan darah yang bisa dicetak atau disimpan sebagai PDF.</div>
        <form method="post" class="form-grid">
            <div class="form-group"><label>Nama Pemohon</label><input class="input" name="requester_name" value="<?= e($member['full_name'] ?? '') ?>" required></div>
            <div class="form-group"><label>Nama Pasien</label><input class="input" name="patient_name" required></div>
            <div class="form-group"><label>Rumah Sakit/Klinik</label><input class="input" name="hospital_name" required></div>
            <div class="form-group"><label>No. HP/WhatsApp</label><input class="input" name="phone" value="<?= e($member['phone'] ?? '') ?>" required></div>
            <div class="form-group"><label>Kota/Kabupaten</label><select name="region" required><option value="">Pilih wilayah Banten</option><?= region_options($member['city'] ?? '') ?></select></div>
            <div class="form-group"><label>Golongan Darah</label><select name="blood_group_id" required><?php while($g=mysqli_fetch_assoc($groups)): ?><option value="<?= e($g['id']) ?>"><?= e($g['group_name']) ?></option><?php endwhile; ?></select></div>
            <div class="form-group"><label>Jumlah Kantong</label><input class="input" type="number" min="1" name="quantity" required></div>
            <div class="form-group"><label>Tingkat Urgensi</label><select name="urgency"><option>Normal</option><option>Mendesak</option><option>Darurat</option></select></div>
            <div class="form-group full"><label>Keterangan Tambahan</label><textarea name="notes" placeholder="Contoh: kebutuhan operasi, kondisi pasien, waktu dibutuhkan."></textarea></div>
            <div class="form-group full"><button class="btn" type="submit">Kirim Permintaan</button></div>
        </form>
    </div>
</div></section>
<?php include 'includes/footer.php'; ?>
