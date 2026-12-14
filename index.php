<?php

// Session tamat apabila browser ditutup.
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();


// Ambil jenis paparan.
$papar = $_SESSION['active_source'] ?? 'session';


// Sediakan data.
$data = [];


// Ambil mesej ralat.
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);


// Ambil input lama jika validasi gagal.
if (isset($_SESSION['form_data'])) {

    $data = $_SESSION['form_data'];

    unset($_SESSION['form_data']);

} else {

    // PAPAR DATA SESSION.
    if ($papar === 'session') {

        $data = $_SESSION['application_data'] ?? [];

    }

    // PAPAR DATA COOKIES.
    elseif ($papar === 'cookies') {

        if (isset($_COOKIE['application_data'])) {

            $decoded = json_decode(
                $_COOKIE['application_data'],
                true
            );

            $data = is_array($decoded) ? $decoded : [];

        }

    }

    // PAPAR DATA MYSQL.
    elseif ($papar === 'mysql') {

        try {

            $pdo = new PDO(
                "mysql:host=localhost;dbname=db_permohonan_mk02;charset=utf8mb4",
                "root",
                ""
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // Ambil satu rekod terkini.
            $stmt = $pdo->query(
                "SELECT id, RegNo, Nama, NoKP, Email, RoomNo
                 FROM pemohon
                 ORDER BY id DESC
                 LIMIT 1"
            );

            $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        } catch (PDOException $e) {

            $errors['database'] =
                'Gagal mendapatkan data daripada MySQL.';

        }

    }

}


// Fungsi memaparkan nilai input.
function showData($data, $field) {

    return htmlspecialchars(
        (string)($data[$field] ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

}


// Fungsi memaparkan mesej ralat.
function showError($errors, $field) {

    if (isset($errors[$field])) {

        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars(
                $errors[$field],
                ENT_QUOTES,
                'UTF-8'
            )
            . '</div>';

    }

}


// Panggil paparan borang.
require __DIR__ . '/borang.view.php';

?>
