
<?php
$query = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
$jum_pesan = $query->num_rows();

$query2 = $this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
$jum_comment = $query2->num_rows();

$assatidz = $data->result_array();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Data Dewan Assatidz | MCC-LKSA MUHAMMADIYAH AJIBARANG</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport">

    <link rel="shortcut icon" href="<?php echo base_url('theme/images/panama.png'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/font-awesome/css/font-awesome.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/AdminLTE.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/skins/_all-skins.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/toast/jquery.toast.min.css'); ?>">

    <style>
        .content-wrapper {
            background: #f5f3fa;
        }

        .content-header {
            padding: 22px 25px 10px;
        }

        .content-header h1 {
            color: #30204f;
            font-size: 25px;
            font-weight: 700;
        }

        .content-header h1 small {
            display: block;
            margin-top: 7px;
            color: #777;
            font-size: 13px;
        }

        .content {
            padding: 20px 25px;
        }

        .box.box-primary {
            border-top: 3px solid #7041a6;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(48,32,79,.08);
            overflow: hidden;
        }

        .box-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .box-body {
            padding: 20px;
        }

        .box-header .btn {
            border-radius: 7px;
            padding: 9px 15px;
            font-weight: 600;
        }

        .btn-primary {
            background: #7041a6;
            border-color: #7041a6;
        }

        .btn-primary:hover {
            background: #593184;
            border-color: #593184;
        }

        #tabelAssatidz {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        #tabelAssatidz thead th {
            background: #f1edf8;
            color: #493268;
            font-weight: 700;
            border-bottom: 2px solid #ded3ed;
            padding: 13px 10px;
            white-space: nowrap;
        }

        #tabelAssatidz tbody td {
            padding: 12px 10px;
            vertical-align: middle !important;
            color: #444;
        }

        #tabelAssatidz tbody tr:hover {
            background: #faf8fd;
        }

        .foto-assatidz {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
        }

        .aksi {
            white-space: nowrap;
        }

        .aksi .btn {
            margin: 2px;
            border-radius: 5px;
            padding: 5px 8px;
        }

        .modal-content {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .modal-header {
            background: #7041a6;
            color: white;
            padding: 16px 20px;
        }

        .modal-header .close {
            color: white;
            opacity: .9;
        }

        .modal-title {
            font-weight: 700;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-body label {
            color: #493268;
            font-weight: 600;
        }

        .modal-body .form-control {
            border-radius: 7px;
            border-color: #ddd;
            box-shadow: none;
        }

        .modal-footer {
            padding: 15px 20px;
            background: #faf9fc;
        }

        .main-footer {
            background: white;
            border-top: 1px solid #eee;
            padding: 18px;
        }

        @media (max-width: 767px) {
            .content-header,
            .content {
                padding-left: 12px;
                padding-right: 12px;
            }

            #tabelAssatidz {
                min-width: 850px;
            }
        }
    </style>
  <?php $this->load->view('admin/v_admin_style'); ?>
</head>

<body class="hold-transition skin-purple sidebar-mini">
<div class="wrapper">

    <?php $this->load->view('admin/v_header'); ?>

    <!-- SIDEBAR -->
    <?php $this->load->view('admin/v_sidebar', array('active_menu' => 'assatidz')); ?>

    <!-- KONTEN UTAMA: STRUKTUR SAMA DENGAN ANAK ASUH -->
    <div class="content-wrapper">

        <section class="content-header">
            <h1>
                Data Dewan Assatidz
                <small>Pengelolaan data dewan asatidz MCC-LKSA MUHAMMADIYAH AJIBARANG</small>
            </h1>

            <ol class="breadcrumb">
                <li>
                    <a href="<?php echo site_url('admin/dashboard'); ?>">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>
                <li class="active">Data Dewan Assatidz</li>
            </ol>
        </section>

        <section class="content">

            <div class="box box-primary">
                <div class="box-header">
                    <button class="btn btn-success" data-toggle="modal" data-target="#myModal">
                        <i class="fa fa-plus"></i> Tambah Dewan Assatidz
                    </button>
                </div>

                <div class="box-body table-responsive">
                    <table id="tabelAssatidz" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Tempat/Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Mata Pelajaran</th>
                                <th style="min-width:110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assatidz as $i): ?>
                                <?php
                                    $id = $i['assatidz_id'];
                                    $nip = $i['assatidz_nip'];
                                    $nama = $i['assatidz_nama'];
                                    $jenkel = $i['assatidz_jenkel'];
                                    $tmp_lahir = $i['assatidz_tmp_lahir'];
                                    $tgl_lahir = $i['assatidz_tgl_lahir'];
                                    $mapel = $i['assatidz_mapel'];
                                    $photo = $i['assatidz_photo'];
                                ?>
                                <tr>
                                    <td>
                                        <?php if (empty($photo)): ?>
                                            <img class="foto-assatidz"
                                                 src="<?php echo base_url('assets/images/user_blank.png'); ?>"
                                                 alt="Foto">
                                        <?php else: ?>
                                            <img class="foto-assatidz"
                                                 src="<?php echo base_url('assets/images/'.$photo); ?>"
                                                 alt="Foto">
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo html_escape($nip); ?></td>
                                    <td><?php echo html_escape($nama); ?></td>
                                    <td>
                                        <?php echo html_escape($tmp_lahir . ', ' . $tgl_lahir); ?>
                                    </td>
                                    <td>
                                        <?php echo ($jenkel == 'L') ? 'Laki-Laki' : 'Perempuan'; ?>
                                    </td>
                                    <td><?php echo html_escape($mapel); ?></td>
                                    <td class="aksi">
                                        <button class="btn btn-warning btn-xs"
                                                data-toggle="modal"
                                                data-target="#ModalEdit<?php echo $id; ?>"
                                                title="Edit">
                                            <i class="fa fa-pencil"></i>
                                        </button>

                                        <button class="btn btn-danger btn-xs"
                                                data-toggle="modal"
                                                data-target="#ModalHapus<?php echo $id; ?>"
                                                title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </div>

    <footer class="main-footer">
        <center>
            <strong>
                Copyright &copy; <?php echo date('Y'); ?>
                MCC-LKSA MUHAMMADIYAH AJIBARANG.
            </strong>
        </center>
    </footer>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Tambah Data Dewan Assatidz</h4>
            </div>

            <form action="<?php echo site_url('admin/assatidz/simpan_assatidz'); ?>"
                  method="post" enctype="multipart/form-data">

                <div class="modal-body">
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="xnip" class="form-control" placeholder="Masukkan NIP" required>
                    </div>

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="xnama" class="form-control" placeholder="Masukkan nama" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label><br>
                        <label class="radio-inline">
                            <input type="radio" name="xjenkel" value="L" checked> Laki-Laki
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="xjenkel" value="P"> Perempuan
                        </label>
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="xtmp_lahir" class="form-control" placeholder="Tempat lahir" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="text" name="xtgl_lahir" class="form-control"
                               placeholder="Contoh: 25 September 1993" required>
                    </div>

                    <div class="form-group">
                        <label>Mata Pelajaran</label>
                        <input type="text" name="xmapel" class="form-control"
                               placeholder="Contoh: Matematika" required>
                    </div>

                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="filefoto" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<?php foreach ($assatidz as $i): ?>
    <?php
        $id = $i['assatidz_id'];
        $nip = $i['assatidz_nip'];
        $nama = $i['assatidz_nama'];
        $jenkel = $i['assatidz_jenkel'];
        $tmp_lahir = $i['assatidz_tmp_lahir'];
        $tgl_lahir = $i['assatidz_tgl_lahir'];
        $mapel = $i['assatidz_mapel'];
        $photo = $i['assatidz_photo'];
    ?>

    <div class="modal fade" id="ModalEdit<?php echo $id; ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Edit Data Dewan Assatidz</h4>
                </div>

                <form action="<?php echo site_url('admin/assatidz/update_assatidz'); ?>"
                      method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <input type="hidden" name="kode" value="<?php echo $id; ?>">
                        <input type="hidden" name="gambar" value="<?php echo html_escape($photo); ?>">

                        <div class="form-group">
                            <label>NIP</label>
                            <input type="text" name="xnip" class="form-control"
                                   value="<?php echo html_escape($nip); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="xnama" class="form-control"
                                   value="<?php echo html_escape($nama); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label><br>
                            <label class="radio-inline">
                                <input type="radio" name="xjenkel" value="L"
                                    <?php echo ($jenkel == 'L') ? 'checked' : ''; ?>>
                                Laki-Laki
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="xjenkel" value="P"
                                    <?php echo ($jenkel == 'P') ? 'checked' : ''; ?>>
                                Perempuan
                            </label>
                        </div>

                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="xtmp_lahir" class="form-control"
                                   value="<?php echo html_escape($tmp_lahir); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="text" name="xtgl_lahir" class="form-control"
                                   value="<?php echo html_escape($tgl_lahir); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Mata Pelajaran</label>
                            <input type="text" name="xmapel" class="form-control"
                                   value="<?php echo html_escape($mapel); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Ganti Foto</label>
                            <input type="file" name="filefoto" class="form-control">
                            <?php if (!empty($photo)): ?>
                                <p class="help-block">Foto saat ini: <?php echo html_escape($photo); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div class="modal fade" id="ModalHapus<?php echo $id; ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data Dewan Assatidz</h4>
                </div>

                <form action="<?php echo site_url('admin/assatidz/hapus_assatidz'); ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="kode" value="<?php echo $id; ?>">
                        <input type="hidden" name="gambar" value="<?php echo html_escape($photo); ?>">

                        <p>Apakah kamu yakin ingin menghapus data <strong><?php echo html_escape($nama); ?></strong>?</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- JAVASCRIPT -->
<script src="<?php echo base_url('assets/plugins/jQuery/jquery-2.2.3.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/bootstrap/js/bootstrap.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/slimScroll/jquery.slimscroll.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/fastclick/fastclick.js'); ?>"></script>
<script src="<?php echo base_url('assets/dist/js/app.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/dist/js/demo.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/toast/jquery.toast.min.js'); ?>"></script>

<script>
$(document).ready(function() {
    $('#tabelAssatidz').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "paginate": {
                "first": "Awal",
                "last": "Akhir",
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>

<?php if ($this->session->flashdata('msg') == 'success'): ?>
<script>
$.toast({
    heading: 'Berhasil',
    text: 'Data Dewan Assatidz berhasil disimpan.',
    icon: 'success',
    position: 'bottom-right'
});
</script>
<?php elseif ($this->session->flashdata('msg') == 'info'): ?>
<script>
$.toast({
    heading: 'Informasi',
    text: 'Data Dewan Assatidz berhasil diperbarui.',
    icon: 'info',
    position: 'bottom-right'
});
</script>
<?php elseif ($this->session->flashdata('msg') == 'success-hapus'): ?>
<script>
$.toast({
    heading: 'Berhasil',
    text: 'Data Dewan Assatidz berhasil dihapus.',
    icon: 'success',
    position: 'bottom-right'
});
</script>
<?php elseif ($this->session->flashdata('msg') == 'warning'): ?>
<script>
$.toast({
    heading: 'Peringatan',
    text: 'Foto gagal diunggah. Periksa kembali format dan ukuran file.',
    icon: 'warning',
    position: 'bottom-right'
});
</script>
<?php endif; ?>

</body>
</html>
