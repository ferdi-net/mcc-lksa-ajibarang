<!-- Header -->
<?php
$title = "Data Orang Tua / Wali";
require("../template/header.php");
?>

<!-- Isi -->
<section class="section">

    <div class="section-header">
        <h1><?= $title; ?></h1>
    </div>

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

                    <!-- Header Card -->
                    <div class="card-header">

                        <div>
                            <h4 class="mb-0">Data Orang Tua / Wali</h4>

                            <small class="text-muted">
                                Data orang tua atau wali dari calon anak asuh.
                            </small>
                        </div>

                    </div>

                    <!-- Body Card -->
                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped" id="table-1">

                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Nama Calon Anak Asuh</th>
                                        <th>Nama Ayah</th>
                                        <th>Nama Ibu</th>
                                        <th>Nama Wali</th>
                                        <th>No. Telepon Wali</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php

                                include('../../config/connection.php');

                                $no = 1;

                                $sql = "SELECT
                                            o.Id_Orang_Tua_Wali,
                                            o.Id_Identitas_anak_asuh,
                                            o.Nama_Ayah,
                                            o.Nama_Ibu,
                                            o.Nama_Wali,
                                            o.Telepon_Wali,
                                            o.Alamat_Wali,
                                            s.Nama_Peserta_Didik
                                        FROM orang_tua_wali o
                                        INNER JOIN identitas_anak_asuh s
                                            ON o.Id_Identitas_anak_asuh = s.Id_Identitas_anak_asuh
                                        ORDER BY o.Id_Orang_Tua_Wali DESC";

                                $query = mysqli_query($conn, $sql);

                                if (!$query) {
                                    die("Query gagal: " . mysqli_error($conn));
                                }

                                if (mysqli_num_rows($query) > 0) {

                                    while ($row = mysqli_fetch_assoc($query)) {

                                ?>

                                    <tr>

                                        <!-- Nomor -->
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>

                                        <!-- Nama Calon Anak Asuh -->
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars(
                                                    $row['Nama_Peserta_Didik'] ?? '-'
                                                ); ?>
                                            </strong>
                                        </td>

                                        <!-- Nama Ayah -->
                                        <td>
                                            <?= htmlspecialchars(
                                                $row['Nama_Ayah'] ?? '-'
                                            ); ?>
                                        </td>

                                        <!-- Nama Ibu -->
                                        <td>
                                            <?= htmlspecialchars(
                                                $row['Nama_Ibu'] ?? '-'
                                            ); ?>
                                        </td>

                                        <!-- Nama Wali -->
                                        <td>
                                            <?= htmlspecialchars(
                                                $row['Nama_Wali'] ?? '-'
                                            ); ?>
                                        </td>

                                        <!-- Telepon Wali -->
                                        <td>
                                            <?= htmlspecialchars(
                                                $row['Telepon_Wali'] ?? '-'
                                            ); ?>
                                        </td>

                                        <!-- Action -->
                                        <td class="text-center">

                                            <a
                                                href="ubahData.php?id=<?= (int)$row['Id_Orang_Tua_Wali']; ?>"
                                                class="btn btn-warning"
                                                title="Lihat / Ubah Data"
                                            >
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>

                                        </td>

                                    </tr>

                                <?php

                                    }

                                } else {

                                ?>

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="text-center text-muted"
                                        >

                                            <i class="fas fa-info-circle mr-1"></i>

                                            Belum ada data orang tua atau wali.

                                        </td>

                                    </tr>

                                <?php
                                }
                                ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- DataTables -->
<script type="text/javascript">

    $(document).ready(function () {

        $('#table-1').DataTable();

    });

</script>

<!-- Footer -->
<?php
require("../template/footer.php");
?>