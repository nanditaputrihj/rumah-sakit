<?php

include 'koneksi.php';

$nama=$_POST['nama'];
$tanggal=$_POST['tanggal_lahir'];
$jk=$_POST['jenis_kelamin'];
$alamat=$_POST['alamat'];
$diagnosa=$_POST['diagnosa'];

mysqli_query($koneksi,"INSERT INTO pasien 
VALUES('','$nama','$tanggal','$jk','$alamat','$diagnosa')");

header("location:index.php");

?>
