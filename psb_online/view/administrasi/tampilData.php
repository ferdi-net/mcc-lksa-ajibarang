<!-- Header -->
<?php
$title = "Data Pendaftaran Calon Anak Asuh";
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

          <div class="card-header">

            <div>
              <h4 class="mb-0">Daftar Pendaftar</h4>

              <small class="text-muted">
                Data calon anak asuh yang telah melakukan pendaftaran.
              </small>
            </div>

          </div>

          <div class="card-body">

            <div class="table-responsive">

              <table class="table table-striped" id="table-1">

                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th>No. Pendaftaran</th>
                    <th>Nama Calon Anak Asuh</th>
                    <th>NIK</th>
<th>Tanggal Lahir</th>
<th>Kriteria</th>
<th>Tanggal Daftar</th>
<th>Dokumen SK</th>
<th>Status</th>
<th class="text-center">Action</th>
                  </tr>
                </thead>

                <tbody>

                <?php

                include('../../config/connection.php');

                $no = 1;

                $query = mysqli_query($conn, "

                    SELECT
    a.id_administrasi,
    a.nomor_pendaftaran,
    a.tanggal_daftar,
    a.status_pendaftaran,
    s.Id_Identitas_anak_asuh,
    s.Nama_Peserta_Didik,
    s.NIK,
    s.Tanggal_Lahir,
    s.Kriteria,
    s.dokumen_surat_keterangan

                    FROM administrasi a

                    INNER JOIN identitas_anak_asuh s
                        ON a.id_identitas_anak_asuh =
                           s.Id_Identitas_anak_asuh

                    ORDER BY a.id_administrasi DESC

                ");

                if (!$query) {
                    die(
                        "Query gagal: " .
                        mysqli_error($conn)
                    );
                }

                if (mysqli_num_rows($query) > 0) {

                    while ($row = mysqli_fetch_assoc($query)) {

                ?>

                    <tr>

                      <td class="text-center">
                        <?= $no++; ?>
                      </td>

                      <td>
                        <strong>
                          <?= htmlspecialchars(
                              $row['nomor_pendaftaran'] ?? '-'
                          ); ?>
                        </strong>
                      </td>

                      <td>
                        <?= htmlspecialchars(
                            $row['Nama_Peserta_Didik'] ?? '-'
                        ); ?>
                      </td>
                      <td>
    <?= htmlspecialchars($row['NIK'] ?? '-'); ?>
</td>

<td>
    <?= !empty($row['Tanggal_Lahir'])
        ? date('d-m-Y', strtotime($row['Tanggal_Lahir']))
        : '-'; ?>
</td>
                      <td>

                        <?php

                        $kriteria = $row['Kriteria'] ?? '-';

                        if ($kriteria == 'Yatim Piatu') {

                            echo '<span class="badge badge-danger">
                                    Yatim Piatu
                                  </span>';

                        } elseif ($kriteria == 'Yatim') {

                            echo '<span class="badge badge-warning">
                                    Yatim
                                  </span>';

                        } elseif ($kriteria == 'Piatu') {

                            echo '<span class="badge badge-info">
                                    Piatu
                                  </span>';

                        } elseif ($kriteria == 'Fakir Miskin') {

                            echo '<span class="badge badge-primary">
                                    Fakir Miskin
                                  </span>';

                        } elseif ($kriteria == 'Terlantar') {

                            echo '<span class="badge badge-secondary">
                                    Terlantar
                                  </span>';

                        } else {

                            echo '<span class="badge badge-light">
                                    -
                                  </span>';
                        }

                        ?>

                      </td>

                      <td>

                        <?php

                        if (!empty($row['tanggal_daftar'])) {

                            echo date(
                                'd-m-Y H:i',
                                strtotime($row['tanggal_daftar'])
                            );

                        } else {

                            echo '-';

                        }

                        ?>

                      </td>
<td>
    <?php if (!empty($row['dokumen_surat_keterangan'])): ?>
        <a
            href="lihatSK.php?id=<?= (int) $row['Id_Identitas_anak_asuh']; ?>"
            class="btn btn-info btn-sm"
        >
            <i class="fas fa-file-alt"></i> Lihat SK
        </a>
    <?php else: ?>
        <span class="badge badge-secondary">
            Belum ada dokumen
        </span>
    <?php endif; ?>
</td>
                      <td>

                        <?php

                        $status =
                            $row['status_pendaftaran'] ?? '';

                        if ($status == 'menunggu') {

                            echo '<span class="badge badge-warning">
                                    Menunggu
                                  </span>';

                        } elseif ($status == 'diterima') {

                            echo '<span class="badge badge-success">
                                    Diterima
                                  </span>';

                        } elseif ($status == 'ditolak') {

                            echo '<span class="badge badge-danger">
                                    Ditolak
                                  </span>';

                        } else {

                            echo '<span class="badge badge-secondary">
                                    -
                                  </span>';
                        }

                        ?>

                      </td>

                      <td
                        class="text-center"
                        width="120px"
                      >

                        
<a
    href="ubahData.php?id=<?= $row['id_administrasi']; ?>"
    class="btn btn-warning"
    title="Ubah Status"
>
    <i class="fas fa-pencil-alt"></i>
</a>

<?php if (!empty($row['dokumen_surat_keterangan'])): ?>
    <a
        href="lihatSK.php?id=<?= (int) $row['Id_Identitas_anak_asuh']; ?>"
        class="btn btn-info"
        title="Lihat SK"
    >
        <i class="fas fa-file-alt"></i>
    </a>
<?php else: ?>
    <span class="badge badge-warning">SK belum diunggah</span>
<?php endif; ?>


                      </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                      <td
                        colspan="10"
                        class="text-center text-muted"
                      >

                        <i class="fas fa-info-circle mr-1"></i>

                        Belum ada data pendaftaran.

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

<script type="text/javascript">

  $(document).ready(function () {

    $('#table-1').DataTable();

  });

</script>

<?php
require("../template/footer.php");
?>