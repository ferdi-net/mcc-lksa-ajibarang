
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$daftar_anak = $data->result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Data Anak Asuh | MCC-LKSA Muhammadiyah Ajibarang</title>

    <link rel="shortcut icon" href="<?php echo base_url().'theme/images/panama.png'; ?>">

    <link rel="stylesheet" href="<?php echo base_url().'theme/css/bootstrap.min.css'; ?>">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/font-awesome.min.css'; ?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/simple-line-icons.css'; ?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/fullcalendar.min.css'; ?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/owl.carousel.min.css'; ?>">
    <link href="<?php echo base_url().'theme/css/style.css'; ?>" rel="stylesheet">

    <style>
        .anak-section {
            background: #f5f7fb;
            padding: 65px 0 75px;
            min-height: 500px;
        }

        .anak-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .anak-heading h2 {
            color: #1E3A8A;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .anak-heading p {
            max-width: 800px;
            margin: auto;
            font-size: 17px;
            line-height: 1.8;
            color: #64748b;
        }

        .anak-search {
            max-width: 550px;
            margin: 0 auto 35px;
        }

        .anak-search input {
            height: 48px;
            border: 1px solid #dce3ef;
            border-radius: 10px;
            padding: 10px 18px;
            box-shadow: none;
        }

        .anak-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 25px;
            min-height: 245px;
            box-shadow: 0 5px 18px rgba(30, 58, 138, .06);
            transition: .3s;
        }

        .anak-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, .12);
        }

        .anak-number {
            display: inline-block;
            background: #eaf0ff;
            color: #1E3A8A;
            font-size: 12px;
            font-weight: bold;
            padding: 7px 13px;
            border-radius: 20px;
            margin-bottom: 16px;
        }

        .anak-card h4 {
            color: #1E3A8A;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .anak-info {
            color: #555;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 9px;
        }

        .anak-info i {
            color: #1E3A8A;
            width: 20px;
        }

        .anak-status {
            display: inline-block;
            background: #e8f7ed;
            color: #25834b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }

        .anak-status.kosong {
            background: #f1f2f5;
            color: #666;
        }

        .anak-empty {
            text-align: center;
            background: #fff;
            padding: 45px 20px;
            border-radius: 12px;
            border: 1px solid #e8edf5;
            color: #777;
        }

        .anak-empty i {
            font-size: 40px;
            color: #9aa9c6;
            margin-bottom: 15px;
        }

        .anak-pagination {
            text-align: center;
            margin-top: 25px;
        }

        .anak-pagination a,
        .anak-pagination strong {
            display: inline-block;
            padding: 9px 14px;
            margin: 3px;
            border-radius: 6px;
            background: #fff;
            border: 1px solid #dce3ef;
            color: #1E3A8A;
        }

        .anak-pagination strong {
            background: #1E3A8A;
            color: #fff;
        }

        @media(max-width: 767px) {
            .anak-section {
                padding: 40px 0;
            }

            .anak-heading h2 {
                font-size: 24px;
            }

            .anak-heading p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<!--============================= HEADER =============================-->

<div class="header-topbar" style="background-color:#1E3A8A;">
    <div class="container">
        <div class="row">

            <div class="col-xs-6 col-sm-8 col-md-9">
                <div class="header-top_address">

                    <div class="header-top_list">
                        <span class="icon-phone"></span>
                        (0281) 571667
                    </div>

                    <div class="header-top_list">
                        <span class="icon-envelope-open"></span>
                        Email: pantimuhammadiyahajibarang@gmail.com
                    </div>

                    <div class="header-top_list">
                        <span class="icon-location-pin"></span>
                        Jl. PKU No. 7, Ajibarang Kulon, Banyumas
                    </div>

                </div>

                <div class="header-top_login2">
                    <a href="<?php echo site_url('contact'); ?>">Hubungi Kami</a>
                </div>
            </div>

            <div class="col-xs-6 col-sm-4 col-md-3">
                <div class="header-top_login mr-sm-3">
                    <a href="<?php echo site_url('admin/login'); ?>">Login</a>
                </div>
            </div>

        </div>
    </div>
</div>

<div data-toggle="affix" style="border-bottom:solid 1px #f2f2f2;">
    <div class="container nav-menu2">
        <div class="row">
            <div class="col-md-12">

                <nav class="navbar navbar2 navbar-toggleable-md navbar-light bg-faded">

                    <button class="navbar-toggler navbar-toggler2 navbar-toggler-right"
                        type="button"
                        data-toggle="collapse"
                        data-target="#navbarNavDropdown">

                        <span class="icon-menu"></span>
                    </button>

                    <a href="<?php echo site_url(''); ?>" class="navbar-brand nav-brand2">
                        <img class="img img-responsive"
                            width="100px"
                            src="<?php echo base_url().'theme/images/logo-sd1.jpg'; ?>"
                            alt="Logo Panti">
                    </a>

                    <div class="collapse navbar-collapse justify-content-end"
                        id="navbarNavDropdown">

                        <ul class="navbar-nav">

    <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url(''); ?>">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url('about'); ?>">Profil</a>
                                </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('anak_asuh'); ?>">Anak Asuh</a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="<?php echo site_url('assatidz'); ?>">Dewan Asatidz</a>
</li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('program'); ?>">Program</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('donasi'); ?>">Donasi</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('galeri'); ?>">Galeri</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('contact'); ?>">Contact</a>
    </li>
                                <li class="nav-item">
                                    <a class="nav-link"
                                        href="<?php echo site_url('psb_online/view/halaman/index.php'); ?>">psb_online</a>
                                </li>
                        </ul>
                    </div>

                </nav>
            </div>
        </div>
    </div>
</div>

<!--============================= END HEADER =============================-->


<!--============================= DATA ANAK ASUH =============================-->

<section class="anak-section">
    <div class="container">

        <div class="anak-heading">
            <h2>Data Anak Asuh</h2>

            <p>
                Berikut merupakan informasi anak asuh Panti Asuhan
                Muhammadiyah Ajibarang yang mendapatkan pembinaan,
                pendampingan, dan pendidikan untuk membentuk generasi
                yang mandiri serta berakhlak mulia.
            </p>
        </div>

        <!-- Pencarian -->
        <div class="anak-search">
            <input type="text"
                id="cariAnak"
                class="form-control"
                placeholder="Cari nama anak asuh atau pendidikan...">
        </div>

        <!-- Daftar Anak -->
        <div class="row" id="daftarAnak">

            <?php if (!empty($daftar_anak)): ?>

                <?php $no = 1; foreach ($daftar_anak as $row): ?>

                    <?php
                        $nama = isset($row->nama_lengkap) ? $row->nama_lengkap : '';
                        $tempat = isset($row->tempat_lahir) ? $row->tempat_lahir : '';
                        $tanggal = isset($row->tanggal_lahir) ? $row->tanggal_lahir : '';
                        $pendidikan = isset($row->pendidikan) ? $row->pendidikan : '';
                        $kelas = isset($row->kelas) ? $row->kelas : '';
                        $status = isset($row->status_klayan) ? $row->status_klayan : '';

                        $tanggal_tampil = '-';

                        if (!empty($tanggal) && $tanggal != '0000-00-00') {
                            $tanggal_tampil = date('d-m-Y', strtotime($tanggal));
                        }

                        $pencarian = strtolower(
                            $nama.' '.$tempat.' '.$pendidikan.' '.$kelas.' '.$status
                        );
                    ?>

                    <div class="col-xs-12 col-sm-6 col-md-4 item-anak"
                        data-search="<?php echo html_escape($pencarian); ?>">

                        <div class="anak-card">

                            <span class="anak-number">
                                Anak Asuh #<?php echo $no++; ?>
                            </span>

                            <h4>
                                <?php echo html_escape($nama); ?>
                            </h4>

                            <div class="anak-info">
                                <i class="fa fa-map-marker"></i>
                                Tempat lahir:
                                <?php echo html_escape($tempat ?: '-'); ?>
                            </div>

                            <div class="anak-info">
                                <i class="fa fa-calendar"></i>
                                Tanggal lahir:
                                <?php echo html_escape($tanggal_tampil); ?>
                            </div>

                            <div class="anak-info">
                                <i class="fa fa-graduation-cap"></i>
                                Pendidikan:
                                <?php echo html_escape($pendidikan ?: '-'); ?>
                            </div>

                            <div class="anak-info">
                                <i class="fa fa-book"></i>
                                Kelas:
                                <?php echo html_escape($kelas ?: '-'); ?>
                            </div>

                            <?php if (!empty($status)): ?>
                                <span class="anak-status">
                                    <?php echo html_escape($status); ?>
                                </span>
                            <?php else: ?>
                                <span class="anak-status kosong">
                                    Status belum tersedia
                                </span>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-md-12">
                    <div class="anak-empty">
                        <i class="fa fa-users"></i>
                        <h4>Data Anak Asuh Belum Tersedia</h4>
                        <p>Informasi anak asuh belum dapat ditampilkan.</p>
                    </div>
                </div>

            <?php endif; ?>

        </div>

        <div id="hasilKosong" class="anak-empty" style="display:none;">
            <i class="fa fa-search"></i>
            <h4>Data Tidak Ditemukan</h4>
            <p>Silakan gunakan kata pencarian yang berbeda.</p>
        </div>

        <!-- Pagination -->
        <div class="anak-pagination">
            <?php echo $page; ?>
        </div>

    </div>
</section>

<!--============================= END DATA ANAK ASUH =============================-->


<!--============================= FOOTER =============================-->

<footer style="background-color:#1E3A8A;">
    <div class="container">
        <div class="row">

            <div class="col-md-3">
                <div class="foot-logo">

                    <a href="<?php echo site_url(); ?>">
                        <img src="<?php echo base_url().'theme/images/panama.png'; ?>"
                            class="img-fluid"
                            alt="Logo Panti"
                            width="100px">
                    </a>

                    <p>
                        Copyright © <?php echo date('Y'); ?><br>
                        MCC-LKSA Muhammadiyah Ajibarang<br>
                        All Rights Reserved.
                    </p>

                </div>
            </div>

            <div class="col-md-3">
                <div class="sitemap">
                    <h3>Menu Utama</h3>

                    <ul>
                        <li><a href="<?php echo site_url(); ?>">Beranda</a></li>
                        <li><a href="<?php echo site_url('about'); ?>">Profil Panti</a></li>
                        <li><a href="<?php echo site_url('anak_asuh'); ?>">Anak Asuh</a></li>
                        <li><a href="<?php echo site_url('assatidz'); ?>">Dewan Asatidz</a></li>
                        <li><a href="<?php echo site_url('galeri'); ?>">Galeri</a></li>
                        <li><a href="<?php echo site_url('contact'); ?>">Kontak</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-3">
                <div class="sitemap">
                    <h3>Layanan Panti</h3>

                    <ul>
                        <li><a href="<?php echo site_url('program'); ?>">Program Panti</a></li>
                        <li><a href="<?php echo site_url('donasi'); ?>">Donasi</a></li>
                        <li><a href="<?php echo site_url('pengumuman'); ?>">Informasi Terbaru</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-3">
                <div class="address">
                    <h3>Hubungi Kami</h3>

                    <p>
                        MCC-LKSA Muhammadiyah Ajibarang (LSM)<br>
                        Jl. PKU No. 7, Ajibarang Kulon<br>
                        Kecamatan Ajibarang<br>
                        Kabupaten Banyumas<br>
                        Jawa Tengah 53163
                    </p>

                    <p>
                        Telepon: (0281) 571667<br>
                        Email: pantimuhammadiyahajibarang@gmail.com
                    </p>

                    <ul class="footer-social-icons">

                        <li>
                            <a href="https://maps.app.goo.gl/YUWwPsFsVpNXsspf8"
                                target="_blank">
                                <i class="fa fa-map-marker"></i>
                            </a>
                        </li>

                        <li>
                            <a href="https://wa.me/6282328174407"
                                target="_blank">
                                <i class="fa fa-whatsapp"></i>
                            </a>
                        </li>

                        <li>
                            <a href="https://www.facebook.com/pantiasuhanmuhammadiyah.ajibarang"
                                target="_blank">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>

        </div>
    </div>
</footer>

<!--============================= END FOOTER =============================-->


<!-- JAVASCRIPT -->

<script src="<?php echo base_url().'theme/js/jquery.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/tether.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/bootstrap.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/moment.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/fullcalendar.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/owl.carousel.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/validate.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/tweetie.min.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/subscribe.js'; ?>"></script>
<script src="<?php echo base_url().'theme/js/script.js'; ?>"></script>

<script>
$(document).ready(function () {

    $('#cariAnak').on('keyup', function () {

        var kata = $(this).val().toLowerCase();
        var jumlahTampil = 0;

        $('.item-anak').each(function () {

            var data = $(this).attr('data-search') || '';

            if (data.indexOf(kata) !== -1) {
                $(this).show();
                jumlahTampil++;
            } else {
                $(this).hide();
            }

        });

        if (jumlahTampil === 0 && $('.item-anak').length > 0) {
            $('#hasilKosong').show();
        } else {
            $('#hasilKosong').hide();
        }

    });

});
</script>

</body>
</html>
