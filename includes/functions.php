<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        redirect('../login.php');
    }
}

function require_role($roles) {
    require_login();
    $roles = (array)$roles;
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        redirect('../admin/dashboard.php?error=akses');
    }
}

function is_member_logged_in() {
    return isset($_SESSION['member_user']);
}

function current_member() {
    return $_SESSION['member_user'] ?? null;
}

function require_member_login() {
    if (!is_member_logged_in()) {
        $next = basename($_SERVER['PHP_SELF']);
        redirect('user_login.php?next=' . urlencode($next));
    }
}

function alert($type, $message) {
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}


function member_initials($name) {
    $name = trim((string)$name);
    if ($name === '') return 'U';
    $parts = preg_split('/\s+/', $name);
    $first = strtoupper(substr($parts[0], 0, 1));
    $second = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : '';
    return $first . $second;
}

function report_date_condition($column, $from, $to) {
    $conditions = [];
    if ($from !== '') {
        $safeFrom = date('Y-m-d', strtotime($from));
        $conditions[] = "DATE($column) >= '$safeFrom'";
    }
    if ($to !== '') {
        $safeTo = date('Y-m-d', strtotime($to));
        $conditions[] = "DATE($column) <= '$safeTo'";
    }
    return $conditions ? implode(' AND ', $conditions) : '1=1';
}

function default_date_from($period) {
    switch ($period) {
        case 'hari': return date('Y-m-d');
        case 'minggu': return date('Y-m-d', strtotime('monday this week'));
        case 'bulan': return date('Y-m-01');
        case 'tahun': return date('Y-01-01');
        default: return '';
    }
}

function default_date_to($period) {
    switch ($period) {
        case 'hari': return date('Y-m-d');
        case 'minggu': return date('Y-m-d', strtotime('sunday this week'));
        case 'bulan': return date('Y-m-t');
        case 'tahun': return date('Y-12-31');
        default: return '';
    }
}

function build_query_string($params) {
    return http_build_query(array_filter($params, function($value) {
        return $value !== null && $value !== '';
    }));
}


function banten_regions() {
    return [
        'Kabupaten Tangerang',
        'Kabupaten Serang',
        'Kabupaten Pandeglang',
        'Kabupaten Lebak',
        'Kota Tangerang',
        'Kota Tangerang Selatan',
        'Kota Serang',
        'Kota Cilegon'
    ];
}

function is_valid_banten_region($region) {
    return in_array($region, banten_regions(), true);
}

function region_options($selected = '') {
    $html = '';
    foreach (banten_regions() as $region) {
        $sel = $selected === $region ? ' selected' : '';
        $html .= '<option value="' . e($region) . '"' . $sel . '>' . e($region) . '</option>';
    }
    return $html;
}

function stock_status($quantity, $minimum) {
    if ((int)$quantity <= 0) return ['Kosong', 'danger'];
    if ((int)$quantity < (int)$minimum) return ['Menipis', 'warning'];
    return ['Tersedia', 'success'];
}

function request_status_class($status){
    $map = [
        'Menunggu' => 'status-menunggu',
        'Diproses' => 'status-diproses',
        'Selesai' => 'status-selesai',
        'Ditolak' => 'status-ditolak'
    ];
    return $map[$status] ?? 'status-default';
}

function eligibility_result($age, $weight, $lastDonationDate, $illnessHistory = '') {
    $age = (int)$age;
    $weight = (float)$weight;
    $illness = strtolower(trim((string)$illnessHistory));
    if ($age < 17 || $age > 65 || $weight < 45) {
        return ['Tidak Layak', 'Usia harus 17–65 tahun dan berat badan minimal 45 kg.'];
    }
    if ($lastDonationDate) {
        $last = new DateTime($lastDonationDate);
        $now = new DateTime();
        $days = (int)$last->diff($now)->format('%a');
        if ($days < 90) {
            return ['Perlu Review', 'Jarak donor terakhir belum mencapai 90 hari.'];
        }
    }
    if ($illness !== '' && !in_array($illness, ['tidak ada', '-', 'sehat', 'none'], true)) {
        return ['Perlu Review', 'Ada catatan kesehatan yang perlu diperiksa petugas.'];
    }
    return ['Layak', 'Memenuhi kriteria dasar donor darah.'];
}

function generate_code($prefix) {
    return $prefix . '-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
}

function get_count($conn, $table, $where = '1=1') {
    $sql = "SELECT COUNT(*) AS total FROM {$table} WHERE {$where}";
    $result = mysqli_query($conn, $sql);
    $row = $result ? mysqli_fetch_assoc($result) : ['total' => 0];
    return (int)$row['total'];
}

function period_condition($column, $period, $date) {
    $date = $date ?: date('Y-m-d');
    $safeDate = date('Y-m-d', strtotime($date));
    switch ($period) {
        case 'hari':
            return "DATE($column) = '$safeDate'";
        case 'minggu':
            return "YEARWEEK($column, 1) = YEARWEEK('$safeDate', 1)";
        case 'bulan':
            return "YEAR($column) = YEAR('$safeDate') AND MONTH($column) = MONTH('$safeDate')";
        case 'tahun':
            return "YEAR($column) = YEAR('$safeDate')";
        default:
            return '1=1';
    }
}
?>
