<?php

$title = "Ubah Status Pendaftaran";

require("../template/header.php");

include('../../config/connection.php');


// =====================================================
// CEK ID
// =====================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
            window.location.href = 'tampilData.php';
          </script>";
    exit;
}

$id = (int) $_GET['id'];


// =====================================================
// AMBIL DATA PENDAFTARAN
// =====================================================

$query = mysqli_query(
    $conn,
    "SELECT
        a.id_administrasi,
        a.id_identitas_anak_asuh,
        a.nomor_pendaftaran,
        a.tanggal_daftar,
        a.status_pendaftaran,
        a.keterangan,

        s.Nama_Peserta_Didik,
s.NIK,
s.Tanggal_Lahir,
s.Kriteria,
s.dokumen_surat_keterangan

    FROM administrasi a

    INNER JOIN identitas_anak_asuh s
        ON a.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh

    WHERE a.id_administrasi = $id

    LIMIT 1"
) or die(mysqli_error($conn));


if (mysqli_num_rows($query) != 1) {
    echo "<script>
            window.location.href = 'tampilData.php';
          </script>";
    exit;
}


$data = mysqli_fetch_assoc($query);

?>

<section class="section">

    <!-- =====================================================
         HEADER HALAMAN
         ===================================================== -->

    <div class="section-header">

        <h1><?= $title; ?></h1>

    </div>


    <!-- =====================================================
         ALERT
         ===================================================== -->

    <?php

    if (isset($_SESSION['alert'])) {

        echo $_SESSION['alert'];

        unset($_SESSION['alert']);
    }

    ?>


    <div class="section-body">

        <div class="row">

            <div class="col-12">

                <div class="card">


                    <!-- =====================================================
                         CARD HEADER
                         ===================================================== -->

                    <div class="card-header">

                        <a
                            href="tampilData.php"
                            class="btn btn-primary"
                        >

                            <i class="fas fa-arrow-left"></i>

                            Kembali

                        </a>

                    </div>


                    <!-- =====================================================
                         CARD BODY
                         ===================================================== -->

                    <div class="card-body">

                        <div class="section-title mt-0 ml-4">

                            Ubah Status Pendaftaran

                        </div>


                        <form
                            class="needs-validation"
                            novalidate
                            action="../../controller/admin/administrasi.php"
                            method="POST"
                        >


                            <!-- =================================================
                                 ID PENDAFTARAN
                                 ================================================= -->

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $data['id_administrasi']; ?>"
                            >


                            <!-- =================================================
                                 ID ANAK ASUH
                                 ================================================= -->

                            <input
                                type="hidden"
                                name="peserta"
                                value="<?= $data['id_identitas_anak_asuh']; ?>"
                            >


                            <!-- =================================================
                                 NOMOR PENDAFTARAN
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Nomor Pendaftaran
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['nomor_pendaftaran'] ?? '-'); ?>"
                                    readonly
                                >

                            </div>


                            <!-- =================================================
                                 NAMA CALON ANAK ASUH
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Nama Calon Anak Asuh
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['Nama_Peserta_Didik']); ?>"
                                    readonly
                                >

                            </div>


                            <!-- =================================================
                                 NIK
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    NIK
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['NIK'] ?? '-'); ?>"
                                    readonly
                                >

                            </div>

                            <div class="form-group">
    <label>Tanggal Lahir</label>
    <input
        type="text"
        class="form-control"
        value="<?= !empty($data['Tanggal_Lahir'])
            ? date('d-m-Y', strtotime($data['Tanggal_Lahir']))
            : '-'; ?>"
        readonly
    >
</div>
                            <!-- =================================================
                                 KRITERIA
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Kriteria
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['Kriteria']); ?>"
                                    readonly
                                >

                            </div>
<div class="form-group">
    <label>Dokumen SK / Surat Keterangan</label>

    <?php if (!empty($data['dokumen_surat_keterangan'])): ?>
        <p class="text-success">
            <i class="fas fa-check-circle"></i>
            Dokumen telah diunggah.
        </p>

        <a
            href="lihatSK.php?id=<?= (int) $data['id_identitas_anak_asuh']; ?>"
            class="btn btn-info"
        >
            <i class="fas fa-file-alt"></i>
            Lihat Dokumen SK
        </a>
    <?php else: ?>
        <div class="alert alert-warning">
            Dokumen SK belum tersedia.
        </div>
    <?php endif; ?>
</div>

                            <!-- =================================================
                                 TANGGAL PENDAFTARAN
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Tanggal Pendaftaran
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['tanggal_daftar'] ?? '-'); ?>"
                                    readonly
                                >

                            </div>


                            <!-- =================================================
                                 STATUS PENDAFTARAN
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Status Pendaftaran
                                </label>

                                <select
                                    class="form-control"
                                    name="status_pendaftaran"
                                    required
                                >

                                    <option value="menunggu"
                                        <?= ($data['status_pendaftaran'] == 'menunggu') ? 'selected' : ''; ?>
                                    >
                                        Menunggu
                                    </option>

                                    <option value="diterima"
                                        <?= ($data['status_pendaftaran'] == 'diterima') ? 'selected' : ''; ?>
                                    >
                                        Diterima
                                    </option>

                                    <option value="ditolak"
                                        <?= ($data['status_pendaftaran'] == 'ditolak') ? 'selected' : ''; ?>
                                    >
                                        Ditolak
                                    </option>

                                </select>


                                <div class="valid-feedback">

                                    Status valid.

                                </div>

                                <div class="invalid-feedback">

                                    Silakan pilih status pendaftaran.

                                </div>

                            </div>


                            <!-- =================================================
                                 KETERANGAN
                                 ================================================= -->

                            <div class="form-group">

                                <label>
                                    Keterangan
                                </label>

                                <textarea
                                    class="form-control"
                                    name="keterangan"
                                    rows="4"
                                    placeholder="Masukkan keterangan jika diperlukan..."
                                ><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>

                            </div>


                            <!-- =================================================
                                 TOMBOL
                                 ================================================= -->

                            <div class="modal-footer bg-whitesmoke br">

                                <a
                                    href="tampilData.php"
                                    class="btn btn-secondary"
                                >

                                    Batal

                                </a>


                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    name="ubahStatus"
                                >

                                    <i class="fas fa-save"></i>

                                    Simpan Perubahan

                                </button>

                            </div>


                        </form>


                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<?php

require("../template/footer.php");

?>