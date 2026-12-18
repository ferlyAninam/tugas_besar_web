<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<h1>Data Keluarga</h1>

<?php if (session()->getFlashdata('success')): ?>
    <div style="background:#d4edda;padding:10px;margin:10px 0">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>
<?php if (session('error')): ?>
    <div style="background:#f8d7da;padding:10px;margin:10px 0">
        <?= esc(session('error')) ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('keluarga') ?>" method="get">
    <input type="text" name="keyword" value="<?= esc($keyword ?? '') ?>" placeholder="Cari nama atau hubungan">
    <button type="submit">Cari</button>
</form>

<p><a href="<?= base_url('keluarga/tambah') ?>">+ Tambah Anggota</a></p>

<table border="1" cellpadding="8">
    <tr>
        <th>Nama</th>
        <th>Foto</th>
        <th>Hubungan</th>
        <th>TTL</th>
        <th>JK</th>
        <th>Alamat</th>
        <th>Ditambah oleh</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($keluarga as $k): ?>
    <tr>
        <td><?= esc($k['nama']) ?></td>
        <td>
            <?php if (! empty($k['foto'])): ?>
                <img src="<?= base_url('uploads/keluarga/' . $k['foto']) ?>" alt="Foto <?= esc($k['nama']) ?>" width="80">
            <?php else: ?>
                Tidak ada foto
            <?php endif; ?>
        </td>
        <td><?= esc($k['hubungan']) ?></td>
        <td>
            <?= esc($k['tempat_lahir'] ?? '-') ?><?= ! empty($k['tanggal_lahir']) ? ', ' . date('d-m-Y', strtotime($k['tanggal_lahir'])) : '' ?>
        </td>
        <td><?= esc($k['jenis_kelamin']) ?></td>
        <td><?= esc($k['alamat']) ?></td>
        <td><?= esc($k['nama_petugas'] ?? '-') ?></td>
        <td>
            <a href="<?= base_url('keluarga/edit/' . $k['id']) ?>">Edit</a>
            <?php if (session('role') === 'admin'): ?>
            <form action="<?= base_url('keluarga/delete/' . $k['id']) ?>" method="post" style="display:inline">
                <?= csrf_field() ?>
                <button type="submit" onclick="return confirm('Hapus data?')">Hapus</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?= $pager->links('keluarga') ?>
<?= $this->endSection() ?>