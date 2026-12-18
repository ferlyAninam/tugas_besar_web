<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Tambah Anggota Keluarga</h1>

<?php if (session('errors')): ?>
    <ul style="color:red">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= base_url('keluarga') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <p>Nama<br><input type="text" name="nama" value="<?= esc(old('nama')) ?>"></p>
    <p>Hubungan<br><input type="text" name="hubungan" value="<?= esc(old('hubungan')) ?>"></p>
    <p>Jenis Kelamin<br>
        <select name="jenis_kelamin">
            <option value="L" <?= old('jenis_kelamin') == 'L' ? 'selected' : '' ?>>L</option>
            <option value="P" <?= old('jenis_kelamin') == 'P' ? 'selected' : '' ?>>P</option>
        </select>
    </p>
    <p>Alamat<br><input type="text" name="alamat" value="<?= esc(old('alamat')) ?>"></p>
    <p>Tempat Lahir<br><input type="text" name="tempat_lahir" value="<?= esc(old('tempat_lahir')) ?>"></p>
    <p>Tanggal Lahir<br><input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir')) ?>"></p>
    <p>Foto (JPG/PNG, maks 2 MB)<br><input type="file" name="foto" accept="image/*"></p>
    <button type="submit">Simpan</button>
</form>
<?= $this->endSection() ?>