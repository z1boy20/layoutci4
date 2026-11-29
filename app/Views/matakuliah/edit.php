
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .form-container {
        max-width: 650px;
        margin: 20px auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .form-container h2 {
        margin-top: 0;
        margin-bottom: 8px;
        color: #193b60;
    }

    .form-description {
        color: #777;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-group input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px;
        border: 1px solid #ced4da;
        border-radius: 7px;
        font-size: 15px;
        outline: none;
    }

    .form-group input:focus {
        border-color: #286090;
        box-shadow: 0 0 5px rgba(40,96,144,0.2);
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-update {
        background: #245987;
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 15px;
    }

    .btn-update:hover {
        background: #193b60;
    }

    .btn-back {
        background: #e9ecef;
        color: #333;
        text-decoration: none;
        padding: 11px 22px;
        border-radius: 7px;
        font-size: 15px;
    }

    .btn-back:hover {
        background: #d6dce2;
    }
</style>

<div class="form-container">

    <h2>Edit Data Mata Kuliah</h2>
    <p class="form-description">
        Silakan perbarui informasi mata kuliah di bawah ini.
    </p>

    <form action="<?= base_url('mata-kuliah/update/' . $matakuliah['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode_mk"
                value="<?= esc($matakuliah['kode_mk']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_mk"
                value="<?= esc($matakuliah['nama_mk']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jumlah SKS</label>
            <input type="number" name="sks"
                value="<?= esc($matakuliah['sks']) ?>" min="1" required>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <input type="number" name="semester"
                value="<?= esc($matakuliah['semester']) ?>" min="1" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-update">
                Update Data
            </button>

            <a href="<?= base_url('mata-kuliah') ?>" class="btn-back">
                Kembali
            </a>
        </div>
    </form>

</div>

<?= $this->endSection() ?>
