<?php

session_start();

include("../../config/connection.php");


// =====================================================
// TAMBAH DATA
// =====================================================
// Bagian ini tetap disediakan apabila nantinya admin
// ingin menambahkan data administrasi secara manual.
// =====================================================

if (isset($_POST['tambahData'])) {

    $peserta = isset($_POST['peserta'])
        ? (int) $_POST['peserta']
        : 0;

    $status_pendaftaran = isset($_POST['status_pendaftaran'])
        ? mysqli_real_escape_string(
            $conn,
            $_POST['status_pendaftaran']
        )
        : 'menunggu';

    $keterangan = isset($_POST['keterangan'])
        ? mysqli_real_escape_string(
            $conn,
            $_POST['keterangan']
        )
        : '';

    $tanggal_daftar = date('Y-m-d H:i:s');
    $tgl_buat = date('Y-m-d H:i:s');


    if ($peserta <= 0) {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Peserta tidak valid.

            </div>

        </div>';

        header(
            'Location: ../../view/administrasi/tampilData.php'
        );

        exit;
    }


    $query = mysqli_query(
        $conn,
        "INSERT INTO administrasi
        (
            id_identitas_sanak_asuh,
            tanggal_daftar,
            status_pendaftaran,
            keterangan,
            tgl_buat
        )
        VALUES
        (
            '$peserta',
            '$tanggal_daftar',
            '$status_pendaftaran',
            '$keterangan',
            '$tgl_buat'
        )"
    );


    if ($query) {

        $_SESSION['alert'] = '
        <div class="alert alert-success alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="far fa-lightbulb"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Berhasil
                </div>

                Data pendaftaran berhasil ditambahkan.

            </div>

        </div>';

    } else {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Data pendaftaran gagal ditambahkan.

            </div>

        </div>';
    }


    header(
        'Location: ../../view/administrasi/tampilData.php'
    );

    exit;
}



// =====================================================
// UBAH STATUS PENDAFTARAN
// =====================================================

if (isset($_POST['ubahStatus'])) {

    // -------------------------------------------------
    // Ambil ID
    // -------------------------------------------------

    $id = isset($_POST['id'])
        ? (int) $_POST['id']
        : 0;


    // -------------------------------------------------
    // Ambil status
    // -------------------------------------------------

    $status_pendaftaran = isset($_POST['status_pendaftaran'])
        ? mysqli_real_escape_string(
            $conn,
            $_POST['status_pendaftaran']
        )
        : 'menunggu';


    // -------------------------------------------------
    // Ambil keterangan
    // -------------------------------------------------

    $keterangan = isset($_POST['keterangan'])
        ? mysqli_real_escape_string(
            $conn,
            $_POST['keterangan']
        )
        : '';


    // -------------------------------------------------
    // Validasi ID
    // -------------------------------------------------

    if ($id <= 0) {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Data pendaftaran tidak ditemukan.

            </div>

        </div>';

        header(
            'Location: ../../view/administrasi/tampilData.php'
        );

        exit;
    }


    // -------------------------------------------------
    // Validasi status
    // -------------------------------------------------

    $status_valid = array(
        'menunggu',
        'diterima',
        'ditolak'
    );


    if (!in_array($status_pendaftaran, $status_valid)) {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Status pendaftaran tidak valid.

            </div>

        </div>';

        header(
            'Location: ../../view/administrasi/tampilData.php'
        );

        exit;
    }


    // -------------------------------------------------
    // Update status
    // -------------------------------------------------

    $query = mysqli_query(
        $conn,
        "UPDATE administrasi
         SET
            status_pendaftaran = '$status_pendaftaran',
            keterangan = '$keterangan'
         WHERE id_administrasi = '$id'"
    );


    // -------------------------------------------------
    // Jika berhasil
    // -------------------------------------------------

    if ($query) {

        $_SESSION['alert'] = '
        <div class="alert alert-success alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="far fa-check-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Berhasil
                </div>

                Status pendaftaran berhasil diperbarui.

            </div>

        </div>';


    } else {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Status pendaftaran gagal diperbarui.

            </div>

        </div>';
    }


    // -------------------------------------------------
    // Kembali ke halaman administrasi
    // -------------------------------------------------

    header(
        'Location: ../../view/administrasi/tampilData.php'
    );

    exit;
}



// =====================================================
// HAPUS DATA
// =====================================================

if (isset($_GET['hapusData'])) {

    $id = (int) $_GET['hapusData'];


    if ($id <= 0) {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                ID data tidak valid.

            </div>

        </div>';

        header(
            'Location: ../../view/administrasi/tampilData.php'
        );

        exit;
    }


    $query = mysqli_query(
        $conn,
        "DELETE FROM administrasi
         WHERE id_administrasi = '$id'"
    );


    if ($query) {

        $_SESSION['alert'] = '
        <div class="alert alert-success alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="far fa-lightbulb"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Berhasil
                </div>

                Data pendaftaran berhasil dihapus.

            </div>

        </div>';


    } else {

        $_SESSION['alert'] = '
        <div class="alert alert-danger alert-has-icon" id="alert">

            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <div class="alert-body">

                <button class="close" data-dismiss="alert">
                    <span>×</span>
                </button>

                <div class="alert-title">
                    Gagal
                </div>

                Data pendaftaran gagal dihapus.

            </div>

        </div>';
    }


    header(
        'Location: ../../view/administrasi/tampilData.php'
    );

    exit;
}

?>