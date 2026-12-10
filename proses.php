<?php
// Session cookie tamat apabila sesi browser berakhir.
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Sambungan ke database.
function connectDB() {
    $conn = new PDO(
        "mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4",
        "root",
        ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

// Butang Session, Cookies dan MySQL hanya menukar sumber paparan.
if (isset($_POST['source'])) {
    $source = $_POST['source'];

    if (in_array($source, ['session', 'cookies', 'mysql'], true)) {
        $_SESSION['active_source'] = $source;
    }

    unset($_SESSION['errors'], $_SESSION['form_data']);
    header("Location: index.php");
    exit();
}

// Pastikan permintaan datang daripada butang Submit.
if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit();
}

// Ambil data borang.
$RegNo = trim($_POST['RegNo'] ?? '');
$Nama = trim($_POST['Nama'] ?? '');
$NoKP = trim($_POST['NoKP'] ?? '');
$Email = trim($_POST['Email'] ?? '');
$RoomNo = trim($_POST['RoomNo'] ?? '');

$data = [
    'RegNo' => $RegNo,
    'Nama' => $Nama,
    'NoKP' => $NoKP,
    'Email' => $Email,
    'RoomNo' => $RoomNo
];

$errors = [];

// Validasi RegNo.
if ($RegNo === '') {
    $errors['RegNo'] = "Sila isi nombor pendaftaran.";
}

// Validasi nama.
if ($Nama === '') {
    $errors['Nama'] = "Sila isi nama penuh.";
}

// Validasi nombor kad pengenalan.
if ($NoKP === '') {
    $errors['NoKP'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($NoKP)) {
    $errors['NoKP'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($NoKP) !== 12) {
    $errors['NoKP'] = "Nombor kad pengenalan mestilah 12 digit.";
}

// Validasi e-mel.
if ($Email === '') {
    $errors['Email'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    $errors['Email'] = "E-mel anda tidak lengkap.";
}

// Validasi RoomNo.
if ($RoomNo === '') {
    $errors['RoomNo'] = "Sila isi nombor bilik.";
}

// Jika ada ralat, jangan simpan data.
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $data;
    $_SESSION['active_source'] = 'session';

    header("Location: index.php");
    exit();
}

try {
    $conn = connectDB();

    // Semak sama ada rekod tunggal (id = 1) sudah wujud.
    $check = $conn->prepare("SELECT id FROM pemohon WHERE id = 1");
    $check->execute();

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        // Rekod wujud: UPDATE rekod yang sama.
        $stmt = $conn->prepare(
            "UPDATE pemohon
             SET RegNo = :RegNo,
                 Nama = :Nama,
                 NoKP = :NoKP,
                 Email = :Email,
                 RoomNo = :RoomNo
             WHERE id = 1"
        );
    } else {
        // Kali pertama: INSERT rekod id = 1.
        $stmt = $conn->prepare(
            "INSERT INTO pemohon (id, RegNo, Nama, NoKP, Email, RoomNo)
             VALUES (1, :RegNo, :Nama, :NoKP, :Email, :RoomNo)"
        );
    }

    $stmt->execute([
        ':RegNo' => $RegNo,
        ':Nama' => $Nama,
        ':NoKP' => $NoKP,
        ':Email' => $Email,
        ':RoomNo' => $RoomNo
    ]);

    // Simpan data dalam Session.
    $_SESSION['application_data'] = $data;

    // Simpan data dalam Cookies selama 120 saat.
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

    // Selepas simpan, paparkan semula data daripada Session.
    $_SESSION['active_source'] = 'session';
    unset($_SESSION['errors'], $_SESSION['form_data']);

    header("Location: index.php");
    exit();

} catch (PDOException $e) {

    $_SESSION['errors'] = [
        'database' => "MYSQL ERROR: " . $e->getMessage()
    ];

    $_SESSION['form_data'] = $data;
    $_SESSION['active_source'] = 'session';

    header("Location: index.php");
    exit();
}
