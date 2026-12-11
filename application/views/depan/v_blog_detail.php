<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    function limit_words($string, $word_limit)
    {
        $words = explode(" ", $string);
        return implode(" ", array_splice($words, 0, $word_limit));
    }
    ?>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>
        <?php echo $title; ?>
    </title>
    <link rel="shorcut icon" href="<?php echo base_url() . 'theme/images/panama.png' ?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/bootstrap.min.css' ?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/font-awesome.min.css' ?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/simple-line-icons.css' ?>">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="<?php echo base_url() . 'theme/css/owl.carousel.min.css' ?>">
    <!-- Main CSS -->
    <link href="<?php echo base_url() . 'theme/css/style.css' ?>" rel="stylesheet">
    <!--Social Share-->
    <link href="<?php echo base_url() . 'theme/css/jssocials.css' ?>" rel="stylesheet">
    <link href="<?php echo base_url() . 'theme/css/jssocials-theme-flat.css' ?>" rel="stylesheet">
    <style>
        .sharePopup {
            font-size: 11px;
        }

        .sharePopup a {
            font-size: 11px;
            color: #fff;
            text-decoration: none;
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
                                    <a class="nav-link" href="<?php echo site_url('contact'); ?>">Kontak</a>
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
    <!--============================= BLOG =============================-->
    <section class="blog-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="blog-img_block">
                        <img src="<?php echo base_url() . 'assets/images/' . $image ?>" class="img-fluid"
                            alt="blog-img">
                        <div class="blog-date">
                            <span>
                                <?php echo $tanggal; ?>
                            </span>
                        </div>
                    </div>
                    <div class="blog-tiltle_block">
                        <h4><a href="<?php echo site_url('artikel/' . $slug); ?>">
                                <?php echo $title; ?>
                            </a></h4>
                        <h6> <a href="#"><i class="fa fa-user" aria-hidden="true"></i><span>
                                    <?php echo $author; ?>
                                </span> </a> | <a href="#"><i class="fa fa-tags" aria-hidden="true"></i><span>
                                    <?php echo $kategori; ?>
                                </span></a></h6>
                        <?php echo $blog; ?>
                    </div>

                </div>
                <div class="col-md-4">
                    <form action="<?php echo site_url('blog/search'); ?>" method="get">
                        <input type="text" name="keyword" placeholder="Search" class="blog-search" required>
                        <button type="submit" class="btn btn-warning btn-blogsearch">SEARCH</button>
                    </form>
                    <div class="blog-category_block">
                        <h3>Kategori</h3>
                        <ul>
                            <?php foreach ($category->result() as $row): ?>
                                <li><a
                                        href="<?php echo site_url('blog/kategori/' . str_replace(" ", "-", $row->kategori_nama)); ?>">
                                        <?php echo $row->kategori_nama; ?><i class="fa fa-caret-right"
                                            aria-hidden="true"></i>
                                    </a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="blog-featured_post">
                        <h3>Populer</h3>
                        <?php foreach ($populer->result() as $row): ?>
                            <div class="blog-featured-img_block">
                                <img width="35%" src="<?php echo base_url() . 'assets/images/' . $row->tulisan_gambar; ?>"
                                    class="img-fluid" alt="blog-featured-img">
                                <h5><a href="<?php echo site_url('artikel/' . $row->tulisan_slug); ?>">
                                        <?php echo limit_words($row->tulisan_judul, 3) . '...'; ?>
                                    </a></h5>
                                <p>
                                    <?php echo limit_words($row->tulisan_isi, 5) . '...'; ?>
                                </p>
                            </div>
                            <hr>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!--//END BLOG -->
    <!--============================= FOOTER =============================-->
    <footer style="background-color:#1E3A8A;">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="foot-logo">
                        <a href="<?php echo site_url(); ?>">
                            <img src="<?php echo base_url() . 'theme/images/panama.png'; ?>"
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
    <script src="<?php echo base_url() . 'theme/js/owl.carousel.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/validate.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/tweetie.min.js' ?>"></script>
    <!-- Subscribe -->
    <script src="<?php echo base_url() . 'theme/js/subscribe.js' ?>"></script>
    <!-- Script JS -->
    <script src="<?php echo base_url() . 'theme/js/script.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/jssocials.js' ?>"></script>
    <script>
        $(document).ready(function () {
            $(".sharePopup").jsSocials({
                showCount: true,
                showLabel: true,
                shareIn: "popup",
                shares: [
                    { share: "twitter", label: "Twitter" },
                    { share: "facebook", label: "Facebook" },
                    { share: "googleplus", label: "Google+" },
                    { share: "linkedin", label: "Linked In" },
                    { share: "pinterest", label: "Pinterest" }
                ]
            });
        });
    </script>
</body>

</html>