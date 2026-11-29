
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

    /* Tombol Tambah Mahasiswa */
    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 22px;
        background: linear-gradient(135deg, #24588b, #173b65);
        color: white !important;
        text-decoration: none !important;
        font-size: 15px;
        font-weight: bold;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(23,59,101,0.2);
        transition: all 0.3s ease;
        margin-bottom: 22px;
    }

    .btn-tambah:hover {
        background: #102b49;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(23,59,101,0.3);
    }

    .icon-plus {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 23px;
        height: 23px;
        background: rgba(255,255,255,0.2);
        border-radius: 6px;
        font-size: 20px;
    }

    /* Tabel Mahasiswa */
    .table-mahasiswa {
        width: 100%;
        border-collapse: collapse;
    }

    .table-mahasiswa th {
        background: #e9eff6;
        color: #193b60;
        padding: 13px;
        text-align: left;
    }

    .table-mahasiswa td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-mahasiswa tr:hover td {
        background: #f8fafc;
    }

    /* Tombol Aksi */
    .btn-edit, .btn-hapus {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #e6a23c;
    }

    .btn-hapus {
        background: #dc3545;
    }

    .aksi-form {
        display: inline;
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
