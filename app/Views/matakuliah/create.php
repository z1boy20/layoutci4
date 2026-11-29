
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

    .form-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .icon-tambah {
        width: 55px;
        height: 55px;
        min-width: 55px;
        background: linear-gradient(135deg, #24588b, #173b65);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(23,59,101,0.2);
    }

    .form-heading h2 {
        margin: 0 0 7px;
        color: #193b60;
    }

    .form-description {
        color: #777;
        margin: 0;
        font-size: 14px;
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
        transition: 0.3s;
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

    .btn-simpan {
        background: linear-gradient(135deg, #24588b, #173b65);
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-simpan:hover {
        background: #102b49;
        transform: translateY(-2px);
    }

    .btn-kembali {
        background: #e9ecef;
        color: #333;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 7px;
        font-size: 15px;
        transition: 0.3s;
    }

    .btn-kembali:hover {
        background: #d6dce2;
    }
</style>

<div class="form-container">

    <div class="form-heading">
        <div class="icon-tambah">＋</div>

        <div>
            <h2>Tambah Data Mata Kuliah</h2>
            <p class="form-description">
                Silakan masukkan informasi mata kuliah pada formulir berikut.
            </p>
        </div>
    </div>

    <form action="<?= base_url('mata-kuliah/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode_mk"
                   placeholder="Contoh: SI005" required>
        </div>

        <div class="form-group">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_mk"
                   placeholder="Masukkan nama mata kuliah" required>
        </div>

        <div class="form-group">
            <label>Jumlah SKS</label>
            <input type="number" name="sks"
                   placeholder="Contoh: 3" min="1" required>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <input type="number" name="semester"
                   placeholder="Contoh: 2" min="1" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                ✓ Simpan Data
            </button>

            <a href="<?= base_url('mata-kuliah') ?>" class="btn-kembali">
                ← Kembali
            </a>
        </div>

    </form>

</div>

<?= $this->endSection() ?>
