<?php
include 'koneksi.php';

$id     = $_POST['id_anggota'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$email  = $_POST['email'];
$status = $_POST['status_keanggotaan'];

if($_FILES['profil']['name'] != ""){

    $namaFile = $_FILES['profil']['name'];
    $tmp = $_FILES['profil']['tmp_name'];

    move_uploaded_file($tmp, "upload/$namaFile");

    $fotoBaru = "upload/$namaFile";

    mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama',
        alamat='$alamat',
        email='$email',
        profil='$fotoBaru',
        status_keanggotaan='$status'
        WHERE id_anggota='$id'
    ");

} else {

    mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama',
        alamat='$alamat',
        email='$email',
        status_keanggotaan='$status'
        WHERE id_anggota='$id'
    ");
}

header("location:index.php");
?>