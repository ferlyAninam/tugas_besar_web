<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<style>
    .hero { text-align: center; padding: 30px 10px; }
    .hero h1 { color: #c8102e; margin-bottom: 10px; }
    .hero p { max-width: 650px; margin: 0 auto 20px; line-height: 1.6; }
    .btn { display: inline-block; padding: 10px 22px; background: #c8102e; color: white; text-decoration: none; border-radius: 6px; margin: 0 5px; }
    .btn.outline { background: white; color: #c8102e; border: 1px solid #c8102e; }
    .cards { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-top: 30px; }
    .card { flex: 1 1 220px; max-width: 280px; background: #fff; border-top: 4px solid #c8102e; padding: 18px; box-shadow: 0 2px 6px rgba(0,0,0,.12); border-radius: 6px; }
    .card h3 { margin-top: 0; }
</style>

<div class="hero">
    <h1>Selamat Datang</h1>
    <p>
        Silahkan login atau mendaftar terlebih dahulu <br>
    </p>
    <?php if (session('isLoggedIn')): ?>
        <a class="btn" href="<?= base_url('keluarga') ?>">Lihat Data Keluarga</a>
    <?php else: ?>
        <a class="btn" href="<?= base_url('login') ?>">Login</a>
        <a class="btn outline" href="<?= base_url('register') ?>">Daftar</a>
    <?php endif; ?>
</div>

<div class="cards">
    <div class="card">
        <h3>Kelola Data</h3>
        <p>Tambah, lihat, ubah, dan hapus data anggota keluarga dengan mudah.</p>
    </div>
    <div class="card">
        <h3>Cari dan Rapi</h3>
        <p>Cari anggota berdasarkan nama atau hubungan, data tampil per halaman.</p>
    </div>
    <div class="card">
        <h3>Foto dan Aman</h3>
        <p>Upload foto anggota, dengan login dan hak akses admin untuk menjaga data.</p>
    </div>
</div>
<?= $this->endSection() ?>