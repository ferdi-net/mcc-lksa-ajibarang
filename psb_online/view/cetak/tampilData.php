<?php
$title = "Cetak Data Pendaftaran";
require("../template/header.php");
include('../../config/connection.php');
?>

<!-- Isi Konten -->

<section class="section">


<div class="section-header">
    <h1><?= $title; ?></h1>
</div>

<div class="section-body">

    <div class="card">

        <div class="card-header">
            <h4>Data Pendaftaran Calon Anak Asuh</h4>

            <div class="card-header-action">
    <span class="text-muted">
        Pilih data pada kolom Aksi untuk mencetak formulir
    </span>
</div>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped" id="table-1">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Calon Anak Asuh</th>
                            <th>Kriteria</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    $sql = "SELECT
                                a.id_administrasi,
                                a.nomor_pendaftaran,
                                a.tanggal_daftar,
                                a.status_pendaftaran,
                                b.Nama_Peserta_Didik,
                                b.Kriteria
                            FROM administrasi a
                            INNER JOIN identitas_anak_asuh b
                                ON a.id_identitas_anak_asuh = b.Id_Identitas_anak_asuh
                            ORDER BY a.id_administrasi DESC";

                    $data = mysqli_query($conn, $sql);

                    if (!$data) {
                        die("Query gagal: " . mysqli_error($conn));
                    }

                    while ($row = mysqli_fetch_assoc($data)) {

                    ?>

                        <tr>

                            <td>
                                <?= $no++; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['nomor_pendaftaran'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Nama_Peserta_Didik'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Kriteria'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['tanggal_daftar'] ?? '-'); ?>
                            </td>

                            <td>

                                <?php
                                $status = $row['status_pendaftaran'] ?? 'menunggu';

                                if ($status == 'diterima') {
                                    echo '<span class="badge badge-success">Diterima</span>';
                                } elseif ($status == 'ditolak') {
                                    echo '<span class="badge badge-danger">Ditolak</span>';
                                } else {
                                    echo '<span class="badge badge-warning">Menunggu</span>';
                                }
                                ?>

                            </td>

                            <td>

                                <a href="index.php?id=<?= (int)$row['id_administrasi']; ?>"
   target="_blank"
   class="btn btn-primary">
    <i class="fas fa-print"></i>
</a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


</section>

<script type="text/javascript">

    $(document).ready(function() {
        $('#table-1').DataTable();
    });

    function cetak(id) {
        window.location.href = "index.php?id=" + id;
    }

</script>

<!-- Footer -->

<?php require("../template/footer.php"); ?>
