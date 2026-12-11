<?php
$title = "Detail Pendaftaran";
require("../template/header.php");
include("../../config/connection.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>window.location.href='tampilData.php';</script>";
    exit;
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| PROSES PERUBAHAN STATUS
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubahStatus'])) {

    $status = $_POST['status_pendaftaran'];

    $status_valid = ['menunggu', 'diterima', 'ditolak'];

    if (!in_array($status, $status_valid, true)) {

        $_SESSION['alert'] =
            '<div class="alert alert-danger">
                Status pendaftaran tidak valid.
             </div>';

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE administrasi
             SET status_pendaftaran = ?,
                 keterangan = ?
             WHERE id_administrasi = ?"
        );

        $keterangan = trim($_POST['keterangan'] ?? '');

        mysqli_stmt_bind_param(
            $stmt,
            "ssi",
            $status,
            $keterangan,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['alert'] =
                '<div class="alert alert-success">
                    Status pendaftaran berhasil diperbarui.
                 </div>';

        } else {

            $_SESSION['alert'] =
                '<div class="alert alert-danger">
                    Gagal memperbarui status pendaftaran.
                 </div>';
        }

        mysqli_stmt_close($stmt);

        echo "<script>window.location.href='tampilData.php';</script>";
        exit;
    }
}


/*
|--------------------------------------------------------------------------
| AMBIL DATA PENDAFTAR
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $conn,

    "SELECT
        a.id_administrasi,
        a.nomor_pendaftaran,
        a.tanggal_daftar,
        a.status_pendaftaran,
        a.keterangan,
        a.alasan_mendaftar,

        s.Id_Identitas_anak_asuh,
        s.No_KK,
        s.Kriteria,
        s.NIK,
        s.Nama_Peserta_Didik,
        s.Tempat_Lahir,
        s.Tanggal_Lahir,
        s.Jenis_Kelamin,
        s.Agama,
        s.Alamat_Tinggal,

        o.Nama_Wali,
        o.Telepon_Wali,
        o.Alamat_Wali

     FROM administrasi a

     INNER JOIN identitas_anak_asuh s
        ON a.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh

     LEFT JOIN orang_tua_wali o
        ON s.Id_Identitas_anak_asuh = o.Id_Identitas_anak_asuh

     WHERE a.id_administrasi = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) != 1) {

    echo "<script>window.location.href='tampilData.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>


<section class="section">

    <div class="section-header">

        <h1><?= $title; ?></h1>

    </div>


    <div class="section-body">

        <?php
        if (isset($_SESSION['alert'])) {

            echo $_SESSION['alert'];

            unset($_SESSION['alert']);
        }
        ?>


        <!-- DATA PENDAFTAR -->

        <div class="card">

            <div class="card-header">

                <h4>
                    <i class="fas fa-user mr-2"></i>
                    Data Calon Anak Asuh
                </h4>

            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>No. Pendaftaran</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['nomor_pendaftaran']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Nama Lengkap</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Nama_Peserta_Didik']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>NIK</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['NIK']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Nomor KK</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['No_KK']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Kriteria</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Kriteria']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Jenis Kelamin</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Jenis_Kelamin']); ?>"
                                readonly
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Tempat, Tanggal Lahir</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Tempat_Lahir']); ?>, <?= date('d-m-Y', strtotime($data['Tanggal_Lahir'])); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Agama</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Agama']); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Alamat Tinggal</label>

                            <textarea
                                class="form-control"
                                rows="3"
                                readonly
                            ><?= htmlspecialchars($data['Alamat_Tinggal']); ?></textarea>

                        </div>


                        <div class="form-group">

                            <label>Nama Wali</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Nama_Wali'] ?? '-'); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>No. HP Wali</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['Telepon_Wali'] ?? '-'); ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Alamat Wali</label>

                            <textarea
                                class="form-control"
                                rows="3"
                                readonly
                            ><?= htmlspecialchars($data['Alamat_Wali'] ?? '-'); ?></textarea>

                        </div>

                    </div>

                </div>


                <hr>


                <!-- INFORMASI PENDAFTARAN -->

                <h5 class="mb-3">
                    <i class="fas fa-file-alt mr-2"></i>
                    Informasi Pendaftaran
                </h5>


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Tanggal Daftar</label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= !empty($data['tanggal_daftar'])
                                    ? date('d-m-Y H:i', strtotime($data['tanggal_daftar']))
                                    : '-'; ?>"
                                readonly
                            >

                        </div>


                        <div class="form-group">

                            <label>Alasan Mendaftar</label>

                            <textarea
                                class="form-control"
                                rows="4"
                                readonly
                            ><?= htmlspecialchars($data['alasan_mendaftar'] ?? '-'); ?></textarea>

                        </div>

                    </div>


                    <!-- UBAH STATUS -->

                    <div class="col-md-6">

                        <form method="POST">

                            <div class="form-group">

                                <label>
                                    Status Pendaftaran
                                </label>

                                <select
                                    name="status_pendaftaran"
                                    class="form-control"
                                    required
                                >

                                    <option
                                        value="menunggu"
                                        <?= $data['status_pendaftaran'] == 'menunggu' ? 'selected' : ''; ?>
                                    >
                                        Menunggu
                                    </option>

                                    <option
                                        value="diterima"
                                        <?= $data['status_pendaftaran'] == 'diterima' ? 'selected' : ''; ?>
                                    >
                                        Diterima
                                    </option>

                                    <option
                                        value="ditolak"
                                        <?= $data['status_pendaftaran'] == 'ditolak' ? 'selected' : ''; ?>
                                    >
                                        Ditolak
                                    </option>

                                </select>

                            </div>


                            <div class="form-group">

                                <label>Keterangan</label>

                                <textarea
                                    name="keterangan"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Tambahkan keterangan jika diperlukan..."
                                ><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>

                            </div>


                            <button
                                type="submit"
                                name="ubahStatus"
                                class="btn btn-primary"
                            >

                                <i class="fas fa-save mr-1"></i>
                                Simpan Perubahan

                            </button>

                        </form>

                    </div>

                </div>

            </div>


            <div class="card-footer">

                <a
                    href="tampilData.php"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

</section>


<!-- Footer -->

<?php require("../template/footer.php"); ?>