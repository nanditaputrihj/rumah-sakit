<?php
include 'koneksi.php';
include 'navbar.php';
?>

<div style="padding:30px">

<h2>Tambah Dokter</h2>

<form method="POST">

Nama Dokter
<br>
<input type="text" name="nama" required style="width:300px;padding:8px">
<br><br>

Spesialis
<br>
<input type="text" name="spesialis" required style="width:300px;padding:8px">
<br><br>

No HP
<br>
<input type="text" name="hp" required style="width:300px;padding:8px">
<br><br>

<button type="submit" name="simpan"
style="background:#27ae60;color:white;padding:10px 15px;border:none">
Simpan
</button>

</form>

</div>

<?php

if(isset($_POST['simpan'])){

mysqli_query($conn,"INSERT INTO dokter VALUES(
'',
'$_POST[nama]',
'$_POST[spesialis]',
'$_POST[hp]'
)");

echo "<script>alert('Data berhasil ditambahkan');location='dokter.php';</script>";

}
?>
