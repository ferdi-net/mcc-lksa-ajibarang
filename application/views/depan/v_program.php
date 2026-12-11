<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Progam Panti</title>
    <link rel="shorcut icon" href="<?php echo base_url() . 'theme/images/panama.png' ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/bootstrap.min.css' ?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/font-awesome.min.css' ?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/simple-line-icons.css' ?>">
    <!-- Calendar Css -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/fullcalendar.min.css' ?>" />
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/owl.carousel.min.css' ?>">
    <!-- Main CSS -->
    <link href="<?php echo base_url() . 'theme/css/style.css' ?>" rel="stylesheet">
</head>
<style>
.card{
    border:none;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    height:250px;
    object-fit:cover;
}

.card-body{
    background:#ffffff;
}

.card-body h5{
    font-weight:bold;
    color:#2c3e50;
}
</style>
<body>
    <!--============================= HEADER =============================-->
    <div class="header-topbar" style="background-color:#1E3A8A;">
        <div class="container">
            <div class="row">
                <div class="col-xs-6 col-sm-8 col-md-9">
                    <div class="header-top_address">
                        <div class="header-top_list">
    <span class="icon-phone"></span>(0281) 571667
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
                        <button class="navbar-toggler navbar-toggler2 navbar-toggler-right" type="button"
                            data-toggle="collapse" data-target="#navbarNavDropdown">
                            <span class="icon-menu"></span>
                        </button>
                        <a href="<?php echo site_url(''); ?>" class="navbar-brand nav-brand2"><img
                                class="img img-responsive" width="100px;"
                                src="<?php echo base_url() . 'theme/images/logo-sd1.jpg' ?>"></a>
                        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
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
    <section>
    </section>
    <!--//END HEADER -->
    <!--============================= PROGRAM PANTI =============================-->
<section class="events">
    <div class="container">

        <!-- Judul Halaman -->
        <div class="text-center mb-5">
            <h2 style="color:#1E3A8A;font-weight:bold;">
                Program Unggulan Panti
            </h2>
            <p style="font-size:18px;">
                MCC-LKSA Muhammadiyah Ajibarang menyelenggarakan berbagai
                program pembinaan pendidikan dan keagamaan untuk membentuk
                generasi yang berakhlak mulia, berilmu, dan mandiri.
            </p>
        </div>

        <!-- Bagian 1: Dokumentasi Kegiatan (Di Atas) -->
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2>Dokumentasi Kegiatan</h2>
                <p class="mx-auto mb-0" style="max-width: 720px;">
                    Dokumentasi berbagai kegiatan pembinaan dan pendidikan
                    yang dilaksanakan di MCC-LKSA Muhammadiyah Ajibarang.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="<?php echo base_url('theme/images/tahfidz.jpg'); ?>"
                         class="img-fluid"
                         alt="Tahfidz">
                    <div class="card-body text-center">
                        <h5>Tahfidz Al-Qur'an</h5>
                        <p>Kegiatan hafalan dan murojaah Al-Qur'an.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="<?php echo base_url('theme/images/kbm-pagi.jpg'); ?>"
                         class="img-fluid"
                         alt="KBM Pagi">
                    <div class="card-body text-center">
                        <h5>KBM Pagi</h5>
                        <p>Pembelajaran dan pendampingan akademik.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="<?php echo base_url('theme/images/kbm-malam.jpg'); ?>"
                         class="img-fluid"
                         alt="KBM Malam">
                    <div class="card-body text-center">
                        <h5>KBM Malam</h5>
                        <p>Belajar bersama dan pendalaman materi.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <img src="<?php echo base_url('theme/images/muhadharah.jpg'); ?>"
                         class="img-fluid"
                         alt="Muhadharah">
                    <div class="card-body text-center">
                        <h5>Muhadharah</h5>
                        <p>Latihan pidato dan public speaking Islami.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <img src="<?php echo base_url('theme/images/kajian-islam.jpg'); ?>"
                         class="img-fluid"
                         alt="Kajian Islam">
                    <div class="card-body text-center">
                        <h5>Kajian Islam</h5>
                        <p>Pembinaan akhlak dan pemahaman keislaman.</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <!-- Bagian 2: Jadwal & Kegiatan Program (Di Bawah) -->
        <div class="row mb-4">
            <div class="col-12 text-center mb-3">
                <h3 style="color:#1E3A8A;font-weight:bold;">Jadwal &amp; Kegiatan Program</h3>
                <p class="text-muted mx-auto mb-0" style="max-width: 720px;">
                    Informasi jadwal program dan agenda kegiatan terbaru yang dikelola panti.
                </p>
            </div>

            <?php if (isset($data) && $data->num_rows() > 0) : ?>
                <?php foreach ($data->result() as $row) : ?>
                    <div class="col-md-12 mb-3">
                        <div class="card shadow-sm border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($row->program_nama); ?></h5>
                                    <span class="badge badge-primary p-2">
                                        <?php echo htmlspecialchars($row->program_mulai); ?> s/d <?php echo htmlspecialchars($row->program_selesai); ?>
                                    </span>
                                </div>
                                <p class="mb-2"><?php echo nl2br(htmlspecialchars($row->program_deskripsi)); ?></p>
                                <small class="text-muted d-block">
                                    <strong>Tempat:</strong> <?php echo htmlspecialchars($row->program_tempat); ?>
                                    &nbsp;|&nbsp;
                                    <strong>Waktu:</strong> <?php echo htmlspecialchars($row->program_waktu); ?>
                                    <?php if (!empty($row->program_keterangan)) : ?>
                                        &nbsp;|&nbsp;
                                        <strong>Keterangan:</strong> <?php echo htmlspecialchars($row->program_keterangan); ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12 text-center">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-0">Belum ada jadwal program terbaru.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($page)) : ?>
            <div class="row mb-3">
                <div class="col-12">
                    <?php echo $page; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
