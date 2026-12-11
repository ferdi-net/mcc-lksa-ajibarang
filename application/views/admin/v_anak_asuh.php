<?php
$query = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
$jum_pesan = $query->num_rows();

$anak = $data->result_array();

function nilai_anak($row, $field)
{
    return isset($row[$field]) && $row[$field] !== null ? $row[$field] : '';
}

function tanggal_input($tanggal)
{
    if (empty($tanggal) || $tanggal == '0000-00-00') {
        return '';
    }
    return date('Y-m-d', strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Data Anak Asuh | MCC-LKSA MUHAMMADIYAH AJIBARANG</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport">

    <link rel="shortcut icon" href="<?php echo base_url('theme/images/panama.png'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/font-awesome/css/font-awesome.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/AdminLTE.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/skins/_all-skins.min.css'); ?>">

    <style>
        
/* Tampilan halaman Anak Asuh */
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
    box-shadow: 0 4px 18px rgba(48, 32, 79, .08);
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
    margin-right: 7px;
}

.btn-success {
    background: #25865b;
    border-color: #25865b;
}

.btn-primary {
    background: #7041a6;
    border-color: #7041a6;
}

.btn-primary:hover {
    background: #593184;
    border-color: #593184;
}

#tabelAnak {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

#tabelAnak thead th {
    background: #f1edf8;
    color: #493268;
    font-weight: 700;
    border-bottom: 2px solid #ded3ed;
    padding: 13px 10px;
    white-space: nowrap;
}

#tabelAnak tbody td {
    padding: 12px 10px;
    vertical-align: middle !important;
    color: #444;
}

#tabelAnak tbody tr:hover {
    background: #faf8fd;
}

.table th,
.table td {
    vertical-align: middle !important;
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

.modal-body .form-group {
    margin-bottom: 15px;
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

.modal-body .form-control:focus {
    border-color: #8b61ba;
}

.modal-footer {
    padding: 15px 20px;
    background: #faf9fc;
}

.detail-label {
    font-weight: bold;
    width: 38%;
    color: #493268;
    background: #f8f5fc;
}

.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 6px 9px;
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

    .box-header .btn {
        margin-bottom: 8px;
    }

    #tabelAnak {
        min-width: 850px;
    }
}

    </style>
  <?php $this->load->view('admin/v_admin_style'); ?>
</head>

<body class="hold-transition skin-purple sidebar-mini">
<div class="wrapper">

    <?php $this->load->view('admin/v_header'); ?>

    
<?php $this->load->view('admin/v_sidebar', array('active_menu' => 'anak_asuh')); ?>


    <div class="content-wrapper">

        <section class="content-header">
            <h1>
                Data Anak Asuh
                <small>Pengelolaan data anak asuh MCC-LKSA MUHAMMADIYAH AJIBARANG</small>
            </h1>
            <ol class="breadcrumb">
                <li><a href="<?php echo site_url('admin/dashboard'); ?>">
                    <i class="fa fa-dashboard"></i> Dashboard
                </a></li>
                <li class="active">Data Anak Asuh</li>
            </ol>
        </section>

        <section class="content">

<?php if ($this->session->flashdata('msg')): ?>
    <?php echo $this->session->flashdata('msg'); ?>
<?php endif; ?>

            <div class="box box-primary">
                <div class="box-header">
                    <button class="btn btn-success" data-toggle="modal" data-target="#modalTambah">
                        <i class="fa fa-plus"></i> Tambah Anak Asuh
                    </button>

                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalImport">
                        <i class="fa fa-file-excel-o"></i> Import Excel
                    </button>
                </div>

                <div class="box-body table-responsive">
                    <table id="tabelAnak" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Lengkap</th>
                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Pendidikan</th>
                                <th>Kelas</th>
                                <th>Status Klayan</th>
                                <th style="min-width:150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($anak as $i): ?>
                                <?php
                                    $id = (int) $i['anak_asuh_id'];
                                    $nama = nilai_anak($i, 'nama_lengkap');

if ($nama == '') {
    $nama = nilai_anak($i, 'anak_asuh_nama');
}
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo html_escape($nama); ?></td>
                                    <td><?php echo html_escape(nilai_anak($i, 'tempat_lahir') ?: '-'); ?></td>
                                    <td>
                                        <?php
                                        echo !empty($i['tanggal_lahir'])
                                            ? date('d-m-Y', strtotime($i['tanggal_lahir']))
                                            : '-';
                                        ?>
                                    </td>
                                    <td><?php echo html_escape(nilai_anak($i, 'pendidikan') ?: '-'); ?></td>
                                    <td><?php echo html_escape(nilai_anak($i, 'kelas') ?: '-'); ?></td>
                                    <td><?php echo html_escape(nilai_anak($i, 'status_klayan') ?: '-'); ?></td>
                                    <td class="aksi">
                                        <button class="btn btn-info btn-xs" data-toggle="modal"
                                            data-target="#detail<?php echo $id; ?>" title="Detail">
                                            <i class="fa fa-eye"></i>
                                        </button>

                                        <button class="btn btn-warning btn-xs" data-toggle="modal"
                                            data-target="#edit<?php echo $id; ?>" title="Edit">
                                            <i class="fa fa-pencil"></i>
                                        </button>

                                        <button class="btn btn-danger btn-xs" data-toggle="modal"
                                            data-target="#hapus<?php echo $id; ?>" title="Hapus">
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
            <strong>Copyright &copy; <?php echo date('Y'); ?>
                MCC-LKSA MUHAMMADIYAH AJIBARANG.
            </strong>
        </center>
    </footer>
