<?php

// Session tamat apabila browser ditutup.
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();


// Pastikan permintaan menggunakan POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


// Sambungan database.
function sambungDB(): PDO {

    $host = 'localhost';
    $dbname = 'db_permohonan_mk02';
    $username = 'root';
    $password = '';

    return new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}


// PROSES PILIHAN SESSION, COOKIES DAN MYSQL.
if (isset($_POST['source'])) {

    $source = $_POST['source'];

    if (in_array($source, ['session', 'cookies', 'mysql'], true)) {

        $_SESSION['active_source'] = $source;

    }

    header('Location: index.php');
    exit;
}


// Ambil data daripada borang.
$data = [

    'RegNo' => trim($_POST['RegNo'] ?? ''),
    'Nama' => trim($_POST['Nama'] ?? ''),
    'NoKP' => trim($_POST['NoKP'] ?? ''),
    'Email' => trim($_POST['Email'] ?? ''),
    'RoomNo' => trim($_POST['RoomNo'] ?? '')

];


// Sediakan ruang mesej ralat.
$errors = [];


// VALIDASI REGNO.
if ($data['RegNo'] === '') {

    $errors['RegNo'] = 'Sila isi nombor pendaftaran.';

}


// VALIDASI NAMA.
if ($data['Nama'] === '') {

    $errors['Nama'] = 'Sila isi nama penuh.';

}


// VALIDASI NO KP.
if ($data['NoKP'] === '') {

    $errors['NoKP'] = 'Sila isi nombor kad pengenalan.';

} elseif (!ctype_digit($data['NoKP'])) {

    $errors['NoKP'] = 'Nombor kad pengenalan mestilah angka semata-mata.';

} elseif (strlen($data['NoKP']) !== 12) {

    $errors['NoKP'] = 'Nombor kad pengenalan mestilah 12 digit.';

}


// VALIDASI EMAIL.
if ($data['Email'] === '') {

    $errors['Email'] = 'Sila isi alamat e-mel.';

} elseif (!filter_var($data['Email'], FILTER_VALIDATE_EMAIL)) {

    $errors['Email'] = 'E-mel anda tidak lengkap atau tidak sah.';

}


// VALIDASI ROOM NO.
if ($data['RoomNo'] === '') {

    $errors['RoomNo'] = 'Sila isi nombor bilik.';

}


// JIKA TERDAPAT RALAT.
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['form_data'] = $data;

    $_SESSION['active_source'] = 'session';

    header('Location: index.php');

    exit;

}


// SIMPAN DATA.
try {

    // 1. SIMPAN DALAM SESSION.
    $_SESSION['application_data'] = $data;


    // 2. SIMPAN DALAM COOKIES SELAMA 2 MINIT.
    setcookie(
        'application_data',
        json_encode($data, JSON_UNESCAPED_UNICODE),
        [
            'expires' => time() + 120,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );


    // 3. SAMBUNG KE MYSQL.
    $pdo = sambungDB();


    // SEMAK SAMA ADA REKOD SUDAH WUJUD.
    $check = $pdo->query(
        "SELECT id FROM pemohon ORDER BY id ASC LIMIT 1"
    );

    $existing = $check->fetch();


    if ($existing) {

        // JIKA REKOD SUDAH ADA, UPDATE.
        $sql = "UPDATE pemohon SET
                    RegNo = :RegNo,
                    Nama = :Nama,
                    NoKP = :NoKP,
                    Email = :Email,
                    RoomNo = :RoomNo
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $data['id'] = $existing['id'];

        $stmt->execute($data);


    } else {

        // JIKA BELUM ADA REKOD, INSERT.
        $sql = "INSERT INTO pemohon
                    (RegNo, Nama, NoKP, Email, RoomNo)
                VALUES
                    (:RegNo, :Nama, :NoKP, :Email, :RoomNo)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute($data);

    }


    // PILIH PAPARAN SESSION SELEPAS SIMPAN.
    $_SESSION['active_source'] = 'session';


    // KEMBALI KE INDEX.PHP.
    header('Location: index.php');

    exit;


} catch (PDOException $e) {

    $_SESSION['errors'] = [
        'database' => 'Data tidak dapat disimpan ke MySQL. Sila semak sambungan database.'
    ];

    $_SESSION['form_data'] = $data;

    $_SESSION['active_source'] = 'session';

    header('Location: index.php');

    exit;

}

?>
