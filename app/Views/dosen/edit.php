<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Data Dosen</h2>

<form action="<?= base_url('dosen/update/' . $dosen['id']) ?>" method="post">
    <?= csrf_field() ?>

    <label>NIDN</label>
    <input type="text" name="nidn" value="<?= esc($dosen['nidn']) ?>" required>

    <br><br>

    <label>Nama Dosen</label>
    <input type="text" name="nama" value="<?= esc($dosen['nama']) ?>" required>

    <br><br>

    <label>Program Studi</label>
    <input type="text" name="prodi" value="<?= esc($dosen['prodi']) ?>" required>

    <br><br>

    <button type="submit">Update</button>
    <a href="<?= base_url('dosen') ?>">Kembali</a>
</form>

<?= $this->endSection() ?>