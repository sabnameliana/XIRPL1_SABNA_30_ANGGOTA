<?php
include 'koneksi.php';
include 'header.php';
?>

        <div class="container">
            <h2>Data Anggota</h2>
        <a href="anggota_tambah.php">Tambah Anggota</a>
        <br><br>
        <table class="table">
            <tr>
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Profil</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>

            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "select * from anggota");
            while($d = mysqli_fetch_array($data)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $d['nama']; ?></td>
                        <td><?php echo $d['alamat']; ?></td>
                        <td><?php echo $d['email']; ?></td>
                        <td>
                        <?php if($d['profil'] != "") { ?>
                            <img src="upload/<?php echo $d['profil']; ?>" width="70" height="70">
                        <?php } else { ?>
                            <span>Tidak ada foto</span>
                        <?php 
                         } 
                        ?>
                    </td>
                        <td><?php echo $d['status_keanggotaan']; ?></td>
                        <td>
                            <a href="anggota_edit.php?id=<?php echo $d['id_anggota'] ?>">Edit</a>
                            <a href="anggota_hapus.php?id=<?php echo $d['id_anggota'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus Data?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
            
        </table>
    </body>
</html>
