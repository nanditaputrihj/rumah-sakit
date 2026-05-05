<?php
include 'koneksi.php';
include 'navbar.php';

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM dokter WHERE id_dokter='$id'");
$d = mysqli_fetch_array($data);
?>

<div style="padding:30px">

<h2>Edit Dokter</h2>

<form method="POST">

Nama Dokter
<br>
<input type="text" name="nama" value="<?php echo $d['nama_dokter']; ?>" style="width:300px;padding:8px">
<br><br>

Spesialis
<br>
<input type="text" name="spesialis" value="<?php echo $d['spesialis']; ?>" style="width:300px;padding:8px">
<br><br>

No HP
<br>
<input type="text" name="hp" value="<?php echo $d['no_hp']; ?>" style="width:300px;padding:8px">
<br><br>

<button type="submit" name="update"
style="background:#2980b9;color:white;padding:10px 15px;border:none">
Update
</button>

</form>

</div>

<?php

if(isset($_POST['update'])){

mysqli_query($conn,"UPDATE dokter SET
nama_dokter='$_POST[nama]',
spesialis='$_POST[spesialis]',
no_hp='$_POST[hp]'
WHERE id_dokter='$id'
");

echo "<script>alert('Data berhasil diupdate');location='dokter.php';</script>";

}
?>
