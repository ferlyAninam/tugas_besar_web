<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Registrasi</h1>

<?php if (session('errors')): ?>
    <ul style="color:red">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="<?= base_url('register') ?>" method="post"><?=csrf_field()?>
    <p>Nama<br><input type="text" name="nama" value="<?= old('nama') ?>"></p>
    <p>Email<br><input type="email" name="email" value="<?= old('email') ?>"></p>
    <p>Password<br><input type="password" name="password"></p>
    <button type="submit">Daftar</button>
</form>
<p>Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a></p>
<?= $this->endSection() ?>