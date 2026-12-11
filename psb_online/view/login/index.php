<?php
session_start();

if (isset($_SESSION['idne'])) {
    header('Location: ../../view/home/index.php');
    exit;
}
?>

<!DOCTYPE html>

<html lang="id">

<head>
<!-- Favicon Panama -->
<link rel="icon" type="image/png"
      href="/MCC-LKSA/assets/images/panama.png?v=10">
```
<meta charset="UTF-8">

<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

<title>Login Admin &mdash; MCC-LKSA Muhammadiyah Ajibarang</title>


<!-- Bootstrap -->
<link rel="stylesheet" href="../../assets/bootstrap-4/css/bootstrap.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">

<!-- DataTables -->
<link rel="stylesheet" href="../../assets/dataTables/css/dataTables.bootstrap4.min.css">

<!-- Template CSS -->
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

    /* =========================
       BAGIAN KIRI
    ========================= */

    .login-left {
        padding: 50px;
        background: #ffffff;
    }

    .login-logo {
        width: 85px;
        height: 85px;
        object-fit: contain;
        margin-bottom: 18px;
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
        margin-bottom: 30px;
    }

    /* =========================
       FORM
    ========================= */

    .form-group label {
        font-weight: 600;
        color: #444;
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
    }

    .btn-login:hover {
        background: #163276;
        border-color: #163276;
    }

    /* =========================
       INFO
    ========================= */

    .info-login {
        background: #eef4ff;
        border-left: 4px solid #1E3A8A;
        padding: 14px 16px;
        border-radius: 5px;
        font-size: 13px;
        color: #555;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .info-login i {
        color: #1E3A8A;
    }

    /* =========================
       LINK
    ========================= */

    .back-link {
        color: #1E3A8A;
        font-weight: 500;
        text-decoration: none;
    }

    .back-link:hover {
        color: #163276;
        text-decoration: none;
    }

    /* =========================
       BAGIAN KANAN
    ========================= */

    .login-right {
        min-height: 600px;

        background:
            linear-gradient(
                rgba(30, 58, 138, 0.88),
                rgba(30, 58, 138, 0.88)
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

    .right-content {
        max-width: 450px;
    }

    .right-content i {
        font-size: 65px;
        margin-bottom: 25px;
    }

    .right-content h2 {
        font-weight: 700;
        margin-bottom: 15px;
    }

    .right-content p {
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* =========================
       FOOTER
    ========================= */

    .developer {
        color: #999;
        font-size: 12px;
    }

    .developer a {
        color: #1E3A8A;
        font-weight: 600;
        text-decoration: none;
    }

    .copyright {
        color: #aaa;
        font-size: 11px;
        margin-top: 8px;
    }

    /* =========================
       RESPONSIVE
    ========================= */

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
            min-height: 280px;
            padding: 30px 20px;
        }

        .right-content i {
            font-size: 45px;
            margin-bottom: 15px;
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
```

</head>

<body>

<div class="login-wrapper">

```
<div class="login-card">

    <div class="row no-gutters">


        <!-- =========================================
             BAGIAN LOGIN ADMIN
        ========================================== -->

        <div class="col-lg-5 col-md-6">

            <div class="login-left">


                <!-- LOGO -->

                <div class="text-center">

                    <img
                        src="../../assets/img/avatar/panama.png"
                        alt="Logo MCC-LKSA Muhammadiyah Ajibarang"
                        class="login-logo">

                    <h3 class="login-title">

                        LOGIN ADMIN

                    </h3>

                    <p class="login-subtitle">

                        Sistem Informasi
                        <br>

                        <strong>
                            MCC-LKSA Muhammadiyah Ajibarang
                        </strong>

                    </p>

                </div>


                <!-- =================================
                     ALERT DARI SISTEM LAMA
                ================================== -->

                <?php

                if (isset($_SESSION['alert'])) {

                    echo $_SESSION['alert'];

                    unset($_SESSION['alert']);

                }

                ?>


                <!-- =================================
                     INFORMASI
                ================================== -->

                <div class="info-login">

                    <i class="fas fa-shield-alt mr-1"></i>

                    <strong>Area Administrator</strong>

                    <br>

                    Halaman ini digunakan oleh pengelola
                    untuk mengakses dashboard dan mengelola
                    data Sistem Informasi Panti Asuhan
                    Muhammadiyah Ajibarang.

                </div>


                <!-- =================================
                     FORM LOGIN ADMIN
                ================================== -->

                <form
                    method="POST"
                    action="../../controller/admin/login.php"
                    class="needs-validation"
                    novalidate>


                    <!-- USERNAME -->

                    <div class="form-group">

                        <label for="username">

                            <i class="fas fa-user mr-1"></i>

                            Username

                        </label>

                        <input
                            id="username"
                            type="text"
                            class="form-control"
                            name="username"
                            tabindex="1"
                            required
                            autofocus
                            placeholder="Masukkan username admin">

                        <div class="invalid-feedback">

                            Silakan isi username Anda!

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">

                            <i class="fas fa-lock mr-1"></i>

                            Password

                        </label>

                        <input
                            id="password"
                            type="password"
                            class="form-control"
                            name="password"
                            tabindex="2"
                            required
                            placeholder="Masukkan password admin">

                        <div class="invalid-feedback">

                            Silakan isi password Anda!

                        </div>

                    </div>


                    <!-- TOMBOL LOGIN -->

                    <div class="form-group mt-4">

                        <button
                            type="submit"
                            name="loginData"
                            class="btn btn-primary btn-login btn-block"
                            tabindex="3">

                            <i class="fas fa-sign-in-alt mr-2"></i>

                            Login Admin

                        </button>

                    </div>


                    <!-- KEMBALI -->

                    <div class="text-center mt-3">

                        <a
                            href="../halaman"
                            class="back-link">

                            <i class="fas fa-arrow-left mr-1"></i>

                            Kembali ke Halaman Utama

                        </a>

                    </div>


                </form>


                <!-- =================================
                     FOOTER
                ================================== -->

                <div class="text-center mt-5 developer">

                    Sistem Informasi

                    <a href="#">

                        MCC-LKSA Muhammadiyah Ajibarang

                    </a>

                </div>

                <div class="text-center copyright">

                    Copyright &copy; 2026

                </div>


            </div>

        </div>


        <!-- =========================================
             BAGIAN KANAN
        ========================================== -->

        <div class="col-lg-7 col-md-6">

            <div class="login-right">

                <div class="right-content">

                    <i class="fas fa-user-shield"></i>

                    <h2>

                        Selamat Datang, Admin

                    </h2>

                    <p>

                        Selamat datang di halaman administrator
                        Sistem Informasi Panti Asuhan
                        Muhammadiyah Ajibarang.

                        <br><br>

                        Silakan login menggunakan akun
                        administrator yang telah terdaftar
                        untuk mengelola informasi dan data
                        panti.

                    </p>

                </div>

            </div>

        </div>


    </div>

</div>
```

</div>

<!-- =========================================
     VALIDASI FORM
========================================== -->

<script>

(function () {

    'use strict';

    window.addEventListener('load', function () {

        var forms =
            document.getElementsByClassName('needs-validation');

        Array.prototype.filter.call(
            forms,
            function (form) {

                form.addEventListener(
                    'submit',
                    function (event) {

                        if (form.checkValidity() === false) {

                            event.preventDefault();
                            event.stopPropagation();

                        }

                        form.classList.add('was-validated');

                    },
                    false
                );

            }
        );

    }, false);

})();

</script>

</body>

</html>
