<?php include 
    'header.php';
    'koneksi.php'; 
 ?>

<h3 class="page-title mb-3">Tambah Anggota</h3>

<form action="anggota_tambah_aksi.php" method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label>ID Anggota</label>
        <input type="text" name="id_anggota" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Profil</label>
        <input type="file" name="profil" require>
    </div>

    <div class="mb-3">
        <label>Status Keanggotaan</label>
        <select name="status_keanggotaan" class="form-control" required>
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
        </select>
    </div>

    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
    <a href="anggota.php" class="btn btn-secondary">Kembali</a>
</form>
