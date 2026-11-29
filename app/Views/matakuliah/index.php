
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .matakuliah-container {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .matakuliah-container h2 {
        color: #193b60;
        margin: 0 0 22px;
        font-size: 28px;
    }

    /* Tombol Tambah Mata Kuliah */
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

    /* Tabel Mata Kuliah */
    .table-matakuliah {
        width: 100%;
        border-collapse: collapse;
    }

    .table-matakuliah th {
        background: #e9eff6;
        color: #193b60;
        padding: 13px;
        text-align: left;
    }

    .table-matakuliah td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table-matakuliah tr:hover td {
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

<div class="matakuliah-container">

    <h2>Data Mata Kuliah</h2>

    <a href="<?= base_url('mata-kuliah/create') ?>" class="btn-tambah">
        <span class="icon-plus">+</span>
        Tambah Mata Kuliah
    </a>

    <table class="table-matakuliah">
        <thead>
            <tr>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($matakuliah)): ?>
                <?php foreach ($matakuliah as $row): ?>
                    <tr>
                        <td><?= esc($row['kode_mk']) ?></td>
                        <td><?= esc($row['nama_mk']) ?></td>
                        <td><?= esc($row['sks']) ?></td>
                        <td><?= esc($row['semester']) ?></td>
                        <td>
                            <a href="<?= base_url('mata-kuliah/edit/' . $row['id']) ?>"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="<?= base_url('mata-kuliah/delete/' . $row['id']) ?>"
                                  method="post"
                                  class="aksi-form"
                                  onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">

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
                    <td colspan="5" style="text-align:center; color:#777;">
                        Belum ada data mata kuliah.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?= $this->endSection() ?>
