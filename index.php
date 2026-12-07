<?php
session_start();
require_once "database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$source = $_GET['source'] ?? 'session';

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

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

$editId = 0;

// PAPAR DATA SESSION
if ($source === 'session' && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

// PAPAR DATA COOKIES
if ($source === 'cookies' && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// PAPAR DATA MYSQL DALAM BORANG YANG SAMA
if ($source === 'mysql') {

    if (isset($_GET['edit_id'])) {

        $editId = (int)$_GET['edit_id'];

        if ($editId > 0) {
            $stmt = $conn->prepare(
                "SELECT * FROM permohonan WHERE id = ?"
            );

            $stmt->bind_param("i", $editId);
            $stmt->execute();

            $resultEdit = $stmt->get_result();

            if ($rowEdit = $resultEdit->fetch_assoc()) {
                $data = array_merge($data, $rowEdit);
            } else {
                $editId = 0;
            }

            $stmt->close();
        }

    } else {

        $resultEdit = $conn->query(
            "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
        );

        if ($rowEdit = $resultEdit->fetch_assoc()) {
            $data = array_merge($data, $rowEdit);
            $editId = (int)$rowEdit['id'];
        }
    }
}

// PAPAR SEMULA DATA JIKA VALIDATION SALAH
if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
    unset($_SESSION['old']);

    if (isset($_SESSION['old_id'])) {
        $editId = (int)$_SESSION['old_id'];
        unset($_SESSION['old_id']);
    }
}

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Latihan Industri</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white text-center py-3">

            <h3 class="mb-1">
                BORANG PERMOHONAN LATIHAN INDUSTRI
            </h3>

            <p class="mb-0">
                Sistem Pengurusan Permohonan Pelajar
            </p>

        </div>

        <div class="card-body p-4">

            <!-- MENU -->
            <h5 class="mb-3">Pilih Kaedah Penyimpanan Data</h5>

            <div class="d-flex flex-wrap gap-2 mb-4">

                <a href="index.php?source=session"
                   class="btn btn-primary">
                    Session
                </a>

                <a href="index.php?source=cookies"
                   class="btn btn-success">
                    Cookies
                </a>

                <a href="index.php?source=mysql"
                   class="btn btn-warning">
                    MySQL
                </a>

            </div>

            <div class="alert alert-info">

                <strong>Kaedah dipilih:</strong>
                <?= e(strtoupper($source)) ?>

            </div>

            <!-- MESEJ BERJAYA -->
            <?php if (isset($_GET['status'])): ?>

                <div class="alert alert-success alert-dismissible fade show">

                    <?= e($_GET['status']) ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            <?php endif; ?>

            <!-- MESEJ ERROR -->
            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <strong>Sila betulkan maklumat berikut:</strong>

                    <ul class="mb-0 mt-2">

                        <?php foreach ($errors as $error): ?>

                            <li><?= e($error) ?></li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

            <!-- BORANG -->
            <form action="proses.php" method="POST" novalidate>

                <input type="hidden"
                       name="source"
                       value="<?= e($source) ?>">

                <input type="hidden"
                       name="id"
                       value="<?= e($editId) ?>">

                <h5 class="mb-3">Maklumat Pelajar</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Penuh <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= e($data['nama']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No. Kad Pengenalan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="no_kp"
                               class="form-control"
                               value="<?= e($data['no_kp']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No. Pendaftaran Pelajar <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="no_pendaftaran"
                               class="form-control"
                               value="<?= e($data['no_pendaftaran']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Program Pengajian <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="program"
                               class="form-control"
                               value="<?= e($data['program']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= e($data['email']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            No. Telefon <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="telefon"
                               class="form-control"
                               value="<?= e($data['telefon']) ?>">

                    </div>

                </div>

                <hr>

                <h5 class="mb-3">Maklumat Syarikat</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Syarikat Dipohon <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_syarikat"
                               class="form-control"
                               value="<?= e($data['nama_syarikat']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Alamat Syarikat
                        </label>

                        <textarea name="alamat_syarikat"
                                  class="form-control"
                                  rows="2"><?= e($data['alamat_syarikat']) ?></textarea>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tarikh Mula Latihan <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tarikh_mula"
                               class="form-control"
                               value="<?= e($data['tarikh_mula']) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tarikh Tamat Latihan <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tarikh_tamat"
                               class="form-control"
                               value="<?= e($data['tarikh_tamat']) ?>">

                    </div>

                </div>

                <hr>

                <!-- BUTANG TAMBAH DAN EDIT -->

                <div class="d-flex flex-wrap gap-2">

                    <?php if ($source === 'mysql' && $editId > 0): ?>

                        <button type="submit"
                                name="action"
                                value="update"
                                class="btn btn-warning">

                            Kemaskini MySQL

                        </button>

                    <?php else: ?>

                        <button type="submit"
                                name="action"
                                value="add"
                                class="btn btn-primary">

                            Tambah

                        </button>

                    <?php endif; ?>

                    <button type="reset"
                            class="btn btn-secondary">

                        Kosongkan Borang

                    </button>

                </div>

            </form>

            <!-- BUTANG PADAM -->

            <?php if ($source !== 'mysql' || $editId > 0): ?>

                <form action="proses.php"
                      method="POST"
                      class="mt-2"
                      onsubmit="return confirm('Anda pasti mahu padam data ini?');">

                    <input type="hidden"
                           name="source"
                           value="<?= e($source) ?>">

                    <input type="hidden"
                           name="action"
                           value="delete">

                    <input type="hidden"
                           name="id"
                           value="<?= e($editId) ?>">

                    <button type="submit"
                            class="btn btn-danger">

                        Padam Data

                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>