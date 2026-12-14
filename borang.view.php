<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kamsis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- Butang Session, Cookies dan MySQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <form action="proses.php" method="POST">
            <button type="submit"
                    name="source"
                    value="session"
                    class="btn btn-primary">
                Session
            </button>
        </form>

        <form action="proses.php" method="POST">
            <button type="submit"
                    name="source"
                    value="cookies"
                    class="btn btn-success">
                Cookies
            </button>
        </form>

        <form action="proses.php" method="POST">
            <button type="submit"
                    name="source"
                    value="mysql"
                    class="btn btn-secondary">
                MySQL
            </button>
        </form>

    </div>


    <!-- Tajuk -->
    <h3 class="text-center mb-4">
        BORANG PERMOHONAN KAMSIS
    </h3>


    <!-- Paparan ralat database -->
    <?php showError($errors, 'database'); ?>


    <!-- Borang permohonan -->
    <form action="proses.php" method="POST">


        <!-- RegNo -->
        <div class="mb-3">

            <label class="form-label">
                RegNo <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="RegNo"
                   class="form-control"
                   value="<?= showData($data, 'RegNo') ?>">

            <?php showError($errors, 'RegNo'); ?>

        </div>


        <!-- Nama Penuh -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="Nama"
                   class="form-control"
                   value="<?= showData($data, 'Nama') ?>">

            <?php showError($errors, 'Nama'); ?>

        </div>


        <!-- Nombor Kad Pengenalan -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="NoKP"
                   class="form-control"
                   maxlength="12"
                   value="<?= showData($data, 'NoKP') ?>">

            <?php showError($errors, 'NoKP'); ?>

        </div>


        <!-- E-mel -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="Email"
                   class="form-control"
                   value="<?= showData($data, 'Email') ?>">

            <?php showError($errors, 'Email'); ?>

        </div>


        <!-- RoomNo -->
        <div class="mb-3">

            <label class="form-label">
                RoomNo <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="RoomNo"
                   class="form-control"
                   value="<?= showData($data, 'RoomNo') ?>">

            <?php showError($errors, 'RoomNo'); ?>

        </div>


        <!-- Butang Submit -->
        <button type="submit"
                name="submit"
                class="btn btn-primary w-100">
            Submit
        </button>

    </form>

</div>

</body>
</html>
