<?php
session_start();

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Invalid request method. Please submit the form.");
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$menu = $_POST['menu'] ?? 'session';

// Semak pilihan menu
if (!in_array($menu, ['session', 'cookies', 'mysql'])) {
    exit("Invalid menu.");
}

// Simpan input pengguna
$old = [
    'nama' => $nama,
    'email' => $email,
    'telefon' => $telefon
];

// Validation
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Nama wajib diisi.";
}

if ($email == '') {
    $errors['email'] = "Email wajib diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Format email tidak sah.";
}

if ($telefon == '') {
    $errors['telefon'] = "No. telefon wajib diisi.";
}

// Jika terdapat error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;

    header("Location: index.php?menu=" . urlencode($menu));
    exit();
}


// =================================
// SESSION
// =================================

if ($menu == 'session') {

    $_SESSION['permohonan'] = $old;

    $_SESSION['message'] =
        "Permohonan berjaya disimpan menggunakan Session!";

}


// =================================
// COOKIES
// =================================

elseif ($menu == 'cookies') {

    setcookie('nama', $nama, time() + 3600, '/');
    setcookie('email', $email, time() + 3600, '/');
    setcookie('telefon', $telefon, time() + 3600, '/');

    $_SESSION['message'] =
        "Permohonan berjaya disimpan menggunakan Cookies!";

}


// =================================
// MYSQL
// =================================

elseif ($menu == 'mysql') {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borang_permohonan"
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    $sql = "INSERT INTO permohonan (nama, email, telefon)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sss", $nama, $email, $telefon);

    if ($stmt->execute()) {

        $_SESSION['message'] =
            "Permohonan berjaya disimpan dalam MySQL!";

    } else {

        die("Data gagal disimpan: " . $stmt->error);

    }

    $stmt->close();
    $conn->close();
}


// Kembali ke index.php
header("Location: index.php?menu=" . urlencode($menu));
exit();

?>