</div>

<!-- FORM TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo site_url('admin/anak_asuh/simpan_anak_asuh'); ?>" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Tambah Data Anak Asuh</h4>
                </div>

                <div class="modal-body">
                    <?php
                    $fields = array(
                        'nomor_urut' => 'Nomor Urut',
                        'nama_lengkap' => 'Nama Lengkap',
                        'tempat_lahir' => 'Tempat Lahir',
                        'tanggal_lahir' => 'Tanggal Lahir',
                        'nik' => 'Nomor NIK',
                        'no_kk' => 'Nomor KK',
                        'alamat_lengkap' => 'Alamat Lengkap',
                        'nama_ibu' => 'Nama Ibu',
                        'nama_ayah' => 'Nama Ayah',
                        'wali' => 'Wali',
                        'tanggal_masuk_panti' => 'Tanggal Masuk Panti',
                        'akte' => 'Akte',
                        'kip' => 'KIP',
                        'kis' => 'KIS',
                        'status_klayan' => 'Status Klayan',
                        'pendidikan' => 'Pendidikan',
                        'kelas' => 'Kelas'
                    );
                    ?>

                    <?php foreach ($fields as $field => $label): ?>
                        <div class="form-group">
                            <label><?php echo $label; ?></label>

                            <?php if ($field == 'alamat_lengkap'): ?>
                                <textarea name="<?php echo $field; ?>" class="form-control" rows="2"></textarea>
                            <?php elseif ($field == 'tanggal_lahir' || $field == 'tanggal_masuk_panti'): ?>
                                <input type="date" name="<?php echo $field; ?>" class="form-control">
                            <?php else: ?>
                                <input type="text" name="<?php echo $field; ?>"
                                    class="form-control"
                                    <?php echo $field == 'nama_lengkap' ? 'required' : ''; ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FORM IMPORT EXCEL -->
<div class="modal fade" id="modalImport">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo site_url('admin/anak_asuh/import_excel'); ?>"
                method="post" enctype="multipart/form-data">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Import Data Anak Asuh</h4>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        Fitur impor hanya untuk mengisi data awal. Data yang sudah tersedia tidak akan diimpor ulang.
                    </div>

                    <label>Pilih File Excel (.xlsx)</label>
                    <input type="file" name="file_excel" class="form-control"
                        accept=".xlsx" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DETAIL, EDIT, DAN HAPUS -->
<?php foreach ($anak as $i): ?>
    <?php
        $id = (int) $i['anak_asuh_id'];
        $nama = nilai_anak($i, 'nama_lengkap');

if ($nama == '') {
    $nama = nilai_anak($i, 'anak_asuh_nama');
}
    ?>

    <!-- DETAIL -->
    <div class="modal fade" id="detail<?php echo $id; ?>">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Detail Anak Asuh</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <?php foreach ($fields as $field => $label): ?>
                            <tr>
                                <td class="detail-label"><?php echo $label; ?></td>
                                <td>
                                    <?php echo nl2br(html_escape(nilai_anak($i, $field) ?: '-')); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT -->
    <div class="modal fade" id="edit<?php echo $id; ?>">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?php echo site_url('admin/anak_asuh/update_anak_asuh'); ?>" method="post">
                    <input type="hidden" name="kode" value="<?php echo $id; ?>">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Edit Data Anak Asuh</h4>
                    </div>

                    <div class="modal-body">
                        <?php foreach ($fields as $field => $label): ?>
                            <div class="form-group">
                                <label><?php echo $label; ?></label>

                                <?php if ($field == 'alamat_lengkap'): ?>
                                    <textarea name="<?php echo $field; ?>" class="form-control"
                                        rows="2"><?php echo html_escape(nilai_anak($i, $field)); ?></textarea>
                                <?php elseif ($field == 'tanggal_lahir' || $field == 'tanggal_masuk_panti'): ?>
                                    <input type="date" name="<?php echo $field; ?>"
                                        class="form-control"
                                        value="<?php echo tanggal_input(nilai_anak($i, $field)); ?>">
                                <?php else: ?>
                                    <input type="text" name="<?php echo $field; ?>"
                                        class="form-control"
                                        value="<?php echo html_escape(nilai_anak($i, $field)); ?>"
                                        <?php echo $field == 'nama_lengkap' ? 'required' : ''; ?>>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fa fa-save"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- HAPUS -->
    <div class="modal fade" id="hapus<?php echo $id; ?>">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?php echo site_url('admin/anak_asuh/hapus_anak_asuh'); ?>" method="post">
                    <input type="hidden" name="kode" value="<?php echo $id; ?>">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Hapus Data Anak Asuh</h4>
                    </div>

                    <div class="modal-body">
                        Apakah kamu yakin ingin menghapus data
                        <strong><?php echo html_escape($nama); ?></strong>?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-trash"></i> Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script src="<?php echo base_url('assets/plugins/jQuery/jquery-2.2.3.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/bootstrap/js/bootstrap.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/dist/js/app.min.js'); ?>"></script>

<script>
$(function () {
    $('#tabelAnak').DataTable({
        "pageLength": 10,
        "ordering": true,
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "zeroRecords": "Data anak asuh tidak ditemukan",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Belum ada data",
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

</body>
</html>