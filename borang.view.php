<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Akses Makmal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #fff0f5;">

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4 border-0">

                <div class="d-flex justify-content-end gap-2 mb-3">

                    <button type="submit" form="borang"
                        name="papar" value="session"
                        formnovalidate
                        class="btn text-white"
                        style="background-color: #d98fa5;">
                        Session
                    </button>

                    <button type="submit" form="borang"
                        name="papar" value="cookies"
                        formnovalidate
                        class="btn text-white"
                        style="background-color: #d98fa5;">
                        Cookies
                    </button>

                    <button type="submit" form="borang"
                        name="papar" value="mysql"
                        formnovalidate
                        class="btn text-white"
                        style="background-color: #d98fa5;">
                        MySQL
                    </button>

                </div>

                <h3 class="text-center mb-4" style="color: #c46f8b;">
                    Borang Permohonan Akses Makmal Komputer
                </h3>

                <p class="text-center text-muted">
                    Di Luar Waktu Akademik
                </p>

                <?php if ($message != "") { ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <form id="borang" action="proses.php" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Nama <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama anda"
                            value="<?php echo htmlspecialchars($nama); ?>">

                        <?php if (isset($errors['nama'])) { ?>
                            <div class="text-danger small">
                                <?php echo htmlspecialchars($errors['nama']); ?>
                            </div>
                        <?php } ?>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email anda"
                            value="<?php echo htmlspecialchars($email); ?>">

                        <?php if (isset($errors['email'])) { ?>
                            <div class="text-danger small">
                                <?php echo htmlspecialchars($errors['email']); ?>
                            </div>
                        <?php } ?>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Tujuan Permohonan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="tujuan"
                            class="form-control"
                            placeholder="Masukkan tujuan permohonan"
                            value="<?php echo htmlspecialchars($tujuan); ?>">

                        <?php if (isset($errors['tujuan'])) { ?>
                            <div class="text-danger small">
                                <?php echo htmlspecialchars($errors['tujuan']); ?>
                            </div>
                        <?php } ?>

                    </div>

                    <button type="submit"
                        name="submit"
                        class="btn w-100 text-white"
                        style="background-color: #d98fa5;">
                        Submit
                    </button>

                </form>

            </div>

        </div>
    </div>

</div>

</body>
</html>