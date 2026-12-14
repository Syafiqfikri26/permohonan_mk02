<?php

// Sambungan database.
$conn = new PDO(
    "mysql:host=localhost;dbname=db_permohonan;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);


// Ambil SEMUA rekod daripada MySQL.
$sql = "SELECT id, RegNo, Nama, NoKP, Email, RoomNo
        FROM pemohon
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$rekod = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Senarai Permohonan Kamsis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <!-- Tajuk -->
    <h3 class="text-center mb-4">
        SENARAI SEMUA PERMOHONAN KAMSIS
    </h3>


    <!-- Jumlah rekod -->
    <div class="alert alert-info">
        Jumlah rekod permohonan:
        <strong><?= count($rekod) ?></strong>
    </div>


    <!-- Jadual rekod -->
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>RegNo</th>
                    <th>Nama Penuh</th>
                    <th>No. Kad Pengenalan</th>
                    <th>E-mel</th>
                    <th>RoomNo</th>
                </tr>

            </thead>


            <tbody>

                <?php if (!empty($rekod)): ?>

                    <?php foreach ($rekod as $row): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($row['id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['RegNo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['NoKP']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['RoomNo']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            Tiada rekod permohonan dijumpai.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Butang kembali -->
    <div class="mt-3">

        <a href="index.php" class="btn btn-primary">
            Kembali ke Borang
        </a>

    </div>

</div>

</body>
</html>
