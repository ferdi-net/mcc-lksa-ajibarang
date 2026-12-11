<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($title)) {
    $title = "";
}

if (!isset($_SESSION['idne'])) {
    echo "<script>window.location.href = '../../view/login/index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

    <title><?= htmlspecialchars($title); ?> | Sistem Informasi Panti Asuhan</title>

    <!-- Favicon -->
    <link rel="icon" href="../../assets/img/avatar/panama.png">

    <!-- General CSS Files -->
    <link rel="stylesheet" href="../../assets/bootstrap-4/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/dataTables/css/dataTables.bootstrap4.min.css">

    <!-- Template CSS -->
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/components.css">
    <style>
    /* =====================================================
       TEMA MCC-LKSA Muhammadiyah Ajibarang
       ===================================================== */

    :root {
        --panti-blue: #1554B7;
        --panti-dark-blue: #0D3B82;
        --panti-light-blue: #EAF2FF;
        --panti-white: #FFFFFF;
        --panti-bg: #F5F8FC;
    }

    body {
        background-color: var(--panti-bg);
    }

    /* Navbar */
    .navbar-bg {
        background-color: var(--panti-blue) !important;
    }

    .main-navbar {
        background-color: var(--panti-white) !important;
    }

    .main-navbar .nav-link {
        color: var(--panti-dark-blue) !important;
    }

    .main-navbar .nav-link:hover {
        color: var(--panti-blue) !important;
    }

    /* Sidebar */
    .main-sidebar {
        background-color: var(--panti-white) !important;
    }

    .sidebar-brand {
        background-color: var(--panti-white) !important;
    }

    .sidebar-brand a {
        color: var(--panti-dark-blue) !important;
        font-weight: 700;
    }

    .sidebar-brand-sm {
        background-color: var(--panti-white) !important;
    }

    /* Menu */
    .sidebar-menu li a {
        color: #6c757d;
    }

    .sidebar-menu li a:hover {
        color: var(--panti-blue) !important;
    }

    .sidebar-menu li.active > a {
        color: var(--panti-blue) !important;
        font-weight: 600;
    }

    .sidebar-menu li.active > a i {
        color: var(--panti-blue) !important;
    }

    .menu-header {
        color: var(--panti-blue) !important;
    }

    /* Dropdown menu */
    .sidebar-menu .dropdown-menu li.active > a {
        color: var(--panti-blue) !important;
        background-color: var(--panti-light-blue) !important;
    }

    .sidebar-menu .dropdown-menu li a:hover {
        color: var(--panti-blue) !important;
        background-color: var(--panti-light-blue) !important;
    }

    /* Tombol utama */
    .btn-primary {
        background-color: var(--panti-blue) !important;
        border-color: var(--panti-blue) !important;
    }

    .btn-primary:hover {
        background-color: var(--panti-dark-blue) !important;
        border-color: var(--panti-dark-blue) !important;
    }

    /* Badge / label */
    .badge-primary {
        background-color: var(--panti-blue) !important;
    }

    /* Link */
    a {
        color: var(--panti-blue);
    }

    a:hover {
        color: var(--panti-dark-blue);
    }

    /* Judul */
    .section-header h1 {
        color: var(--panti-blue);
    }

    /* Card */
    .card {
        border-top: 3px solid var(--panti-blue);
    }

    /* Footer */
    .main-footer {
        background-color: var(--panti-white);
    }

    .main-footer a {
        color: var(--panti-blue);
    }

    /* Logo */
    .sidebar-brand img,
    .sidebar-brand-sm img {
        object-fit: contain;
    }
</style>

    <!-- General JS Scripts -->
    <script src="../../assets/bootstrap-4/js/jquery-3.3.1.min.js"></script>
    <script src="../../assets/bootstrap-4/js/popper.min.js"></script>
    <script src="../../assets/bootstrap-4/js/bootstrap.min.js"></script>
    <script src="../../assets/bootstrap-4/js/jquery.nicescroll.min.js"></script>
    <script src="../../assets/bootstrap-4/js/moment.min.js"></script>
    <script src="../../assets/js/stisla.js"></script>

    <!-- DataTables -->
    <script src="../../assets/dataTables/js/jquery.dataTables.js"></script>
    <script src="../../assets/dataTables/js/dataTables.bootstrap4.min.js"></script>

    <!-- Template JS -->
    <script src="../../assets/js/scripts.js"></script>
    <script src="../../assets/js/custom.js"></script>
</head>

<body>

<div id="app">
    <div class="main-wrapper">

        <!-- Navbar Background -->
        <div class="navbar-bg"></div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg main-navbar">

            <form class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li>
                        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
                            <i class="fas fa-bars"></i>
                        </a>
                    </li>

                    <li>
                        <a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                </ul>

                <div class="search-element">
                    <input
                        class="form-control"
                        type="search"
                        placeholder="Cari..."
                        aria-label="Cari"
                        data-width="250"
                    >

                    <button class="btn" type="submit">
                        <i class="fas fa-search"></i>
                    </button>

                    <div class="search-backdrop"></div>
                </div>
            </form>

            <!-- User -->
            <ul class="navbar-nav navbar-right">

                <li class="dropdown">
                    <a
                        href="#"
                        data-toggle="dropdown"
                        class="nav-link dropdown-toggle nav-link-lg nav-link-user"
                    >

                        <div
                            class="rounded-circle mr-1 d-flex align-items-center justify-content-center"
                            style="
                                width: 35px;
                                height: 35px;
                                background: #6777ef;
                                color: #fff;
                            "
                        >
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="d-sm-none d-lg-inline-block">
                            <?= htmlspecialchars($_SESSION['nama'] ?? 'Administrator'); ?>
                        </div>

                    </a>

                    <div class="dropdown-menu dropdown-menu-right">

                        <a
                            href="../../controller/admin/login.php?logout"
                            class="dropdown-item has-icon text-danger"
                        >
                            <i class="fas fa-sign-out-alt"></i>
                            Keluar
                        </a>

                    </div>
                </li>

            </ul>

        </nav>

        <!-- Sidebar -->
        <div class="main-sidebar">

            <aside id="sidebar-wrapper">

                <!-- Brand -->
                <div class="sidebar-brand">
    <a href="../home"
       style="display: flex; align-items: center;">

        <img
            src="../../assets/img/avatar/panama.png"
            alt="Logo MCC-LKSA Muhammadiyah Ajibarang"
            width="38"
            height="38"
            style="object-fit: contain; margin-right: 8px;"
        >

        <span>MCC-LKSA</span>

    </a>
</div>

                <!-- Brand Small -->
                <div class="sidebar-brand sidebar-brand-sm">
    <a href="../home">

        <img
            src="../../assets/img/avatar/icone.png"
            alt="Logo MCC-LKSA Muhammadiyah Ajibarang"
            width="42"
            height="42"
            style="object-fit: contain;"
        >

    </a>
</div>

                <!-- Sidebar Menu -->
                <ul class="sidebar-menu">

                    <li class="menu-header">
                        Menu Utama
                    </li>

                    <!-- Dashboard -->
                    <li
                        <?php
                        if ($title == "Dashboard") {
                            echo 'class="active"';
                        }
                        ?>
                    >
                        <a class="nav-link" href="../home">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- Data -->
                    <li
                        class="nav-item dropdown
                        <?php
                        if (
                            $title == "Data Anak Asuh" ||
                            $title == "Data Orang Tua / Wali"
                        ) {
                            echo 'active';
                        }
                        ?>"
                    >

                        <a href="#" class="nav-link has-dropdown">
                            <i class="fas fa-database"></i>
                            <span>Data</span>
                        </a>

                        <ul class="dropdown-menu">

                            <!-- Data Anak Asuh -->
                            <li
                                <?php
                                if ($title == "Data Anak Asuh") {
                                    echo 'class="active"';
                                }
                                ?>
                            >
                                <a
                                    class="nav-link"
                                    href="../anak_asuh/tampilData.php"
                                >
                                    Data Anak Asuh
                                </a>
                            </li>

                            <!-- Data Orang Tua / Wali -->
                            <li
                                <?php
                                if ($title == "Data Orang Tua / Wali") {
                                    echo 'class="active"';
                                }
                                ?>
                            >
                                <a
                                    class="nav-link"
                                    href="../ortu/tampilData.php"
                                >
                                    Orang Tua / Wali
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- Administrasi Pendaftaran -->
                    <li
                        <?php
                        if (
                            $title == "Administrasi" ||
                            $title == "Data Pendaftaran" ||
                            $title == "Lihat Surat Keterangan"
                        ) {
                            echo 'class="active"';
                        }
                        ?>
                    >

                        <a
                            class="nav-link"
                            href="../administrasi/tampilData.php"
                        >

                            <i class="fas fa-clipboard-list"></i>

                            <span>
                                Administrasi
                            </span>

                        </a>

                    </li>

                    <!-- Cetak Formulir -->
                    <li
                        <?php
                        if ($title == "Cetak Formulir") {
                            echo 'class="active"';
                        }
                        ?>
                    >

                        <a
                            class="nav-link"
                            href="../cetak/tampilData.php"
                        >

                            <i class="fas fa-print"></i>

                            <span>
                                Cetak Formulir
                            </span>

                        </a>

                    </li>

                    <!-- Pengguna -->
                    <?php if (isset($_SESSION['hak']) && $_SESSION['hak'] == 'admin'): ?>

                        <li
                            <?php
                            if ($title == "Pengguna") {
                                echo 'class="active"';
                            }
                            ?>
                        >

                            <a
                                class="nav-link"
                                href="../user/tampilData.php"
                            >

                                <i class="fas fa-users-cog"></i>

                                <span>
                                    Pengguna
                                </span>

                            </a>

                        </li>

                    <?php endif; ?>

                </ul>

            </aside>

        </div>

        <!-- Main Content -->
        <div class="main-content">