<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Login</h1>

<?php if (session('success')): ?>
    <div style="background:#d4edda;padding:10px;margin:10px 0"><?= esc(session('success')) ?></div>
<?php endif; ?>
<?php if (session('error')): ?>
    <p style="color:red"><?= esc(session('error')) ?></p>
<?php endif; ?>

<form action="<?= base_url('login') ?>" method="post"><?=csrf_field()?>
    <p>Email<br><input type="email" name="email" value="<?= old('email') ?>"></p>
    <p>Password<br><input type="password" name="password"></p>
    <button type="submit">Login</button>
</form>
<p>Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
<?= $this->endSection() ?>