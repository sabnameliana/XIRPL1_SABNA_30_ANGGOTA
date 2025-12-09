<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$email  = $_POST['email'];
$status = $_POST['status_keanggotaan'];

$foto = $_FILES['profil']['name'];
$tmp  = $_FILES['profil']['tmp_name'];

move_uploaded_file($tmp, "upload/" . $foto);

mysqli_query($koneksi, "
    INSERT INTO anggota (nama, alamat, email, profil, status_keanggotaan)
    VALUES ('$nama', '$alamat', '$email', '$foto', '$status')");

header("location:index.php");