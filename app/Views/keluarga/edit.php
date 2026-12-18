<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Edit Anggota Keluarga</h1>

<?php if (session('errors')): ?>
    <ul style="color:red">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= base_url('keluarga/update/' . $keluarga['id']) ?>" method="post">
    <?= csrf_field() ?>
    <p>Nama<br><input type="text" name="nama" value="<?= esc(old('nama', $keluarga['nama'])) ?>"></p>
    <p>Hubungan<br><input type="text" name="hubungan" value="<?= esc(old('hubungan', $keluarga['hubungan'])) ?>"></p>
    <p>Jenis Kelamin<br>
        <select name="jenis_kelamin">
            <?php $jk = old('jenis_kelamin', $keluarga['jenis_kelamin']); ?>
            <option value="L" <?= $jk == 'L' ? 'selected' : '' ?>>L</option>
            <option value="P" <?= $jk == 'P' ? 'selected' : '' ?>>P</option>
        </select>
    </p>
    <p>Alamat<br><input type="text" name="alamat" value="<?= esc(old('alamat', $keluarga['alamat'])) ?>"></p>
    <p>Tempat Lahir<br><input type="text" name="tempat_lahir" value="<?= esc(old('tempat_lahir', $keluarga['tempat_lahir'])) ?>"></p>
    <p>Tanggal Lahir<br><input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir', $keluarga['tanggal_lahir'])) ?>"></p>
    <button type="submit">Update</button>
</form>
<?= $this->endSection() ?>