<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Tentang</h1>
<p>Aplikasi Data Keluarga merupakan sebuah aplikasi berbasis web yang dibuat untuk membantu proses pengelolaan dan penyimpanan data keluarga agar menjadi lebih mudah, rapi, dan teratur. Aplikasi ini dikembangkan sebagai bagian dari pembelajaran Pemrograman Web II, sekaligus sebagai sarana untuk menerapkan ilmu yang telah dipelajari selama perkuliahan.
    <br><br>
Melalui aplikasi ini, pengguna dapat melihat dan mengelola informasi yang berkaitan dengan data keluarga sesuai dengan fitur yang tersedia. Dengan adanya sistem ini, diharapkan proses pencatatan data dapat dilakukan dengan lebih praktis sehingga informasi yang dibutuhkan lebih mudah ditemukan dan dikelola.
<br><br>
Dalam proses pembuatannya, aplikasi ini menggunakan CodeIgniter 4 sebagai framework PHP, serta memanfaatkan database untuk menyimpan data. Pembuatan aplikasi ini juga menjadi kesempatan untuk belajar lebih banyak tentang bagaimana sebuah website dirancang, bagaimana halaman saling terhubung, dan bagaimana data dapat ditampilkan melalui sebuah sistem berbasis web.
<br><br>
Aplikasi ini masih dapat dikembangkan lebih lanjut, baik dari segi tampilan maupun fitur, agar menjadi lebih baik dan bermanfaat bagi penggunanya. Semoga aplikasi Data Keluarga ini dapat menjadi salah satu hasil pembelajaran yang menambah pengalaman dan pemahaman dalam bidang teknologi informasi, khususnya pengembangan web.
</p>
<br>
<p>Nama: <?= $nama ?></p>
<p>NPM: <?= $npm ?></p>
<p>Semester: <?= $semester ?></p>
<p>Program Studi: <?= $prodi ?></p>
<p>Mata Kuliah: <?= $matakuliah ?></p>
<?= $this->endSection() ?>