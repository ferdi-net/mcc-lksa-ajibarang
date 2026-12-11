<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kontak</title>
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
    <section class="contact" style="background:#F4F8FF;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="contact-title text-center">
    <h2 style="
        color:#1E3A8A;
        font-weight:bold;">
        Hubungi Kami
    </h2>

    <p style="color:#666;">
        Kami siap menerima pertanyaan, saran, maupun informasi donasi
        untuk mendukung kegiatan MCC-LKSA Muhammadiyah Ajibarang.
    </p>
</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="contact-form"
     style="
     background:#D6E4FF;
     border-radius:20px;
     padding:30px;">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-6 contact-option">
                                <div class="contact-option_rsp">
                                    <h3>Tinggalkan Pesan</h3>
                                    <form action="<?php echo site_url('contact/kirim_pesan'); ?>" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Nama" name="xnama"
                                                required>
                                        </div>
                                        <!-- // end .form-group -->
                                        <div class="form-group">
                                            <input type="email" class="form-control" placeholder="Email" name="xemail"
                                                required>
                                        </div>
                                        <!-- // end .form-group -->
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="No Telp" name="xphone"
                                                required>
                                        </div>
                                        <!-- // end .form-group -->
                                        <div class="form-group">
                                            <textarea placeholder="pesan" class="form-control" name="xmessage" required
                                                rows="5"></textarea>
                                        </div>
                                        <!-- // end .form-group -->
                                        <button type="submit"
class="btn"
style="
background:#1E3A8A;
color:white;
border-radius:30px;
padding:12px 35px;
font-weight:bold;">
Kirim Pesan
</button>
                                        <div>
                                            <?php echo $this->session->flashdata('msg'); ?>
                                        </div>
                                        <!-- // end #js-contact-result -->
                                    </form>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-6">
                                <div class="contact-address">

    <div class="card shadow-lg"
        style="
        border:none;
        border-radius:20px;
        overflow:hidden;
        background:#ffffff;">

        <!-- Header Card -->
        <div style="
            background:#1E3A8A;
            color:white;
            padding:20px;
            text-align:center;">
            <h3 style="margin:0;">
                Hubungi Kami
            </h3>
        </div>

        <!-- Isi Card -->
        <div style="padding:30px;">

            <!-- Alamat -->
            <div class="text-center">
                <i class="fa fa-map-marker"
                    style="font-size:35px;color:#1E3A8A;"></i>

                <h5 style="
                    margin-top:10px;
                    font-weight:bold;
                    color:#1E3A8A;">
                    Alamat
                </h5>

                <p style="color:#555;">
                    MCC-LKSA Muhammadiyah Ajibarang (LSM)<br>
                    Jl. PKU No. 7, Ajibarang Kulon<br>
                    Kecamatan Ajibarang<br>
                    Kabupaten Banyumas<br>
                    Jawa Tengah 53163
                </p>
            </div>

            <hr>

            <!-- Email -->
            <div class="text-center">
                <i class="fa fa-envelope"
                    style="font-size:30px;color:#1E3A8A;"></i>

                <h5 style="
                    margin-top:10px;
                    font-weight:bold;
                    color:#1E3A8A;">
                    Email
                </h5>

                <p style="color:#555;">
                    pantimuhammadiyahajibarang@gmail.com
                </p>
            </div>

            <hr>

            <!-- Telepon -->
            <div class="text-center">
                <i class="fa fa-phone"
                    style="font-size:30px;color:#1E3A8A;"></i>

                <h5 style="
                    margin-top:10px;
                    font-weight:bold;
                    color:#1E3A8A;">
                    Telepon
                </h5>

                <p style="color:#555;">
                    (0281) 571667
                </p>
            </div>

            <hr>

            <!-- WhatsApp -->
            <div class="text-center">
                <i class="fa fa-whatsapp"
                    style="font-size:35px;color:#25D366;"></i>

                <h5 style="
                    margin-top:10px;
                    font-weight:bold;
                    color:#1E3A8A;">
                    WhatsApp
                </h5>

                <p style="color:#555;">
                    0823-2817-4407
                </p>
            </div>

            <!-- Tombol -->
            <div class="text-center mt-4">

                <a href="https://wa.me/6282328174407"
                    target="_blank"
                    class="btn"
                    style="
                    background:#1E3A8A;
                    color:white;
                    padding:12px 25px;
                    border-radius:30px;
                    margin-bottom:10px;
                    display:inline-block;">

                    <i class="fa fa-whatsapp"></i>
                    Hubungi WhatsApp

                </a>

                <br>

                <a href="https://maps.app.goo.gl/YUWwPsFsVpNXsspf8"
                    target="_blank"
                    class="btn"
                    style="
                    border:2px solid #1E3A8A;
                    color:#1E3A8A;
                    padding:12px 25px;
                    border-radius:30px;
                    display:inline-block;">

                    <i class="fa fa-map-marker"></i>
                    Lihat Lokasi

                </a>

            </div>

        </div>
    </div>

</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--//END  ABOUT IMAGE -->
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
    <script src="<?php echo base_url() . 'theme/js/owl.carousel.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/validate.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/tweetie.min.js' ?>"></script>
    <!-- Subscribe / Contact-->
    <script src="<?php echo base_url() . 'theme/js/subscribe.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/js/contact.js' ?>"></script>
    <!-- Script JS -->
    <script src="<?php echo base_url() . 'theme/js/script.js' ?>"></script>
</body>

</html>