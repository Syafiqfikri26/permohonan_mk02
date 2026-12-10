<?php
// Session cookie tamat apabila sesi browser berakhir.
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Ambil dan kosongkan mesej ralat selepas dipaparkan.
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

$source = $_SESSION['active_source'] ?? 'session';
$data = [];

// Data borang yang dihantar semula selepas validasi gagal.
if (isset($_SESSION['form_data'])) {
    $data = $_SESSION['form_data'];
    unset($_SESSION['form_data']);
} else {
    // Ambil data hanya daripada sumber yang dipilih.
    if ($source === 'session') {
        $data = $_SESSION['application_data'] ?? [];
    } elseif ($source === 'cookies') {
        if (isset($_COOKIE['application_data'])) {
            $decoded = json_decode($_COOKIE['application_data'], true);
            $data = is_array($decoded) ? $decoded : [];
        }
    } elseif ($source === 'mysql') {
        try {
            $conn = new PDO(
                "mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4",
                "root",
                ""
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT RegNo, Nama, NoKP, Email, RoomNo FROM pemohon WHERE id = 1");
            $stmt->execute();
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            $data = $record ?: [];
        } catch (PDOException $e) {
            $errors['database'] = "Gagal mendapatkan data daripada MySQL.";
        }
    }
}

// Lindungi paparan daripada HTML yang dimasukkan pengguna.
function showData($data, $field) {
    return htmlspecialchars($data[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function showError($errors, $field) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8')
            . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">
        <form action="proses.php" method="POST">
            <button type="submit" name="source" value="session" class="btn btn-primary">Session</button>
        </form>

        <form action="proses.php" method="POST">
            <button type="submit" name="source" value="cookies" class="btn btn-success">Cookies</button>
        </form>

        <form action="proses.php" method="POST">
            <button type="submit" name="source" value="mysql" class="btn btn-secondary">MySQL</button>
        </form>
    </div>

    <h3 class="text-center mb-4">BORANG PERMOHONAN KAMSIS</h3>

    <form action="proses.php" method="POST">
        <div class="mb-3">
            <label class="form-label">RegNo <span class="text-danger">*</span></label>
            <input type="text" name="RegNo" class="form-control" value="<?= showData($data, 'RegNo') ?>">
            <?php showError($errors, 'RegNo'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" name="Nama" class="form-control" value="<?= showData($data, 'Nama') ?>">
            <?php showError($errors, 'Nama'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="NoKP" class="form-control" value="<?= showData($data, 'NoKP') ?>">
            <?php showError($errors, 'NoKP'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" name="Email" class="form-control" value="<?= showData($data, 'Email') ?>">
            <?php showError($errors, 'Email'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">RoomNo <span class="text-danger">*</span></label>
            <input type="text" name="RoomNo" class="form-control" value="<?= showData($data, 'RoomNo') ?>">
            <?php showError($errors, 'RoomNo'); ?>
        </div>

        <?php showError($errors, 'database'); ?>

        <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
    </form>

</div>
</body>
</html>
