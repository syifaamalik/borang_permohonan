<?php
session_start();

$menu = $_GET['menu'] ?? 'session';

if (!in_array($menu, ['session', 'cookies', 'mysql'])) {
    $menu = 'session';
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$message = $_SESSION['message'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['message']);

function oldValue($name, $old) {
    return htmlspecialchars($old[$name] ?? '', ENT_QUOTES, 'UTF-8');
}

function invalidClass($name, $errors) {
    return isset($errors[$name]) ? 'is-invalid' : '';
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Kerja Hi-Tech SDN BHD </title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Menu -->
            <div class="text-end mb-4">

                <a href="?menu=session">[ Session ]</a>

                <a href="?menu=cookies" class="ms-2">[ Cookies ]</a>

                <a href="?menu=mysql" class="ms-2">[ MySQL ]</a>

            </div>

            <!-- Tajuk -->
            <h3 class="text-center mb-4">
                Borang Permohonan Kerja
            </h3>

            <!-- Mesej berjaya -->
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Borang -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="proses.php" method="POST">

                        <input type="hidden" name="menu"
                               value="<?php echo $menu; ?>">

                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nama"
                                class="form-control <?php echo invalidClass('nama', $errors); ?>"
                                value="<?php echo oldValue('nama', $old); ?>"
                                placeholder="Masukkan nama penuh">

                            <div class="invalid-feedback">
                                <?php echo $errors['nama'] ?? ''; ?>
                            </div>

                        </div>

                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>

                            <input type="email"
                                name="email"
                                class="form-control <?php echo invalidClass('email', $errors); ?>"
                                value="<?php echo oldValue('email', $old); ?>"
                                placeholder="Masukkan email">

                            <div class="invalid-feedback">
                                <?php echo $errors['email'] ?? ''; ?>
                            </div>

                        </div>

                        <!-- Telefon -->
                        <div class="mb-3">

                            <label class="form-label">
                                No. Telefon <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="telefon"
                                class="form-control <?php echo invalidClass('telefon', $errors); ?>"
                                value="<?php echo oldValue('telefon', $old); ?>"
                                placeholder="Masukkan nombor telefon">

                            <div class="invalid-feedback">
                                <?php echo $errors['telefon'] ?? ''; ?>
                            </div>

                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Submit
                        </button>

                    </form>

                </div>
            </div>

</body>
</html>