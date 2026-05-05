<?php
include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query($koneksi,"SELECT * FROM pasien WHERE id='$id'");
$d=mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pasien</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h4>Edit Data Pasien</h4>
</div>

<div class="card-body">

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" value="<?php echo $d['nama']; ?>" class="form-control">
</div>

<div class="mb-3">
<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" value="<?php echo $d['tanggal_lahir']; ?>" class="form-control">
</div>

<div class="mb-3">
<label>Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-control">

<option <?php if($d['jenis_kelamin']=="Laki-laki") echo "selected"; ?>>
Laki-laki
</option>

<option <?php if($d['jenis_kelamin']=="Perempuan") echo "selected"; ?>>
Perempuan
</option>

</select>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"><?php echo $d['alamat']; ?></textarea>
</div>

<div class="mb-3">
<label>Diagnosa</label>
<input type="text" name="diagnosa" value="<?php echo $d['diagnosa']; ?>" class="form-control">
</div>

<button class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>

</body>
</html>
