<?php
session_start();
require_once "database.php";

function kembali($source, $mesej = "") {
    $url = "index.php?source=" . urlencode($source);

    if ($mesej !== "") {
        $url .= "&status=" . urlencode($mesej);
    }

    header("Location: " . $url);
    exit;
}

$source = $_POST['source'] ?? 'session';
$action = $_POST['action'] ?? '';

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

// PADAM DATA
if ($action === 'delete') {

    if ($source === 'session') {
        unset($_SESSION['permohonan']);
        kembali($source, 'Data Session berjaya dipadam.');
    }

    if ($source === 'cookies') {
        setcookie('permohonan', '', time() - 3600, '/');
        unset($_COOKIE['permohonan']);
        kembali($source, 'Data Cookies berjaya dipadam.');
    }

    if ($source === 'mysql') {
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $stmt = $conn->prepare(
                "DELETE FROM permohonan WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }

        kembali($source, 'Data MySQL berjaya dipadam.');
    }
}

// TAMBAH DAN KEMASKINI
if ($action === 'add' || $action === 'update') {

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

    // VALIDATION
    $errors = [];

    $required = [
        'nama' => 'Nama penuh',
        'no_kp' => 'No. kad pengenalan',
        'no_pendaftaran' => 'No. pendaftaran pelajar',
        'program' => 'Program pengajian',
        'email' => 'Email',
        'telefon' => 'No. telefon',
        'nama_syarikat' => 'Nama syarikat',
        'tarikh_mula' => 'Tarikh mula latihan',
        'tarikh_tamat' => 'Tarikh tamat latihan'
    ];

    foreach ($required as $field => $label) {
        if ($data[$field] === '') {
            $errors[] = "$label wajib diisi.";
        }
    }

    if (
        $data['email'] !== '' &&
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = "Format email tidak sah.";
    }

    if (
        $data['tarikh_mula'] !== '' &&
        $data['tarikh_tamat'] !== '' &&
        $data['tarikh_mula'] > $data['tarikh_tamat']
    ) {
        $errors[] = "Tarikh tamat mesti selepas tarikh mula.";
    }

    // SIMPAN INPUT JIKA SALAH
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $data;

        if ($source === 'mysql' && isset($_POST['id'])) {
            $_SESSION['old_id'] = (int)$_POST['id'];
        }

        kembali($source);
    }

    // SESSION
    if ($source === 'session') {
        $_SESSION['permohonan'] = $data;
        kembali($source, 'Data berjaya disimpan dalam Session.');
    }

    // COOKIES
    if ($source === 'cookies') {
        setcookie(
            'permohonan',
            json_encode($data),
            time() + (86400 * 30),
            '/'
        );

        kembali($source, 'Data berjaya disimpan dalam Cookies.');
    }

    // MYSQL
    if ($source === 'mysql') {

        $id = (int)($_POST['id'] ?? 0);

        if ($action === 'update' && $id > 0) {

            $stmt = $conn->prepare(
                "UPDATE permohonan SET
                nama=?,
                no_kp=?,
                no_pendaftaran=?,
                program=?,
                email=?,
                telefon=?,
                nama_syarikat=?,
                alamat_syarikat=?,
                tarikh_mula=?,
                tarikh_tamat=?
                WHERE id=?"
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

            kembali($source, 'Data MySQL berjaya dikemaskini.');

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO permohonan
                (
                    nama,
                    no_kp,
                    no_pendaftaran,
                    program,
                    email,
                    telefon,
                    nama_syarikat,
                    alamat_syarikat,
                    tarikh_mula,
                    tarikh_tamat
                )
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

            kembali($source, 'Data berjaya disimpan dalam MySQL.');
        }
    }
}

kembali($source, 'Permintaan tidak sah.');
?> 