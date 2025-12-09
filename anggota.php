<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<h3 class="page-title mb-3">Data Anggota</h3>
<div class="container">
<a href="anggota_tambah.php" class="btn btn-primary">+ Tambah Anggota</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>ID Anggota</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Profil</th>
            <th>Status</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM anggota");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['id_anggota']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td><?= $d['email']; ?></td>
            <td>
                        <?php if($d['profil'] != "") { ?>
                            <img src="<?php echo $d['profil']; ?>" width="70" height="70">
                        <?php } else { ?>
                            <span>Tidak ada foto</span>
                        <?php 
                         } 
                        ?>
                    </td>
            <td><?= $d['status_keanggotaan']; ?></td>
            <td>
                <a href="anggota_edit.php?id=<?= $d['id_anggota']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="anggota_edit_aksi.php?hapus=<?= $d['id_anggota']; ?>" 
                   onclick="return confirm('Yakin hapus?')"
                   class="btn btn-sm btn-danger">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
</div>



