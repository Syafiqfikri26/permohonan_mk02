<?php

// Session tamat apabila browser ditutup.
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();


// Sambungan database.
function connectDB() {

    $conn = new PDO(
        "mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4",
        "root",
        ""
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    return $conn;
}


// BUTANG SESSION, COOKIES DAN MYSQL
if (isset($_POST['source'])) {

    $source = $_POST['source'];

    if (in_array($source, ['session', 'cookies', 'mysql'], true)) {

        $_SESSION['active_source'] = $source;

    }

    unset($_SESSION['errors'], $_SESSION['form_data']);

    header("Location: index.php");
    exit();
}


// Pastikan borang dihantar melalui Submit.
if (!isset($_POST['submit'])) {

    header("Location: index.php");
    exit();

}


// AMBIL DATA BORANG
$RegNo = trim($_POST['RegNo'] ?? '');
$Nama = trim($_POST['Nama'] ?? '');
$NoKP = trim($_POST['NoKP'] ?? '');
$Email = trim($_POST['Email'] ?? '');
$RoomNo = trim($_POST['RoomNo'] ?? '');


// Simpan semua data dalam array.
$data = [
    'RegNo' => $RegNo,
    'Nama' => $Nama,
    'NoKP' => $NoKP,
    'Email' => $Email,
    'RoomNo' => $RoomNo
];


// VALIDASI
$errors = [];


// Validasi RegNo.
if ($RegNo === '') {

    $errors['RegNo'] = "Sila isi nombor pendaftaran.";

}


// Validasi Nama.
if ($Nama === '') {

    $errors['Nama'] = "Sila isi nama penuh.";

}


// Validasi NoKP.
if ($NoKP === '') {

    $errors['NoKP'] = "Sila isi nombor kad pengenalan.";

} elseif (!ctype_digit($NoKP)) {

    $errors['NoKP'] = "Nombor kad pengenalan mestilah angka semata-mata.";

} elseif (strlen($NoKP) !== 12) {

    $errors['NoKP'] = "Nombor kad pengenalan mestilah 12 digit.";

}


// Validasi Email.
if ($Email === '') {

    $errors['Email'] = "Sila isi alamat e-mel.";

} elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {

    $errors['Email'] = "E-mel anda tidak lengkap.";

}


// Validasi RoomNo.
if ($RoomNo === '') {

    $errors['RoomNo'] = "Sila isi nombor bilik.";

}


// JIKA ADA RALAT
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['form_data'] = $data;

    $_SESSION['active_source'] = 'session';

    header("Location: index.php");
    exit();

}


// SIMPAN DATA
try {

    $conn = connectDB();


    // MYSQL SENTIASA INSERT REKOD BAHARU.
    $stmt = $conn->prepare(
        "INSERT INTO pemohon
        (RegNo, Nama, NoKP, Email, RoomNo)
        VALUES
        (:RegNo, :Nama, :NoKP, :Email, :RoomNo)"
    );


    $stmt->execute([

        ':RegNo' => $RegNo,

        ':Nama' => $Nama,

        ':NoKP' => $NoKP,

        ':Email' => $Email,

        ':RoomNo' => $RoomNo

    ]);


    // SIMPAN DATA DALAM SESSION.
    $_SESSION['application_data'] = $data;


    // SIMPAN DATA DALAM COOKIES SELAMA 120 SAAT.
    setcookie(
        'application_data',
        json_encode($data),
        [
            'expires' => time() + 120,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );


    // Selepas Submit, paparkan data Session.
    $_SESSION['active_source'] = 'session';


    // Kosongkan mesej ralat.
    unset($_SESSION['errors'], $_SESSION['form_data']);


    // Kembali ke index.php.
    header("Location: index.php");
    exit();


} catch (PDOException $e) {

    $_SESSION['errors'] = [
        'database' => "Gagal menyimpan data ke MySQL: " . $e->getMessage()
    ];

    $_SESSION['form_data'] = $data;

    $_SESSION['active_source'] = 'session';

    header("Location: index.php");
    exit();

}

?>
