<?php 
include 'header.php';
include_once 'koneksi.php'; 
?>

<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'");
$d = mysqli_fetch_assoc($data);
?>

<h3 class="page-title mb-3">Edit Anggota</h3>

<form action="anggota_edit_aksi.php" method="post">

    <input type="hidden" name="id_anggota" value="<?= $d['id_anggota']; ?>">

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $d['nama']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="<?= $d['alamat']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $d['email']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Profil</label>
        <input type="file" name="profil" class="form-control" value="<?= $d['profil']; ?>">
    </div>

    <div class="mb-3">
        <label>Status Keanggotaan</label>
        <select name="status_keanggotaan" class="form-control">
            <option <?= $d['status_keanggotaan']=='Aktif'?'selected':'' ?>>Aktif</option>
            <option <?= $d['status_keanggotaan']=='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
        </select>
    </div>

    <button type="submit" name="update" class="btn btn-warning">Update</button>
    <a href="anggota.php" class="btn btn-secondary">Kembali</a>
</form>
<?php
?>
</div>
</div>