<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Pilihan sumber data
$source = $_GET['source'] ?? 'session';

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

// Data kosong secara default
$data = [
    'nama' => '',
    'no_kp' => '',
    'no_pendaftaran' => '',
    'program' => '',
    'email' => '',
    'telefon' => '',
    'nama_syarikat' => '',
    'alamat_syarikat' => '',
    'tarikh_mula' => '',
    'tarikh_tamat' => ''
];

// Ambil data SESSION
if ($source === 'session' && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

// Ambil data COOKIES
if ($source === 'cookies' && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Ambil data MYSQL
if ($source === 'mysql') {
    $result = $conn->query(
        "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

// Ambil semula input jika validation gagal
$errors = $_SESSION['form_errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];

if (!empty($oldInput)) {
    $data = array_merge($data, $oldInput);
}

unset($_SESSION['form_errors']);
unset($_SESSION['old_input']);

// Fungsi keselamatan output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Paparkan interface
require 'borang.view.php';