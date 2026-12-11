<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../../config/connection.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Data pendaftaran tidak ditemukan.");
}

$sql = "SELECT
            a.id_administrasi,
            a.nomor_pendaftaran,
            a.tanggal_daftar,
            a.status_pendaftaran,
            a.keterangan,
            a.alasan_mendaftar,

            s.Id_Identitas_anak_asuh,
            s.NIK,
            s.No_KK,
            s.Kriteria,
            s.Nama_Panggilan,
            s.Nama_Peserta_Didik,
            s.Tempat_Lahir,
            s.Tanggal_Lahir,
            s.Jenis_Kelamin,
            s.Agama,
            s.Alamat_Tinggal,
            s.Provinsi_Tinggal,
            s.Kab_Kota_Tinggal,
            s.Kec_Tinggal,
            s.Kelurahan_Tinggal,
            s.Kode_POS,
            s.Status_Anak,
            s.Anak_Ke,
            s.Jml_Saudara,
            s.Riwayat_Penyakit,

            o.Nama_Ayah,
            o.Status_Ayah,
            o.Telepon_Ayah,
            o.Pendidikan_Terakhir_Ayah,
            o.Pekerjaan_Ayah,
            o.Penghasilan_Ayah,
            o.Alamat_Ayah,

            o.Nama_Ibu,
            o.Status_Ibu,
            o.Telepon_Ibu,
            o.Pendidikan_Terakhir_Ibu,
            o.Pekerjaan_Ibu,
            o.Penghasilan_Ibu,
            o.Alamat_Ibu,

            o.Nama_Wali,
            o.Status_Wali,
            o.Telepon_Wali,
            o.Pendidikan_Terakhir_Wali,
            o.Pendidikan_Terakhir_Wali,
            o.Pekerjaan_Wali,
            o.Penghasilan_Wali,
            o.Alamat_Wali

        FROM administrasi a

        INNER JOIN identitas_anak_asuh s
            ON a.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh

        LEFT JOIN orang_tua_wali o
            ON s.Id_Identitas_anak_asuh = o.Id_Identitas_anak_asuh

        WHERE a.id_administrasi = $id

        LIMIT 1";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

