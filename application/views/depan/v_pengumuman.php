<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Pengumuman</title>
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
                            <span class="icon-envelope-open"></span>Email:pantimuhammadiyahajibarang@gmail.com
                        </div>
                        <div class="header-top_list">
                            <span class="icon-location-pin"></span>Jl.riyanto no.10 Sumampir
                            , Kec.Purwokerto Utara,
                            Kab.Banyumas,
                            Jawa Tengah
                        </div>
                    </div>
                    <div class="header-top_login2">
                        <a href="<?php echo site_url('contact'); ?>">Hubungi Kami</a>
                    </div>
                </div>
                <div class="col-xs-6 col-sm-4 col-md-3">
                    <div class="header-top_login mr-sm-3">
                        <a href="<?php echo site_url('contact'); ?>">Hubungi Kami</a>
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
    <!--============================= EVENTS =============================-->
    <section class="events">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h2 class="event-title">Pengumuman</h2>
                </div>
                <div class="col-md-8">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item nav-tab1">
                            <a class="nav-link tab-list active" data-toggle="tab" href="#upcoming-events"
                                role="tab">Pengumuman Terbaru </a>
                        </li>

                    </ul>
                </div>
            </div>
            <br>
            <div class="row">
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active" id="upcoming-events" role="tabpanel">
                        <?php foreach ($data->result() as $row): ?>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="event-date">
                                            <h2>
                                                <?php echo date("d", strtotime($row->pengumuman_tanggal)); ?>
                                            </h2> <span>
                                                <?php echo date("M Y", strtotime($row->pengumuman_tanggal)); ?>
                                            </span>
                                        </div>
                                        <span class="event-time">
                                            <?php echo date("H:i", strtotime($row->pengumuman_tanggal)) . ' WIB'; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="event-heading">
                                            <h3>
                                                <?php echo $row->pengumuman_judul; ?>
                                            </h3>
                                            <p>
                                                <?php echo $row->pengumuman_deskripsi; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <hr class="event-underline">
                            </div>
                        <?php endforeach; ?>

                        <div class="col-md-12 text-center">
                            <?php echo $page; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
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