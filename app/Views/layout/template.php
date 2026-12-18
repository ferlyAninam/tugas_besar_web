<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Aplikasi Data Keluarga' ?></title>
    <style>
        body { font-family: Arial, sans-serif;font-size:18px; line-height:1,8; margin: 0; background-color: #2222; }
        header { padding: 20px; background-color: #151515; color: white; border-bottom: 4px solid #C8102E }
        nav { padding: 15px; background-color: #292929; }
        nav a { color: white; margin-right: 15px; text-decoration: none;}
        nav a:hover {color: #ff304f;}
        h1 {font-family: Georgia,serif;font: size: 36px;color: #c8102e;}
        p {font-family: Georgia,serif;font-size: 18px;color: #444;}
        main { padding: 20px; background-color: white; min-height: 400px; }
        footer { padding: 15px; text-align: center; background-color: #151515; color: white; border-top: 3px solid #c8102e; }
        .pagination { list-style: none; display: flex; gap: 10px; padding: 0; }
    </style>
</head>
<body>
<header>
    <h2>Aplikasi Data Keluarga</h2>
</header>
<nav>
    <a href="<?= base_url('/') ?>">Home</a>
    <a href="<?= base_url('keluarga') ?>">Keluarga</a>
    <a href="<?= base_url('tentang') ?>">Tentang</a>

    <?php if (session('isLoggedIn')): ?>
        <span style="color:white;margin-left:20px">Halo, <?= esc(session('nama')) ?></span>
        <form action="<?= base_url('logout') ?>" method="post" style="display:inline"><?=csrf_field()?>
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <a href="<?= base_url('login') ?>">Login</a>
        <a href="<?= base_url('register') ?>">Daftar</a>
    <?php endif; ?>
</nav>
<main>
    <?= $this->renderSection('content') ?>
</main>
<footer>
    Pemograman Web II - CodeIgniter 4
</footer>
</body>
</html>