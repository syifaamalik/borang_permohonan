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

        <div class="card-body p-4">

            <!-- TIGA BUTTON DI KANAN ATAS -->
            <div class="d-flex justify-content-end gap-2 mb-4">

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

            <!-- TAJUK BORANG -->
            <h3 class="text-center mb-4">
                BORANG PERMOHONAN LATIHAN INDUSTRI
            </h3>

            <form action="proses.php" method="POST" novalidate>

                <input type="hidden" name="source"
                       value="<?= e($source) ?>">

                <!-- NAMA -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['nama']) ?>">

                    <?php if (isset($errors['nama'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['nama']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- NO KP -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Kad Pengenalan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_kp"
                           class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['no_kp']) ?>">

                    <?php if (isset($errors['no_kp'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['no_kp']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- NO PENDAFTARAN -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Pendaftaran Pelajar <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_pendaftaran"
                           class="form-control <?= isset($errors['no_pendaftaran']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['no_pendaftaran']) ?>">

                    <?php if (isset($errors['no_pendaftaran'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['no_pendaftaran']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- PROGRAM -->
                <div class="mb-3">

                    <label class="form-label">
                        Program Pengajian <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="program"
                           class="form-control <?= isset($errors['program']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['program']) ?>">

                    <?php if (isset($errors['program'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['program']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- EMAIL -->
                <div class="mb-3">

                    <label class="form-label">
                        E-mel <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['email']) ?>">

                    <?php if (isset($errors['email'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['email']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- TELEFON -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="telefon"
                           class="form-control <?= isset($errors['telefon']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['telefon']) ?>">

                    <?php if (isset($errors['telefon'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['telefon']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- SYARIKAT -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Syarikat Dipohon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_syarikat"
                           class="form-control <?= isset($errors['nama_syarikat']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['nama_syarikat']) ?>">

                    <?php if (isset($errors['nama_syarikat'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['nama_syarikat']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- ALAMAT -->
                <div class="mb-3">

                    <label class="form-label">
                        Alamat Syarikat
                    </label>

                    <textarea name="alamat_syarikat"
                              class="form-control"
                              rows="3"><?= e($data['alamat_syarikat']) ?></textarea>

                </div>

                <!-- TARIKH MULA -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Mula Latihan <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_mula"
                           class="form-control <?= isset($errors['tarikh_mula']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['tarikh_mula']) ?>">

                    <?php if (isset($errors['tarikh_mula'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['tarikh_mula']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- TARIKH TAMAT -->
                <div class="mb-4">

                    <label class="form-label">
                        Tarikh Tamat Latihan <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_tamat"
                           class="form-control <?= isset($errors['tarikh_tamat']) ? 'is-invalid' : '' ?>"
                           value="<?= e($data['tarikh_tamat']) ?>">

                    <?php if (isset($errors['tarikh_tamat'])): ?>
                        <div class="text-danger small">
                            <?= e($errors['tarikh_tamat']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- SATU BUTTON SUBMIT -->
                <div class="text-center">

                    <button type="submit" class="btn btn-primary px-5">
                        Submit
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>