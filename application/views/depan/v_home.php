<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MCC-LKSA Muhammadiyah Ajibarang</title>
    <link rel="shorcut icon" href="<?php echo base_url() . 'theme/images/panama.png' ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/bootstrap.min.css' ?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/font-awesome.min.css' ?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/simple-line-icons.css' ?>">
    <!-- Slider / Carousel -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/slick.css' ?>">
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/slick-theme.css' ?>">
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/owl.carousel.min.css' ?>">
    <!-- Main CSS -->
    <link href="<?php echo base_url() . 'theme/css/style.css?v=4' ?>" rel="stylesheet">
    <?php
    function limit_words($string, $word_limit)
    {
        $words = explode(" ", $string);
        return implode(" ", array_splice($words, 0, $word_limit));
    }
    ?>
    <style>
    .hero-video-content {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    text-align: center;
    padding: 90px 15px 0;
    box-sizing: border-box;
    z-index: 2;
}

.slider_title {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    left: 0;
}

.slider_title h1,
.slider_title h2 {
    width: 100%;
    text-align: center;
    margin-left: auto;
    margin-right: auto;
}

@media (max-width: 768px) {
    .hero-video-content {
        padding-top: 65px;
    }
}
</style>
</head>

<body>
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
    <!--============================= HEADER =============================-->

    <div data-toggle="affix">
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
    <section class="hero-video">
        <video id="heroVideoBg" class="hero-video-bg" autoplay muted loop playsinline preload="auto">
            <source src="<?php echo base_url() . 'assets/images/panti.mp4' ?>" type="video/mp4">
        </video>
        <div class="hero-video-overlay"></div>
        <div class="hero-video-content">
            <div class="slider_title">
                <h1>MCC-LKSA Muhammadiyah Ajibarang</h1>
                <h2>Keikhlasan dan Ketaqwaan untuk Kemaslahatan Umat</h2>
            </div>
        </div>
    </section>
    <section class="welcome_about" style="padding:60px 0;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 style="color:#1E3A8A;font-weight:bold;">
                Selamat Datang di MCC-LKSA Muhammadiyah Ajibarang
            </h2>

            <p style="max-width:850px;margin:auto;color:#555;">
                MCC-LKSA Muhammadiyah Ajibarang merupakan lembaga sosial
                yang bergerak dalam bidang pengasuhan, pendidikan, pembinaan
                karakter, dan pengembangan potensi anak-anak asuh untuk
                mewujudkan generasi yang berakhlak mulia, mandiri, dan berprestasi.
            </p>
        </div>
        <div class="text-center mb-5">
    <h2 style="color:#1E3A8A;font-weight:bold;">
        Informasi dan Program Terbaru
    </h2>

    <p>
        Berita kegiatan, program pembinaan, dan informasi terbaru
        dari MCC-LKSA Muhammadiyah Ajibarang.
    </p>
</div>
<div class="container text-center">

        <h2 style="color:#1E3A8A;font-weight:bold;">
        Mari Berbagi Kebahagiaan
    </h2>

        <p>
            Dukungan dan kepedulian Anda sangat berarti bagi masa depan
            anak-anak asuh MCC-LKSA Muhammadiyah Ajibarang.
        </p>

        <a href="<?php echo site_url('donasi'); ?>"
           class="btn btn-light btn-lg">
            <i class="fa fa-heart"></i> Donasi Sekarang

    </div>
    </div>
</section>
    <!--//END EVENTS -->
    <!--============================= DETAILED CHART =============================-->

    <!--//END DETAILED CHART -->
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
    <!-- Script JS -->
    <script src="<?php echo base_url() . 'theme/js/script.js' ?>"></script>
    <script>
        (function () {
            var video = document.getElementById('heroVideoBg');
            if (!video) return;
            var markReady = function () {
                video.classList.add('is-ready');
            };
            if (video.readyState >= 2) {
                markReady();
            } else {
                video.addEventListener('loadeddata', markReady, { once: true });
                video.addEventListener('playing', markReady, { once: true });
            }
            video.muted = true;
            var playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function () {
                    markReady();
                });
            }
        })();
    </script>
</body>

</html>