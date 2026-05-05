<?php
include 'koneksi.php';
include "layout/navbar.php";


$query = mysqli_query($koneksi, "SELECT * FROM dokter");

?>

<div style="padding:30px">

<h2>Data Dokter</h2>

<a href="tambah_dokter.php" 
style="background:#3498db;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">
+ Tambah Dokter
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
<tr style="background:#2c3e50;color:white">
<th>No</th>
<th>Nama Dokter</th>
<th>Spesialis</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d = mysqli_fetch_array($query)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_dokter']; ?></td>
<td><?php echo $d['spesialis']; ?></td>
<td><?php echo $d['no_hp']; ?></td>
<td>

<a href="edit_dokter.php?id=<?php echo $d['id_dokter']; ?>" 
style="background:orange;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;">
Edit
</a>

<a href="hapus_dokter.php?id=<?php echo $d['id_dokter']; ?>" 
style="background:red;color:white;padding:5px 10px;text-decoration:none;border-radius:4px;">
Hapus
</a>

</td>
</tr>

<?php } ?>

</table>
</div>
