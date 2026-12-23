<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .mahasiswa-container {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .mahasiswa-container h2 {
        color: #193b60;
        margin: 0 0 22px;
        font-size: 28px;
    }

    .btn-tambah {
        display: inline-block;
        background: #24588b;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .btn-tambah:hover {
        background: #173b65;
        color: white;
    }

    .icon-plus {
        font-size: 18px;
        margin-right: 5px;
    }

    .table-mahasiswa {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .table-mahasiswa th,
    .table-mahasiswa td {
        padding: 13px 15px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .table-mahasiswa th {
        background: #24588b;
        color: white;
    }

    .table-mahasiswa tr:hover {
        background: #f5f8fc;
    }

    .btn-edit,
    .btn-hapus {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-edit {
        background: #ffc107;
        color: #222;
    }

    .btn-hapus {
        background: #dc3545;
        color: white;
    }

    .aksi-form {
        display: inline;
    }

    @media (max-width: 600px) {
        .mahasiswa-container {
            padding: 18px;
            overflow-x: auto;
        }

        .table-mahasiswa {
            min-width: 600px;
        }
    }
</style>

<div class="mahasiswa-container">

    <h2>Data Mahasiswa</h2>

    <a href="<?= base_url('mahasiswa/create') ?>" class="btn-tambah">
        <span class="icon-plus">+</span>
        Tambah Mahasiswa
    </a>

    <table class="table-mahasiswa">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($mahasiswa)): ?>
                <?php foreach ($mahasiswa as $row): ?>
                    <tr>
                        <td><?= esc($row['nim']) ?></td>
                        <td><?= esc($row['nama']) ?></td>
                        <td><?= esc($row['prodi']) ?></td>
                        <td>
                            <a href="<?= base_url('mahasiswa/edit/' . $row['id']) ?>"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="<?= base_url('mahasiswa/delete/' . $row['id']) ?>"
                                  method="post"
                                  class="aksi-form"
                                  onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                <?= csrf_field() ?>

                                <button type="submit" class="btn-hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:#777;">
                        Belum ada data mahasiswa.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?= $this->endSection() ?>
