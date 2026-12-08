<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Terima pilihan sumber
$source = $_POST['source'] ?? 'session';

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

// Ambil data daripada borang
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'no_pendaftaran' => trim($_POST['no_pendaftaran'] ?? ''),
    'program' => trim($_POST['program'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'telefon' => trim($_POST['telefon'] ?? ''),
    'nama_syarikat' => trim($_POST['nama_syarikat'] ?? ''),
    'alamat_syarikat' => trim($_POST['alamat_syarikat'] ?? ''),
    'tarikh_mula' => trim($_POST['tarikh_mula'] ?? ''),
    'tarikh_tamat' => trim($_POST['tarikh_tamat'] ?? '')
];

// VALIDATION PHP
$errors = [];

// Semak ruangan wajib
$required = [
    'nama' => 'Sila isi nama penuh.',
    'no_kp' => 'Sila isi nombor kad pengenalan.',
    'no_pendaftaran' => 'Sila isi nombor pendaftaran pelajar.',
    'program' => 'Sila isi program pengajian.',
    'email' => 'Sila isi alamat e-mel.',
    'telefon' => 'Sila isi nombor telefon.',
    'nama_syarikat' => 'Sila isi nama syarikat.',
    'tarikh_mula' => 'Sila pilih tarikh mula latihan.',
    'tarikh_tamat' => 'Sila pilih tarikh tamat latihan.'
];

foreach ($required as $field => $message) {
    if ($data[$field] === '') {
        $errors[$field] = $message;
    }
}

// Semak nombor kad pengenalan
if ($data['no_kp'] !== '') {
    if (!ctype_digit($data['no_kp'])) {
        $errors['no_kp'] = 'Nombor kad pengenalan mestilah angka sahaja.';
    } elseif (strlen($data['no_kp']) !== 12) {
        $errors['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
    }
}

// Semak e-mel
if (
    $data['email'] !== '' &&
    !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
) {
    $errors['email'] = 'Alamat e-mel anda tidak lengkap atau tidak sah.';
}

// Semak nombor telefon
if ($data['telefon'] !== '' && !preg_match('/^[0-9+\-\s]{8,15}$/', $data['telefon'])) {
    $errors['telefon'] = 'Nombor telefon tidak sah.';
}

// Semak tarikh
if ($data['tarikh_mula'] !== '' && $data['tarikh_tamat'] !== '') {
    if ($data['tarikh_tamat'] < $data['tarikh_mula']) {
        $errors['tarikh_tamat'] = 'Tarikh tamat mesti selepas tarikh mula.';
    }
}

// Jika ada error, kembali ke borang
if (!empty($errors)) {

    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = $data;

    header("Location: index.php?source=" . urlencode($source));
    exit;
}

// SIMPAN DATA SESSION
$_SESSION['permohonan'] = $data;

// SIMPAN DATA COOKIES
// Tempoh cookies: 2 minit untuk tujuan ujian
setcookie(
    'permohonan',
    json_encode($data),
    time() + 120,
    '/'
);

// SIMPAN DATA MYSQL
// Jika sudah ada rekod, UPDATE.
// Jika belum ada rekod, INSERT.

$result = $conn->query(
    "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1"
);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();
    $id = (int)$row['id'];

    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama = ?,
        no_kp = ?,
        no_pendaftaran = ?,
        program = ?,
        email = ?,
        telefon = ?,
        nama_syarikat = ?,
        alamat_syarikat = ?,
        tarikh_mula = ?,
        tarikh_tamat = ?
        WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['no_pendaftaran'],
        $data['program'],
        $data['email'],
        $data['telefon'],
        $data['nama_syarikat'],
        $data['alamat_syarikat'],
        $data['tarikh_mula'],
        $data['tarikh_tamat'],
        $id
    );

    $stmt->execute();
    $stmt->close();

    // Pastikan hanya satu rekod disimpan
    $stmt = $conn->prepare(
        "DELETE FROM permohonan WHERE id != ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

} else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, no_kp, no_pendaftaran, program, email, telefon,
        nama_syarikat, alamat_syarikat, tarikh_mula, tarikh_tamat)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssssssss",
        $data['nama'],
        $data['no_kp'],
        $data['no_pendaftaran'],
        $data['program'],
        $data['email'],
        $data['telefon'],
        $data['nama_syarikat'],
        $data['alamat_syarikat'],
        $data['tarikh_mula'],
        $data['tarikh_tamat']
    );

    $stmt->execute();
    $stmt->close();
}

// Tutup sambungan database
$conn->close();

// Kembali ke borang
header("Location: index.php?source=" . urlencode($source));
exit;
?>