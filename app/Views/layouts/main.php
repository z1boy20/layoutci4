<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD') ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* Header dan Navbar */
        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        header {
            background: #173b65;
            color: white;
            padding: 20px;
        }

        header h2 {
            margin-top: 10px;
        }

        header p {
            margin-bottom: 10px;
        }

        /* Navbar */
        nav {
            background: #24588b;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Menu Navigasi */
        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .nav-menu a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-menu a i {
            font-size: 17px;
        }

        .nav-menu a:hover {
            color: #d3e7ff;
            transform: translateY(-2px);
        }

        /* Tombol Logout */
        .btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: #ffffff;
            color: #173b65 !important;
            padding: 10px 24px;
            border: 2px solid #ffffff;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            text-decoration: none !important;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .btn-logout i {
            font-size: 17px;
        }

        .btn-logout:hover {
            background: #e9eff6;
            border-color: #e9eff6;
            color: #102b49 !important;
            transform: translateY(-2px);
        }

        /* Konten */
        main {
            padding: 25px;
            min-height: 350px;
            background: white;
            margin: 20px;
            border-radius: 8px;
        }

        /* Footer */
        footer {
            background: #173b65;
            color: white;
            padding: 15px;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #e9eff6;
        }

        /* Responsive */
        @media (max-width: 600px) {
            nav {
                align-items: flex-start;
            }

            .nav-menu {
                gap: 15px;
            }

            .nav-menu a {
                font-size: 14px;
            }

            .btn-logout {
                padding: 8px 16px;
            }

            main {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sticky-top">

    <!-- Header -->
    <header>
        <h2>Sistem Informasi Akademik</h2>
        <p>Program Studi Sistem Informasi</p>
    </header>

    <!-- Navbar -->
    <nav>

        <!-- Menu Navigasi -->
        <div class="nav-menu">

            <a href="<?= site_url('/') ?>">
                <i class="fa-solid fa-house"></i>
                Beranda
            </a>

            <a href="<?= site_url('mahasiswa') ?>">
                <i class="fa-solid fa-graduation-cap"></i>
                Mahasiswa
            </a>

            <a href="<?= site_url('dosen') ?>">
                <i class="fa-solid fa-users"></i>
                Dosen
            </a>

            <a href="<?= site_url('mata-kuliah') ?>">
                <i class="fa-solid fa-book-open"></i>
                Mata Kuliah
            </a>

            <a href="<?= site_url('tentang') ?>">
                <i class="fa-solid fa-circle-info"></i>
                Tentang
            </a>

        </div>

        <!-- Tombol Logout -->
        <?php if (session()->get('logged_in')): ?>

            <a href="<?= site_url('logout') ?>" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>

        <?php endif; ?>

    </nav>

</div>

<!-- Konten Halaman -->
<main>
    <?= $this->renderSection('content') ?>
</main>

<!-- Footer -->
<footer>
    <p>Praktikum Pemrograman Web II - SIAKAD</p>
</footer>

</body>
</html>
