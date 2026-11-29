
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* Header dan Navbar tetap di atas */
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

        nav {
            background: #24588b;
            padding: 14px 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 500;
        }

        nav a:hover {
            color: #d3e7ff;
            text-decoration: underline;
        }

        main {
            padding: 25px;
            min-height: 350px;
            background: white;
            margin: 20px;
            border-radius: 8px;
        }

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

        @media (max-width: 600px) {
            nav a {
                display: inline-block;
                margin: 5px 10px 5px 0;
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

    <header>
        <h2>Sistem Informasi Akademik</h2>
        <p>Program Studi Sistem Informasi</p>
    </header>

    <nav>
        <a href="<?= site_url('/') ?>">Beranda</a>
        <a href="<?= site_url('mahasiswa') ?>">Mahasiswa</a>
        <a href="<?= site_url('dosen') ?>">Dosen</a>
        <a href="<?= site_url('mata-kuliah') ?>">Mata Kuliah</a>
        <a href="<?= site_url('tentang') ?>">Tentang</a>
    </nav>

</div>

<main>
    <?= $this->renderSection('content') ?>
</main>

<footer>
    <p>Praktikum Pemrograman Web II - SIAKAD</p>
</footer>

</body>
</html>
