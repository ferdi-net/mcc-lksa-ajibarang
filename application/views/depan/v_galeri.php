<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gallery Panti</title>
    <link rel="shorcut icon" href="<?php echo base_url() . 'theme/images/panama.png' ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/bootstrap.min.css' ?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/font-awesome.min.css' ?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/simple-line-icons.css' ?>">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/magnific-popup.css' ?>">
    <!-- Image Hover CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'theme/css/normalize.css' ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'theme/css/set2.css' ?>" />

    <!-- Masonry Gallery -->
    <link href="<?php echo base_url() . 'theme/css/animated-masonry-gallery.css' ?>" rel="stylesheet" type="text/css" />
    <!-- Main CSS -->
    <link href="<?php echo base_url() . 'theme/css/style.css' ?>" rel="stylesheet">
</head>
<style>

.gallery-style{
    color:#1E3A8A;
    font-weight:bold;
}

#gallery img:hover{
    transform:scale(1.05);
}

.card{
    border-radius:15px;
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
    <!--============================= Gallery =============================-->
    <div class="gallery-wrap">
        <div class="container">
            <!-- Style 2 -->
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center mb-5">
    <h2 style="color:#1E3A8A;font-weight:bold;">
        Dokumentasi Kegiatan Panti
    </h2>

    <p style="color:#666;">
        Dokumentasi kegiatan pembinaan, pendidikan, dan pengembangan karakter
        anak-anak asuh di MCC-LKSA Muhammadiyah Ajibarang.
    </p>
</div>
                </div>
            </div><br>
            <div class="row">
                <div class="col-md-12">
                    <div id="gallery">
                        <div id="gallery-content">
                            <div id="gallery-content-center">
                                <?php foreach ($all_galeri->result() as $row): ?>
                                    <a href="<?php echo base_url() . 'assets/images/' . $row->galeri_gambar; ?>"
                                        class="image-link2">
                                        <img src="<?php echo base_url().'assets/images/'.$row->galeri_gambar; ?>"
     class="all img-fluid"
     style="
     border-radius:15px;
     box-shadow:0 4px 15px rgba(0,0,0,0.15);
     transition:0.3s;
     "
     alt="Dokumentasi Kegiatan">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--//End Style 2 -->

        </div>
    </div>
    <!--//End Gallery -->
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
    <script src="<?php echo base_url() . 'theme/js/slick.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/waypoints.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/counterup.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/owl.carousel.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/validate.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/tweetie.min.js' ?>"></script>
    <!-- Subscribe -->
    <script src="<?php echo base_url() . 'theme/js/subscribe.js' ?>"></script>

    <script src="<?php echo base_url() . 'theme/js/jquery-ui-1.10.4.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/jquery.isotope.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/animated-masonry-gallery.js' ?>"></script>
    <!-- Magnific popup JS -->
    <script src="<?php echo base_url() . 'theme/js/jquery.magnific-popup.js' ?>"></script>
    <!-- Script JS -->
    <script src="<?php echo base_url() . 'theme/js/script.js' ?>"></script>

</body>

</html>