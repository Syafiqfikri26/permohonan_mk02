<?php
session_start();

// Sambungan database
$conn = new PDO(
    "mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Ambil semua rekod pemohon
$stmt = $conn->query("SELECT * FROM pemohon ORDER BY id DESC");
$senarai = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Senarai Permohonan Kamsis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">
        SENARAI PERMOHONAN KAMSIS
    </h2>

    <div class="card shadow p-4">

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>RegNo</th>
                        <th>Nama</th>
                        <th>No KP</th>
                        <th>Email</th>
                        <th>No Bilik</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($senarai)): ?>
                        <?php foreach ($senarai as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['RegNo']) ?></td>
                                <td><?= htmlspecialchars($row['Nama']) ?></td>
                                <td><?= htmlspecialchars($row['NoKP']) ?></td>
                                <td><?= htmlspecialchars($row['Email']) ?></td>
                                <td><?= htmlspecialchars($row['RoomNo']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Tiada rekod permohonan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

        <a href="index.php" class="btn btn-primary">
            Kembali ke Borang
        </a>

    </div>
</div>

</body>
</html>
