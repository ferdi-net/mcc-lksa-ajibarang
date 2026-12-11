<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

    <title>Login &mdash; Pendaftaran Calon Anak Asuh</title>

    <link rel="icon" href="../../assets/img/avatar/panama.png">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../../assets/bootstrap-4/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="../../assets/dataTables/css/dataTables.bootstrap4.min.css">

    <!-- Template -->
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/components.css">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
        }

        .login-left {
            padding: 50px;
            background: #ffffff;
        }

        .login-right {
            min-height: 600px;
            background:
                linear-gradient(
                    rgba(30, 58, 138, 0.85),
                    rgba(30, 58, 138, 0.85)
                ),
                url('../../assets/img/unsplash/login-bg.jpg');

            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #ffffff;
            padding: 40px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .login-title {
            color: #1E3A8A;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 0.15rem rgba(30, 58, 138, 0.15);
        }

        .btn-login {
            background: #1E3A8A;
            border-color: #1E3A8A;
            border-radius: 8px;
            height: 48px;
            font-weight: 600;
            padding: 0 30px;
        }

        .btn-login:hover {
            background: #163276;
            border-color: #163276;
        }

        .back-link {
            color: #1E3A8A;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            color: #163276;
            text-decoration: none;
        }

        .right-content i {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .right-content h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .right-content p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.8;
            max-width: 430px;
            margin: auto;
        }

        .developer {
            color: #999;
            font-size: 12px;
        }

        .developer a {
            color: #1E3A8A;
            font-weight: 600;
        }

        .info-box {
            background: #f1f5ff;
            border-left: 4px solid #1E3A8A;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #555;
            line-height: 1.6;
        }

        @media (max-width: 767px) {

            .login-wrapper {
                padding: 15px;
            }

            .login-card {
                min-height: auto;
            }

            .login-left {
                padding: 35px 25px;
            }

            .login-right {
                min-height: 260px;
                padding: 30px 20px;
            }

            .right-content i {
                font-size: 45px;
            }

            .right-content h2 {
                font-size: 24px;
            }
        }
    </style>

    <!-- General JS -->
    <script src="../../assets/bootstrap-4/js/jquery-3.3.1.min.js"></script>
    <script src="../../assets/bootstrap-4/js/bootstrap.min.js"></script>
    <script src="../../assets/js/stisla.js"></script>

    <script src="../../assets/dataTables/js/jquery.dataTables.js"></script>
    <script src="../../assets/dataTables/js/dataTables.bootstrap4.min.js"></script>

    <!-- Template JS -->
    <script src="../../assets/js/scripts.js"></script>
    <script src="../../assets/js/custom.js"></script>

</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="row no-gutters">

            <!-- =========================
                 BAGIAN FORM LOGIN
            ========================== -->

            <div class="col-lg-5 col-md-6">

                <div class="login-left">

                    <div class="text-center">

                        <img src="../../assets/img/avatar/panama.png"
                             alt="Logo Panti Asuhan"
                             class="login-logo">

                        <h3 class="login-title">
                            LOGIN CALON ANAK ASUH
                        </h3>

                        <p class="login-subtitle">
                            Pendaftaran Calon Anak Asuh
                            <br>
                            MCC-LKSA Muhammadiyah Ajibarang
                        </p>

                    </div>

                    <?php
                    if (isset($_SESSION['alert'])) {
                        echo $_SESSION['alert'];
                        unset($_SESSION['alert']);
                    }
                    ?>

                    <!-- Informasi Login -->

                    <div class="info-box">

                        <i class="fas fa-info-circle mr-1"></i>

                        Gunakan <strong>NIK</strong>
dan <strong>Password</strong> yang dibuat
saat melakukan pendaftaran sebagai calon
anak asuh.

                    </div>


                    <form method="POST"
      action="../../controller/admin/anak_asuh.php"
      class="needs-validation"
      novalidate="">

                        


                        <!-- PASSWORD --><!-- NIK -->

<div class="form-group">

    <label for="nik">

        <i class="fas fa-id-card mr-1"></i>

        NIK

    </label>

    <input id="nik"
           type="text"
           class="form-control"
           name="nik"
           maxlength="16"
           tabindex="1"
           required
           autofocus
           placeholder="Masukkan NIK Anda">

    <div class="invalid-feedback">

        Masukkan NIK Anda!

    </div>

</div>

                        <div class="form-group">

                            <label for="password">

                                <i class="fas fa-lock mr-1"></i>

                                Password

                            </label>

                            <input id="password"
                                   type="password"
                                   class="form-control"
                                   name="password"
                                   tabindex="2"
                                   required
                                   placeholder="Masukkan password">

                            <div class="invalid-feedback">

                                Masukkan password Anda!

                            </div>

                        </div>


                        <!-- TOMBOL LOGIN -->

                        <div class="form-group mt-4">

                            <button type="submit"
                                    name="loginCalonAnakAsuh"
                                    class="btn btn-primary btn-login btn-block"
                                    tabindex="3">

                                <i class="fas fa-sign-in-alt mr-2"></i>

                                Login

                            </button>

                        </div>


                        <!-- KEMBALI -->

                        <div class="text-center mt-3">

                            <a href="index.php"
                               class="back-link">

                                <i class="fas fa-arrow-left mr-1"></i>

                                Kembali

                            </a>

                        </div>


                        <!-- PENDAFTARAN -->

                        <div class="text-center mt-4">

                            <span class="text-muted">

                                Belum melakukan pendaftaran?

                            </span>

                            <br>

                            <a href="daftaranak_asuh.php"
                               class="back-link">

                                <i class="fas fa-user-plus mr-1"></i>

                                Daftar sebagai Calon Anak Asuh

                            </a>

                        </div>

                    </form>


                    <!-- DEVELOPER -->

                    <div class="text-center mt-5 developer">

                        Sistem Informasi

                        <a href="#">

                            MCC-LKSA Muhammadiyah Ajibarang

                        </a>

                    </div>

                </div>

            </div>


            <!-- =========================
                 BAGIAN KANAN
            ========================== -->

            <div class="col-lg-7 col-md-6">

                <div class="login-right">

                    <div class="right-content">

                        <i class="fas fa-hands-helping"></i>

                        <h2>

                            Pendaftaran Calon Anak Asuh

                        </h2>

                        <p>

                            Selamat datang di layanan pendaftaran
                            calon anak asuh MCC-LKSA Muhammadiyah Ajibarang.

                            Silakan login menggunakan NIK
dan password yang telah dibuat saat
melakukan pendaftaran.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>