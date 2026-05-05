<?php

include 'koneksi.php';

$id=$_POST['id'];
$nama=$_POST['nama'];
$tanggal=$_POST['tanggal_lahir'];
$jk=$_POST['jenis_kelamin'];
$alamat=$_POST['alamat'];
$diagnosa=$_POST['diagnosa'];

mysqli_query($koneksi,"UPDATE pasien SET

nama='$nama',
tanggal_lahir='$tanggal',
jenis_kelamin='$jk',
alamat='$alamat',
diagnosa='$diagnosa'

WHERE id='$id'");

header("location:index.php");

?>