if (mysqli_num_rows($query) == 0) {
    die("Data pendaftaran tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

function e($value)
{
    return htmlspecialchars($value ?? '-', ENT_QUOTES, 'UTF-8');
}

$isAdmin = isset($_SESSION['idne']);

if ($isAdmin) {
    $title = "Cetak Formulir";
    require("../template/header.php");
} else {
?>
<!DOCTYPE html>
<html lang="id">

<head>

<link
    rel="icon"
    type="image/png"
    href="../../assets/img/avatar/panama.png"
>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Formulir Pendaftaran - <?= e($data['nomor_pendaftaran']); ?>
    </title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
            color: #222;
        }
    </style>

</head>

<body>
<?php } ?>

    <style>

        .cetak-formulir {
            font-family: Arial, Helvetica, sans-serif;
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 35px;
            color: #222;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
        }

        .cetak-formulir * {
            box-sizing: border-box;
        }

        .cetak-formulir .formulir-header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .cetak-formulir .formulir-header h1 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .cetak-formulir .formulir-header h2 {
            margin: 5px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .cetak-formulir .formulir-header p {
            margin: 5px 0;
            font-size: 13px;
        }

        .cetak-formulir .judul {
            text-align: center;
            margin: 25px 0 20px;
        }

        .cetak-formulir .judul h3 {
            margin: 0;
            text-decoration: underline;
            font-size: 18px;
            font-weight: bold;
        }

        .cetak-formulir .judul p {
            margin-top: 5px;
            font-size: 13px;
        }

        .cetak-formulir .section-title {
            background: #eeeeee;
            padding: 9px 12px;
            font-weight: bold;
            margin-top: 20px;
            border: 1px solid #ccc;
        }

        .cetak-formulir table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        .cetak-formulir table td,
        .cetak-formulir table th {
            border: 1px solid #ccc;
            padding: 8px 10px;
            font-size: 13px;
            vertical-align: top;
        }

        .cetak-formulir .label {
            width: 30%;
            font-weight: bold;
            background: #fafafa;
        }

        .cetak-formulir .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
        }

        .cetak-formulir .menunggu {
            background: #ffc107;
            color: #000;
        }

        .cetak-formulir .diterima {
            background: #28a745;
            color: white;
        }

        .cetak-formulir .ditolak {
            background: #dc3545;
            color: white;
        }

        .cetak-formulir .tanda-tangan {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }

        .cetak-formulir .ttd {
            width: 250px;
            text-align: center;
        }

        .cetak-formulir .ttd-space {
            height: 80px;
        }

        .cetak-formulir .button-area {
            text-align: center;
            margin-top: 30px;
        }

        .cetak-formulir .btn-print {
            background: #435ebe;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .cetak-formulir .btn-print:hover {
            background: #3349a0;
        }

        .cetak-formulir .btn-back {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            margin-right: 8px;
        }

        .cetak-formulir .btn-back:hover {
            background: #157347;
            color: white;
        }

        @media print {

            .main-navbar,
            .main-sidebar,
            .main-footer,
            .section-header,
            .button-area {
                display: none !important;
            }

            .main-content {
                padding: 0 !important;
                margin: 0 !important;
            }

            .section,
            .section-body,
            .card,
            .card-body {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .cetak-formulir {
                box-shadow: none !important;
                max-width: 100% !important;
                padding: 20px !important;
            }

        }

    </style>

<?php if ($isAdmin): ?>
<section class="section">
    <div class="section-header">
        <h1>Cetak Formulir Pendaftaran</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="tampilData.php">Cetak Formulir</a></div>
            <div class="breadcrumb-item active"><?= e($data['nomor_pendaftaran']); ?></div>
        </div>
    </div>
    <div class="section-body">
<?php endif; ?>

<div class="cetak-formulir">

    <div class="formulir-header">

        <h1>MCC-LKSA Muhammadiyah Ajibarang</h1>

        <h2>Formulir Pendaftaran Calon Anak Asuh</h2>

        <p>
            Sistem Informasi MCC-LKSA Muhammadiyah Ajibarang
        </p>

    </div>


    <div class="judul">

        <h3>DATA PENDAFTARAN</h3>

        <p>
            Nomor Pendaftaran:
            <strong><?= e($data['nomor_pendaftaran']); ?></strong>
        </p>

    </div>


    <!-- DATA PENDAFTARAN -->

    <div class="section-title">
        A. Informasi Pendaftaran
    </div>

    <table>

        <tr>
            <td class="label">Nomor Pendaftaran</td>
            <td><?= e($data['nomor_pendaftaran']); ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Pendaftaran</td>
            <td><?= e($data['tanggal_daftar']); ?></td>
        </tr>

        <tr>
            <td class="label">Kriteria</td>
            <td><?= e($data['Kriteria']); ?></td>
        </tr>

        <tr>
            <td class="label">Status Pendaftaran</td>

            <td>

                <?php

                $status = $data['status_pendaftaran'];

                if ($status == 'diterima') {

                    echo '<span class="status diterima">Diterima</span>';

                } elseif ($status == 'ditolak') {

                    echo '<span class="status ditolak">Ditolak</span>';

                } else {

                    echo '<span class="status menunggu">Menunggu</span>';

                }

                ?>

            </td>

        </tr>

        <tr>
            <td class="label">Alasan Mendaftar</td>
            <td><?= nl2br(e($data['alasan_mendaftar'])); ?></td>
        </tr>

        <tr>
            <td class="label">Keterangan</td>
            <td><?= nl2br(e($data['keterangan'])); ?></td>
        </tr>

    </table>


    <!-- DATA CALON ANAK ASUH -->

    <div class="section-title">
        B. Identitas Calon Anak Asuh
    </div>

    <table>

        <tr>
            <td class="label">Nama Lengkap</td>
            <td><?= e($data['Nama_Peserta_Didik']); ?></td>
        </tr>

        <tr>
            <td class="label">Nama Panggilan</td>
            <td><?= e($data['Nama_Panggilan']); ?></td>
        </tr>

        <tr>
            <td class="label">NIK</td>
            <td><?= e($data['NIK']); ?></td>
        </tr>

        <tr>
            <td class="label">Nomor KK</td>
            <td><?= e($data['No_KK']); ?></td>
        </tr>

        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td>
                <?= e($data['Tempat_Lahir']); ?>,
                <?= e($data['Tanggal_Lahir']); ?>
            </td>
        </tr>

        <tr>
            <td class="label">Jenis Kelamin</td>
            <td><?= e($data['Jenis_Kelamin']); ?></td>
        </tr>

        <tr>
            <td class="label">Agama</td>
            <td><?= e($data['Agama']); ?></td>
        </tr>

        <tr>
            <td class="label">Status Anak</td>
            <td><?= e($data['Status_Anak']); ?></td>
        </tr>

        <tr>
            <td class="label">Anak Ke</td>
            <td><?= e($data['Anak_Ke']); ?></td>
        </tr>

        <tr>
            <td class="label">Jumlah Saudara</td>
            <td><?= e($data['Jml_Saudara']); ?></td>
        </tr>

        <tr>
            <td class="label">Alamat Tinggal</td>
            <td><?= nl2br(e($data['Alamat_Tinggal'])); ?></td>
        </tr>

        <tr>
            <td class="label">Provinsi</td>
            <td><?= e($data['Provinsi_Tinggal']); ?></td>
        </tr>

        <tr>
            <td class="label">Kabupaten/Kota</td>
            <td><?= e($data['Kab_Kota_Tinggal']); ?></td>
        </tr>

        <tr>
            <td class="label">Kecamatan</td>
            <td><?= e($data['Kec_Tinggal']); ?></td>
        </tr>

        <tr>
            <td class="label">Kelurahan</td>
            <td><?= e($data['Kelurahan_Tinggal']); ?></td>
        </tr>

        <tr>
            <td class="label">Kode Pos</td>
            <td><?= e($data['Kode_POS']); ?></td>
        </tr>

        <tr>
            <td class="label">Riwayat Penyakit</td>
            <td><?= nl2br(e($data['Riwayat_Penyakit'])); ?></td>
        </tr>

    </table>


    <!-- DATA ORANG TUA -->

    <div class="section-title">
        C. Data Orang Tua
    </div>

    <table>

        <tr>
            <th>Data</th>
            <th>Ayah</th>
            <th>Ibu</th>
        </tr>

        <tr>
            <td class="label">Nama</td>
            <td><?= e($data['Nama_Ayah']); ?></td>
            <td><?= e($data['Nama_Ibu']); ?></td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td><?= e($data['Status_Ayah']); ?></td>
            <td><?= e($data['Status_Ibu']); ?></td>
        </tr>

        <tr>
            <td class="label">Telepon</td>
            <td><?= e($data['Telepon_Ayah']); ?></td>
            <td><?= e($data['Telepon_Ibu']); ?></td>
        </tr>

        <tr>
            <td class="label">Pendidikan</td>
            <td><?= e($data['Pendidikan_Terakhir_Ayah']); ?></td>
            <td><?= e($data['Pendidikan_Terakhir_Ibu']); ?></td>
        </tr>

        <tr>
            <td class="label">Pekerjaan</td>
            <td><?= e($data['Pekerjaan_Ayah']); ?></td>
            <td><?= e($data['Pekerjaan_Ibu']); ?></td>
        </tr>

        <tr>
            <td class="label">Penghasilan</td>
            <td><?= e($data['Penghasilan_Ayah']); ?></td>
            <td><?= e($data['Penghasilan_Ibu']); ?></td>
        </tr>

    </table>


    <!-- DATA WALI -->

    <div class="section-title">
        D. Data Wali
    </div>

    <table>

        <tr>
            <td class="label">Nama Wali</td>
            <td><?= e($data['Nama_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Status Wali</td>
            <td><?= e($data['Status_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Telepon Wali</td>
            <td><?= e($data['Telepon_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Pendidikan Terakhir</td>
            <td><?= e($data['Pendidikan_Terakhir_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Pekerjaan</td>
            <td><?= e($data['Pekerjaan_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Penghasilan</td>
            <td><?= e($data['Penghasilan_Wali']); ?></td>
        </tr>

        <tr>
            <td class="label">Alamat</td>
            <td><?= nl2br(e($data['Alamat_Wali'])); ?></td>
        </tr>

    </table>


    <div class="tanda-tangan">

        <div class="ttd">

            <p>
                Ajibarang,
                <?= date('d-m-Y'); ?>
            </p>

            <p>
                Mengetahui,
            </p>

            <div class="ttd-space"></div>

            <strong>
                Pengelola Panti Asuhan
            </strong>

        </div>

    </div>


    <div class="button-area">

        <a
            href="<?= $isAdmin ? 'tampilData.php' : '../halaman/statusPendaftaran.php'; ?>"
            class="btn-back"
        >
            ← Kembali
        </a>

        <button
            type="button"
            class="btn-print"
            onclick="window.print();"
        >
            🖨 Cetak Formulir
        </button>

    </div>

</div>

<?php if ($isAdmin): ?>
    </div>
</section>
<?php
require("../template/footer.php");
else:
?>
</body>

</html>
<?php endif; ?>