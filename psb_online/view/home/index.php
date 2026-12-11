<!-- Header -->
<?php
  $title = "Dashboard";
  require("../template/header.php");

  include('../../config/connection.php');
?>

<!-- Isi Dashboard -->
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

  <!-- Statistik -->
  <div class="row">

    <!-- Total Admin -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-primary">
          <i class="far fa-user"></i>
        </div>

        <div class="card-wrap">
          <div class="card-header">
            <h4>Total Admin</h4>
          </div>

          <div class="card-body">
            <?php
              $query_admin = mysqli_query(
                $conn,
                "SELECT id FROM user WHERE hak = 'admin'"
              );

              echo mysqli_num_rows($query_admin);
            ?>
          </div>
        </div>
      </div>
    </div>


    <!-- Total Pegawai -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-info">
          <i class="far fa-user"></i>
        </div>

        <div class="card-wrap">
          <div class="card-header">
            <h4>Total Pegawai</h4>
          </div>

          <div class="card-body">
            <?php
              $query_pegawai = mysqli_query(
                $conn,
                "SELECT id FROM user WHERE hak = 'pegawai'"
              );

              echo mysqli_num_rows($query_pegawai);
            ?>
          </div>
        </div>
      </div>
    </div>


    <!-- Pendaftar Tahun Ini -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">

        <div class="card-icon bg-warning">
          <i class="far fa-file"></i>
        </div>

        <div class="card-wrap">

          <div class="card-header">
            <h4>Pendaftar Tahun Ini</h4>
          </div>

          <div class="card-body">
            <?php
              $tahun_sekarang = date('Y');

              $query_tahun = mysqli_query(
                $conn,
                "SELECT id_administrasi
                 FROM administrasi
                 WHERE YEAR(tgl_buat) = '$tahun_sekarang'"
              );

              echo mysqli_num_rows($query_tahun);
            ?>
          </div>

        </div>
      </div>
    </div>


    <!-- Total Pendaftar -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">

      <div class="card card-statistic-1">

        <div class="card-icon bg-danger">
          <i class="fas fa-users"></i>
        </div>

        <div class="card-wrap">

          <div class="card-header">
            <h4>Total Pendaftar</h4>
          </div>

          <div class="card-body">
            <?php
              $query_total = mysqli_query(
                $conn,
                "SELECT id_administrasi FROM administrasi"
              );

              echo mysqli_num_rows($query_total);
            ?>
          </div>

        </div>
      </div>
    </div>

  </div>


  <!-- ==========================================
       PENDAFTARAN TERBARU
  =========================================== -->

  <div class="row">

    <div class="col-12">

      <div class="card">

        <div class="card-header">

          <h4>
            <i class="fas fa-user-plus mr-2"></i>
            Pendaftaran Terbaru
          </h4>

          <div class="card-header-action">
<a href="../administrasi/tampilData.php"
   class="btn btn-primary">

  <i class="fas fa-list mr-1"></i>
  Lihat Semua

</a>

          </div>

        </div>


        <div class="card-body">

          <div class="table-responsive">

            <table class="table table-striped table-hover">

              <thead>

                <tr>

                  <th width="60">No</th>

                  <th>No. Pendaftaran</th>

                  <th>Nama Calon Anak Asuh</th>

                  <th>Kriteria</th>

                  <th>Tanggal Daftar</th>

                  <th>Status</th>

                </tr>

              </thead>


              <tbody>

                <?php

                  $query_pendaftaran = mysqli_query(
                    $conn,

                    "SELECT
                        a.id_administrasi,
                        a.nomor_pendaftaran,
                        a.tanggal_daftar,
                        a.status_pendaftaran,
                        s.Nama_Peserta_Didik,
                        s.Kriteria

                     FROM administrasi a

                     INNER JOIN identitas_anak_asuh s
                       ON a.id_identitas_anak_asuh = s.Id_Identitas_anak_asuh

                     ORDER BY a.id_administrasi DESC

                     LIMIT 5"
                  );

                  $no = 1;

                  if (mysqli_num_rows($query_pendaftaran) > 0) {

                    while ($data = mysqli_fetch_assoc($query_pendaftaran)) {

                ?>

                      <tr>

                        <td>
                          <?= $no++; ?>
                        </td>


                        <td>

                          <strong>
                            <?= htmlspecialchars(
                              $data['nomor_pendaftaran']
                            ); ?>
                          </strong>

                        </td>


                        <td>

                          <?= htmlspecialchars(
                            $data['Nama_Peserta_Didik']
                          ); ?>

                        </td>


                        <td>

                          <span class="badge badge-info">

                            <?= htmlspecialchars(
                              $data['Kriteria']
                            ); ?>

                          </span>

                        </td>


                        <td>

                          <?php

                            if (!empty($data['tanggal_daftar'])) {

                              echo date(
                                'd-m-Y H:i',
                                strtotime(
                                  $data['tanggal_daftar']
                                )
                              );

                            } else {

                              echo '-';

                            }

                          ?>

                        </td>


                        <td>

                          <?php

                            if (
                              $data['status_pendaftaran']
                              == 'menunggu'
                            ) {

                              echo '<span class="badge badge-warning">
                                      Menunggu
                                    </span>';

                            } elseif (
                              $data['status_pendaftaran']
                              == 'diterima'
                            ) {

                              echo '<span class="badge badge-success">
                                      Diterima
                                    </span>';

                            } elseif (
                              $data['status_pendaftaran']
                              == 'ditolak'
                            ) {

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

                      </tr>

                <?php

                    }

                  } else {

                ?>

                    <tr>

                      <td
                        colspan="6"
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

</section>


<!-- Footer -->
<?php require("../template/footer.php"); ?>