<!--============================= END PROGRAM =============================-->
    <!--//END EVENTS -->
    <!--============================= FOOTER =============================-->
    <footer style="background-color:#1E3A8A;">
    <div class="container">
        <div class="row">

            <!-- Logo -->
            <div class="col-md-3">
                <div class="foot-logo">
                    <a href="<?php echo site_url(); ?>">
                        <img src="<?php echo base_url().'theme/images/panama.png'; ?>"
                             class="img-fluid"
                             alt="Logo Panti"
                             width="100px;">
                    </a>

                    <p>
                        Copyright © <?php echo date('Y'); ?><br>
                        MCC-LKSA Muhammadiyah Ajibarang<br>
                        All Rights Reserved.
                    </p>
                </div>
            </div>

            <!-- Menu -->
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

            <!-- Program -->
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

            <!-- Kontak -->
            <div class="col-md-3">
                <div class="address">

                    <h3>Hubungi Kami</h3>

                    <p>
                        <span>Alamat :</span><br>
                        MCC-LKSA Muhammadiyah Ajibarang (LSM)<br>
                        Jl. PKU No. 7, Ajibarang Kulon<br>
                        Kecamatan Ajibarang<br>
                        Kabupaten Banyumas<br>
                        Jawa Tengah 53163
                    </p>

                    <p>
                        <strong>Telepon :</strong><br>
                        (0281) 571667
                    </p>

                    <p>
                        <strong>Email :</strong><br>
                        pantimuhammadiyahajibarang@gmail.com
                    </p>

                    <ul class="footer-social-icons">
                        <li>
                            <a href="https://maps.app.goo.gl/YUWwPsFsVpNXsspf8"
                               target="_blank"
                               title="Lokasi Panti">
                                <i class="fa fa-map-marker"></i>
                            </a>
                        </li>

                        <li>
                            <a href="https://wa.me/6282328174407"
                               target="_blank"
                               title="WhatsApp">
                                <i class="fa fa-whatsapp"></i>
                            </a>
                        </li>

                        <li>
                            <a href="https://www.facebook.com/"
                               target="_blank"
                               title="Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</footer>
    <!--//END FOOTER -->
    <!-- jQuery, Bootstrap JS. -->
    <script src="<?php echo base_url() . 'theme/js/jquery.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/tether.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/bootstrap.min.js' ?>"></script>
    <!-- Plugins -->
    <script src="<?php echo base_url() . 'theme/js/moment.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/fullcalendar.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/owl.carousel.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/validate.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/tweetie.min.js' ?>"></script>
    <!-- Subscribe -->
    <script src="<?php echo base_url() . 'theme/js/subscribe.js' ?>"></script>
    <!-- Script JS -->
    <script src="<?php echo base_url() . 'theme/js/script.js' ?>"></script>
</body>

</html>