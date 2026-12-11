<?php
session_start();

require_once "../../config/connection.php";

$pesan = "";
$tipe_pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["daftar"])) {

    /* =====================================================
       DATA CALON ANAK ASUH
    ===================================================== */

    $nama = trim($_POST["nama"] ?? "");
    $nik = trim($_POST["nik"] ?? "");
    $tempat_lahir = trim($_POST["tempat_lahir"] ?? "");
    $tanggal_lahir = trim($_POST["tanggal_lahir"] ?? "");
    $jenis_kelamin = trim($_POST["jenis_kelamin"] ?? "");
    $no_kk = trim($_POST["no_kk"] ?? "");
    $agama = trim($_POST["agama"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $kriteria = trim($_POST["kriteria"] ?? "");

    /* =====================================================
       DATA ORANG TUA / WALI
    ===================================================== */

    $nama_wali = trim($_POST["nama_wali"] ?? "");
    $no_hp = trim($_POST["no_hp"] ?? "");
    $alamat_wali = trim($_POST["alamat_wali"] ?? "");
    $alasan = trim($_POST["alasan"] ?? "");
    $password = $_POST["password"] ?? "";
$password_confirm = $_POST["password_confirm"] ?? "";
// =============================================
// VALIDASI DOKUMEN SURAT KETERANGAN
// =============================================

$dokumen_sk = "";
$file_sk = $_FILES["dokumen_sk"] ?? null;
$folder_sk = __DIR__ . "/../../uploads/dokumen_kelayakan/";

if (!$file_sk || $file_sk["error"] !== UPLOAD_ERR_OK) {
    $pesan = "Silakan unggah SK atau surat keterangan dari desa/kelurahan.";
    $tipe_pesan = "danger";
} elseif ($file_sk["size"] > 2 * 1024 * 1024) {
    $pesan = "Ukuran dokumen maksimal 2 MB.";
    $tipe_pesan = "danger";
} else {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file_sk["tmp_name"]);

    $jenis_file = [
        "application/pdf" => "pdf",
        "image/jpeg" => "jpg",
        "image/png" => "png"
    ];

    if (!isset($jenis_file[$mime])) {
        $pesan = "Dokumen harus berformat PDF, JPG, atau PNG.";
        $tipe_pesan = "danger";
    } else {
        $dokumen_sk = bin2hex(random_bytes(16))
            . "." . $jenis_file[$mime];
    }
}
    /* =====================================================
       VALIDASI
    ===================================================== */

    if (
        $nama === "" ||
        $nik === "" ||
        $tempat_lahir === "" ||
        $tanggal_lahir === "" ||
        $jenis_kelamin === "" ||
        $no_kk === "" ||
        $agama === "" ||
        $alamat === "" ||
        $kriteria === "" ||
        $nama_wali === "" ||
        $no_hp === ""
    ) {

        $pesan = "Mohon lengkapi seluruh data yang wajib diisi.";
        $tipe_pesan = "danger";

    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {

        $pesan = "NIK harus terdiri dari 16 digit angka.";
        $tipe_pesan = "danger";
        } elseif (strlen($password) < 8) {

    $pesan = "Password harus terdiri dari minimal 8 karakter.";
    $tipe_pesan = "danger";

} elseif ($password !== $password_confirm) {

    $pesan = "Konfirmasi password tidak sesuai.";
    $tipe_pesan = "danger";

    } elseif (!preg_match('/^[0-9]{16}$/', $no_kk)) {

        $pesan = "Nomor KK harus terdiri dari 16 digit angka.";
        $tipe_pesan = "danger";

    } elseif (!preg_match('/^[0-9+\-\s]{10,15}$/', $no_hp)) {

        $pesan = "Nomor HP orang tua/wali tidak valid.";
        $tipe_pesan = "danger";

    } elseif (
        !in_array(
            $jenis_kelamin,
            ["Laki-Laki", "Perempuan"],
            true
        )
    ) {

        $pesan = "Jenis kelamin tidak valid.";
        $tipe_pesan = "danger";

    } elseif (
        !in_array(
            $kriteria,
            [
                "Yatim Piatu",
                "Yatim",
                "Piatu",
                "Fakir Miskin",
                "Terlantar"
            ],
            true
        )
    ) {

        $pesan = "Kriteria calon anak asuh tidak valid.";
        $tipe_pesan = "danger";

    } else {

        /* =================================================
           CEK DUPLIKASI NIK
        ================================================= */

        $cek_nik = $conn->prepare(
            "SELECT Id_Identitas_anak_asuh
             FROM identitas_anak_asuh
             WHERE NIK = ?
             LIMIT 1"
        );

        $cek_nik->bind_param("s", $nik);
        $cek_nik->execute();
        $hasil_nik = $cek_nik->get_result();

        if ($hasil_nik->num_rows > 0) {

            $pesan = "NIK tersebut sudah terdaftar.";
            $tipe_pesan = "warning";

        } else {

            /* =============================================
               MULAI TRANSAKSI
            ============================================= */

            $conn->begin_transaction();

            try {
// Buat folder upload jika belum tersedia.
if (!is_dir($folder_sk)) {
    if (!mkdir($folder_sk, 0755, true) && !is_dir($folder_sk)) {
        throw new Exception("Folder dokumen tidak dapat dibuat.");
    }
}

// Pindahkan dokumen yang sudah divalidasi.
$path_sk = $folder_sk . $dokumen_sk;

if (!move_uploaded_file($file_sk["tmp_name"], $path_sk)) {
    throw new Exception("Dokumen SK gagal diunggah.");
}
                /* =========================================
                   INSERT IDENTITAS CALON ANAK ASUH
                ========================================= */

                $sql_anak_asuh = "
    INSERT INTO identitas_anak_asuh
    (
        No_KK,
        Kriteria,
        NIK,
        Nama_Peserta_Didik,
        Tempat_Lahir,
        Tanggal_Lahir,
        Jenis_Kelamin,
        Agama,
        Alamat_Tinggal,
        dokumen_surat_keterangan,
        status_ortu,
        status_administrasi,
        tgl_buat
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
";

$stmt_anak_asuh = $conn->prepare($sql_anak_asuh);

                /*
                 * status_ortu:
                 * 0 = belum diverifikasi
                 *
                 * status_administrasi:
                 * 0 = belum diproses
                 */

                $status_ortu = 0;
                $status_administrasi = 0;

                $stmt_anak_asuh->bind_param(
    "ssssssssssii",
    $no_kk,
    $kriteria,
    $nik,
    $nama,
    $tempat_lahir,
    $tanggal_lahir,
    $jenis_kelamin,
    $agama,
    $alamat,
    $dokumen_sk,
    $status_ortu,
    $status_administrasi
);

                if (!$stmt_anak_asuh->execute()) {
                    throw new Exception(
                        "Data calon anak asuh gagal disimpan."
                    );
                }

                $id_anak_asuh = $conn->insert_id;

                /* =========================================
                   INSERT ORANG TUA / WALI
                ========================================= */

                $sql_wali = "
                    INSERT INTO orang_tua_wali
                    (
                        Id_Identitas_anak_asuh,
                        Nama_Wali,
                        Telepon_Wali,
                        Alamat_Wali,
                        tgl_buat
                    )
                    VALUES
                    (?, ?, ?, ?, NOW())
                ";

                $stmt_wali = $conn->prepare($sql_wali);

                $stmt_wali->bind_param(
                    "isss",
                    $id_anak_asuh,
                    $nama_wali,
                    $no_hp,
                    $alamat_wali
                );

                if (!$stmt_wali->execute()) {
                    throw new Exception(
                        "Data orang tua/wali gagal disimpan."
                    );
                }

                /* =========================================
                   GENERATE NOMOR PENDAFTARAN
                ========================================= */

                $tahun = date("Y");

                $sql_nomor = "
                    SELECT nomor_pendaftaran
                    FROM administrasi
                    WHERE nomor_pendaftaran LIKE ?
                    ORDER BY id_administrasi DESC
                    LIMIT 1
                ";

                $prefix = "PA-" . $tahun . "-%";

                $stmt_nomor = $conn->prepare($sql_nomor);
                $stmt_nomor->bind_param("s", $prefix);
                $stmt_nomor->execute();

                $hasil_nomor = $stmt_nomor->get_result();

                $nomor_urut = 1;

                if ($hasil_nomor->num_rows > 0) {

                    $data_nomor = $hasil_nomor->fetch_assoc();

                    $nomor_lama = $data_nomor["nomor_pendaftaran"];

                    $bagian = explode("-", $nomor_lama);

                    if (isset($bagian[2])) {
                        $nomor_urut = ((int) $bagian[2]) + 1;
                    }
                }

                $nomor_pendaftaran =
                    "PA-" .
                    $tahun .
                    "-" .
                    str_pad(
                        $nomor_urut,
                        4,
                        "0",
                        STR_PAD_LEFT
                    );

                /* =========================================
                   INSERT ADMINISTRASI
                ========================================= */

                $status_pendaftaran = "menunggu";

                $sql_admin = "
                    INSERT INTO administrasi
                    (
                        id_identitas_anak_asuh,
                        nomor_pendaftaran,
                        tanggal_daftar,
                        status_pendaftaran,
                        keterangan,
                        alasan_mendaftar,
                        tgl_buat
                    )
                    VALUES
                    (
                        ?, ?, NOW(), ?, NULL, ?, NOW()
                    )
                ";

                $stmt_admin = $conn->prepare($sql_admin);

                $stmt_admin->bind_param(
                    "isss",
                    $id_anak_asuh,
                    $nomor_pendaftaran,
                    $status_pendaftaran,
                    $alasan
                );

                if (!$stmt_admin->execute()) {
                    throw new Exception(
                        "Data administrasi gagal disimpan."
                    );
                }
                /* =========================================
   BUAT AKUN PESERTA
========================================= */

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql_akun = "
    INSERT INTO akun_peserta
    (
        id_identitas_anak_asuh,
        nomor_pendaftaran,
        password,
        status_akun,
        tgl_buat
    )
    VALUES
    (?, ?, ?, 'aktif', NOW())
";

$stmt_akun = $conn->prepare($sql_akun);

$stmt_akun->bind_param(
    "iss",
    $id_anak_asuh,
    $nomor_pendaftaran,
    $password_hash
);

if (!$stmt_akun->execute()) {
    throw new Exception(
        "Akun peserta gagal dibuat."
    );
}

                /* =========================================
                   SEMUA BERHASIL
                ========================================= */

                $conn->commit();

                $pesan =
    "Pendaftaran berhasil dikirim. " .
    "Nama peserta: " .
    $nama .
    ". Pendaftaran Anda telah berhasil disimpan.";

                $tipe_pesan = "success";

                /*
                 * Kosongkan form setelah berhasil.
                 */
                $_POST = [];

            } catch (Exception $e) {

    $conn->rollback();

    // Hapus file SK jika pendaftaran gagal disimpan.
    if (!empty($path_sk) && is_file($path_sk)) {
        unlink($path_sk);
    }

    $pesan =
        "Pendaftaran gagal disimpan. " .
        "Silakan coba kembali.";

    $tipe_pesan = "danger";
}
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        Pendaftaran Calon Anak Asuh —
        MCC-LKSA Muhammadiyah Ajibarang
    </title>

    <link
        rel="icon"
        href="../../assets/img/avatar/panama.png"
    >

    <link
        rel="stylesheet"
        href="../../assets/bootstrap-4/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/fontawesome/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/style.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/components.css"
    >

    <style>

        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .register-wrapper {
            min-height: 100vh;
            padding: 40px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow:
                0 10px 35px rgba(0,0,0,0.10);
        }

        .register-header {
            background: #1E3A8A;
            color: #ffffff;
            padding: 35px 40px;
        }

        .register-header h2 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .register-header p {
            margin-bottom: 0;
            color: rgba(255,255,255,0.9);
        }

        .register-body {
            padding: 40px;
        }

        .section-title {
            color: #1E3A8A;
            font-weight: 700;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .form-control,
        .custom-select {
            height: 46px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        textarea.form-control {
            height: auto;
        }

        .form-control:focus,
        .custom-select:focus {
            border-color: #1E3A8A;
            box-shadow:
                0 0 0 0.15rem rgba(30,58,138,0.15);
        }

        label {
            font-weight: 600;
            color: #444;
        }

        .required {
            color: #dc3545;
        }

        .criteria-box {
            background: #f8f9fc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .criteria-box h6 {
            color: #1E3A8A;
            font-weight: 700;
        }

        .criteria-box li {
            margin-bottom: 5px;
        }

        .btn-register {
            background: #1E3A8A;
            border-color: #1E3A8A;
            border-radius: 8px;
            height: 48px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #163276;
            border-color: #163276;
        }

        .info-box {
            background: #eef4ff;
            border-left: 4px solid #1E3A8A;
            padding: 15px 18px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .info-box strong {
            color: #1E3A8A;
        }

        .footer-text {
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 767px) {

            .register-wrapper {
                padding: 15px;
            }

            .register-header {
                padding: 25px 20px;
            }

            .register-header h2 {
                font-size: 24px;
            }

            .register-body {
                padding: 25px 20px;
            }

        }

    </style>

</head>

<body>

<div class="register-wrapper">

    <div class="register-card">

        <!-- HEADER -->

        <div class="register-header">

            <div class="d-flex align-items-center">

                <img
                    src="../../assets/img/avatar/panama.png"
                    alt="Logo Panti"
                    style="
                        width:65px;
                        height:65px;
                        object-fit:contain;
                        margin-right:20px;
                    "
                >

                <div>

                    <h2>
                        Pendaftaran Calon Anak Asuh
                    </h2>

                    <p>
                        MCC-LKSA Muhammadiyah Ajibarang
                    </p>

                </div>

            </div>

        </div>


        <!-- BODY -->

        <div class="register-body">

            <?php if ($pesan !== ""): ?>

                <div
                    class="alert alert-<?php echo $tipe_pesan; ?>"
                    role="alert"
                >

                    <i class="fas fa-info-circle mr-2"></i>

                    <?php echo htmlspecialchars($pesan); ?>

                </div>

            <?php endif; ?>


            <div class="info-box">

                <strong>

                    <i class="fas fa-info-circle mr-1"></i>

                    Informasi Pendaftaran

                </strong>

                <p class="mb-0 mt-2">

                    Silakan mengisi data calon anak asuh
                    dengan lengkap dan benar. Data yang
                    diberikan akan digunakan dalam proses
                    seleksi dan verifikasi oleh pengelola
                    MCC-LKSA Muhammadiyah Ajibarang.

                </p>

            </div>


            <form method="POST" action="" enctype="multipart/form-data">

                <!-- DATA CALON ANAK ASUH -->

                <h5 class="section-title">

                    <i class="fas fa-child mr-2"></i>

                    Data Calon Anak Asuh

                </h5>


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Nama Lengkap
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["nama"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                NIK
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="nik"
                                class="form-control"
                                maxlength="16"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["nik"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Tempat Lahir
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="tempat_lahir"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["tempat_lahir"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Tanggal Lahir
                                <span class="required">*</span>

                            </label>

                            <input
                                type="date"
                                name="tanggal_lahir"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["tanggal_lahir"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Jenis Kelamin
                                <span class="required">*</span>

                            </label>

                            <select
                                name="jenis_kelamin"
                                class="custom-select"
                                required
                            >

                                <option value="">
                                    -- Pilih Jenis Kelamin --
                                </option>

                                <option value="Laki-Laki">
                                    Laki-Laki
                                </option>

                                <option value="Perempuan">
                                    Perempuan
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Nomor KK
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="no_kk"
                                class="form-control"
                                maxlength="16"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["no_kk"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Agama
                                <span class="required">*</span>

                            </label>

                            <select
                                name="agama"
                                class="custom-select"
                                required
                            >

                                <option value="">
                                    -- Pilih Agama --
                                </option>

                                <option value="Islam">
                                    Islam
                                </option>

                                <option value="Kristen">
                                    Kristen
                                </option>

                                <option value="Katolik">
                                    Katolik
                                </option>

                                <option value="Hindu">
                                    Hindu
                                </option>

                                <option value="Buddha">
                                    Buddha
                                </option>

                                <option value="Konghucu">
                                    Konghucu
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="col-md-12">

                        <div class="form-group">

                            <label>

                                Alamat Lengkap
                                <span class="required">*</span>

                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="4"
                                required
                            ><?php
                                echo htmlspecialchars(
                                    $_POST["alamat"] ?? ""
                                );
                            ?></textarea>

                        </div>

                    </div>

                </div>


                <!-- KRITERIA -->

                <h5 class="section-title mt-5">

                    <i class="fas fa-clipboard-check mr-2"></i>

                    Kriteria Calon Anak Asuh

                </h5>


                <div class="criteria-box">

                    <h6>
                        Kriteria yang menjadi dasar penerimaan:
                    </h6>

                    <ol>

                        <li>Yatim Piatu</li>

                        <li>Yatim</li>

                        <li>Piatu</li>

                        <li>Fakir Miskin</li>

                        <li>Terlantar</li>

                    </ol>

                </div>


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Kondisi / Kriteria
                                <span class="required">*</span>

                            </label>

                            <select
                                name="kriteria"
                                class="custom-select"
                                required
                            >

                                <option value="">
                                    -- Pilih Kriteria --
                                </option>

                                <option value="Yatim Piatu">
                                    Yatim Piatu
                                </option>

                                <option value="Yatim">
                                    Yatim
                                </option>

                                <option value="Piatu">
                                    Piatu
                                </option>

                                <option value="Fakir Miskin">
                                    Fakir Miskin
                                </option>

                                <option value="Terlantar">
                                    Terlantar
                                </option>

                            </select>

                        </div>

                    </div>
<div class="col-md-12">
    <div class="form-group">
        <label>
            SK / Surat Keterangan Desa atau Kelurahan
            <span class="required">*</span>
        </label>

        <input
            type="file"
            name="dokumen_sk"
            class="form-control"
            accept=".pdf,.jpg,.jpeg,.png"
            required
        >

        <small class="form-text text-muted">
            Unggah surat resmi dari desa/kelurahan sebagai bukti
            kondisi calon anak asuh. Format PDF, JPG, atau PNG,
            maksimal 2 MB.
        </small>
    </div>
</div>

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Nama Orang Tua / Wali
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="nama_wali"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["nama_wali"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>

                                Nomor HP Orang Tua / Wali
                                <span class="required">*</span>

                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                placeholder="Contoh: 081234567890"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["no_hp"] ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Alamat Orang Tua / Wali
                            </label>

                            <textarea
                                name="alamat_wali"
                                class="form-control"
                                rows="3"
                            ><?php
                                echo htmlspecialchars(
                                    $_POST["alamat_wali"] ?? ""
                                );
                            ?></textarea>

                        </div>

                    </div>
<div class="col-md-6">

    <div class="form-group">

        <label>
            Password Login
            <span class="required">*</span>
        </label>

        <input
            type="password"
            name="password"
            class="form-control"
            minlength="8"
            placeholder="Minimal 8 karakter"
            required
        >

        <small class="text-muted">
            Password ini digunakan untuk login melihat status pendaftaran.
        </small>

    </div>

</div>


<div class="col-md-6">

    <div class="form-group">

        <label>
            Konfirmasi Password
            <span class="required">*</span>
        </label>

        <input
            type="password"
            name="password_confirm"
            class="form-control"
            minlength="8"
            placeholder="Ulangi password"
            required
        >

    </div>

</div>

                    <div class="col-md-12">

                        <div class="form-group">

                            <label>
                                Alasan Mendaftar
                            </label>

                            <textarea
                                name="alasan"
                                class="form-control"
                                rows="4"
                                placeholder="Jelaskan alasan calon anak asuh mendaftar ke panti"
                            ><?php
                                echo htmlspecialchars(
                                    $_POST["alasan"] ?? ""
                                );
                            ?></textarea>

                        </div>

                    </div>

                </div>


                <!-- TOMBOL -->

                <div class="row mt-4">

                    <div class="col-md-6 mb-2">

                        <a
                            href="index.php"
                            class="btn btn-light btn-block"
                            style="height:48px;padding-top:13px;"
                        >

                            <i class="fas fa-arrow-left mr-2"></i>

                            Kembali

                        </a>

                    </div>

                    <div class="col-md-6 mb-2">

                        <button
                            type="submit"
                            name="daftar"
                            class="btn btn-primary btn-register btn-block"
                        >

                            <i class="fas fa-paper-plane mr-2"></i>

                            Kirim Pendaftaran

                        </button>

                    </div>

                </div>

            </form>


            <div class="text-center mt-4 footer-text">

                MCC-LKSA Muhammadiyah Ajibarang

            </div>

        </div>

    </div>

</div>


<script src="../../assets/bootstrap-4/js/jquery-3.3.1.min.js"></script>

<script src="../../assets/bootstrap-4/js/bootstrap.min.js"></script>

<script src="../../assets/js/stisla.js"></script>

<script src="../../assets/js/scripts.js"></script>

<script src="../../assets/js/custom.js"></script>

</body>

</html>