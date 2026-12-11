<?php

session_start();

include('../../config/connection.php');

// Cek apakah peserta sudah login
if (!isset($_SESSION['id_peserta'])) {
    header('Location: login.php');
    exit;
}

$idPeserta = (int) $_SESSION['id_peserta'];

// Ambil data peserta dan status pendaftaran
$query = mysqli_query($conn, "
    SELECT
        s.Id_Identitas_anak_asuh,
        s.Nama_Peserta_Didik,
        s.NIK,
        s.Tanggal_Lahir,
        s.Kriteria,

        a.id_administrasi,
        a.nomor_pendaftaran,
        a.tanggal_daftar,
        a.status_pendaftaran,
        a.keterangan

    FROM identitas_anak_asuh s

    LEFT JOIN administrasi a
        ON s.Id_Identitas_anak_asuh = a.id_identitas_anak_asuh

    WHERE s.Id_Identitas_anak_asuh = '$idPeserta'

    ORDER BY a.id_administrasi DESC

    LIMIT 1

") or die(mysqli_error($conn));

if (mysqli_num_rows($query) == 0) {
    die("Data peserta tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

// Status
$status = $data['status_pendaftaran'];

if ($status == 'diterima') {

    $badge = 'success';
    $icon = 'fa-check-circle';
    $judul = 'Pendaftaran Diterima';
    $pesan = 'Selamat! Pendaftaran calon anak asuh Anda telah diterima.';

} elseif ($status == 'ditolak') {

    $badge = 'danger';
    $icon = 'fa-times-circle';
    $judul = 'Pendaftaran Ditolak';
    $pesan = 'Mohon maaf, pendaftaran calon anak asuh Anda belum dapat diterima.';

} else {

    $badge = 'warning';
    $icon = 'fa-clock';
    $judul = 'Pendaftaran Sedang Diproses';
    $pesan = 'Pendaftaran Anda masih dalam proses pemeriksaan oleh pihak MCC-LKSA Muhammadiyah Ajibarang.';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Status Pendaftaran - MCC-LKSA Muhammadiyah Ajibarang</title>

    <link rel="icon"
          type="image/png"
          href="../../assets/img/avatar/panama.png">

    <link rel="stylesheet"
          href="../../assets/bootstrap-4/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="../../assets/fontawesome/css/all.min.css">

    <style>

        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .container-status {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .status-card {
            width: 100%;
            max-width: 750px;
            background: #ffffff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.10);
        }

        .logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .title {
            color: #1E3A8A;
            font-weight: 700;
        }

        .status-box {
            margin-top: 25px;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
        }

        .status-box i {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .status-box h3 {
            font-weight: 700;
        }

        .info-table {
            margin-top: 30px;
        }

        .info-table td {
            padding: 10px;
        }

        .btn-primary {
            background: #1E3A8A;
            border-color: #1E3A8A;
        }

        .btn-primary:hover {
            background: #163276;
            border-color: #163276;
        }

    </style>

</head>

<body>

<div class="container-status">

    <div class="status-card">

        <div class="text-center">

            <img
                src="../../assets/img/avatar/panama.png"
                alt="Logo MCC-LKSA Muhammadiyah Ajibarang"
                class="logo">

            <h2 class="title">
                Status Pendaftaran
            </h2>

            <p class="text-muted">
                MCC-LKSA Muhammadiyah Ajibarang
            </p>

        </div>


        <!-- STATUS -->

        <div class="alert alert-<?= $badge; ?> status-box">

            <i class="fas <?= $icon; ?>"></i>

            <h3>
                <?= $judul; ?>
            </h3>

            <p class="mb-0">
                <?= $pesan; ?>
            </p>

        </div>


        <!-- DATA PESERTA -->

        <div class="info-table">

            <table class="table table-bordered">

                <tr>

                    <td width="40%">
                        <strong>Nama Peserta</strong>
                    </td>

                    <td>
                        <?= htmlspecialchars($data['Nama_Peserta_Didik']); ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>NIK</strong>
                    </td>

                    <td>
                        <?= htmlspecialchars($data['NIK']); ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>No. Pendaftaran</strong>
                    </td>

                    <td>
                        <?= !empty($data['nomor_pendaftaran'])
                            ? htmlspecialchars($data['nomor_pendaftaran'])
                            : '-'; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>Kriteria</strong>
                    </td>

                    <td>
                        <?= !empty($data['Kriteria'])
                            ? htmlspecialchars($data['Kriteria'])
                            : '-'; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>Tanggal Daftar</strong>
                    </td>

                    <td>
                        <?= !empty($data['tanggal_daftar'])
                            ? htmlspecialchars($data['tanggal_daftar'])
                            : '-'; ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>Status</strong>
                    </td>

                    <td>

                        <?php if ($status == 'diterima') { ?>

                            <span class="badge badge-success">
                                Diterima
                            </span>

                        <?php } elseif ($status == 'ditolak') { ?>

                            <span class="badge badge-danger">
                                Ditolak
                            </span>

                        <?php } else { ?>

                            <span class="badge badge-warning">
                                Menunggu
                            </span>

                        <?php } ?>

                    </td>

                </tr>

                <?php if (!empty($data['keterangan'])) { ?>

                <tr>

                    <td>
                        <strong>Keterangan</strong>
                    </td>

                    <td>
                        <?= nl2br(htmlspecialchars($data['keterangan'])); ?>
                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>


        <!-- TOMBOL -->

        <div class="text-center mt-4">

            <?php if (!empty($data['id_administrasi'])) : ?>

            <a
                href="../cetak/index.php?id=<?= (int) $data['id_administrasi']; ?>"
                class="btn btn-success mr-2">

                <i class="fas fa-print mr-1"></i>

                Cetak Bukti Pendaftaran

            </a>

            <?php endif; ?>

            <a
                href="login.php"
                class="btn btn-primary">

                <i class="fas fa-sign-out-alt mr-1"></i>

                Keluar

            </a>

        </div>

    </div>

</div>

</body>

</html>