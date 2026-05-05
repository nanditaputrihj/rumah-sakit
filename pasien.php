<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pasien</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'layout/navbar.php'; ?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
<h3>Data Pasien</h3>
<button class="btn btn-primary">+ Tambah Pasien</button>
</div>

<div class="card shadow-sm">

<div class="card-body">

<div class="row mb-3">
<div class="col-md-4">
<input type="text" class="form-control" placeholder="Cari pasien...">
</div>
</div>

<div class="table-responsive">

<table class="table table-bordered table-hover">
<thead class="table-primary">
<tr>
<th>No</th>
<th>Nama Pasien</th>
<th>Umur</th>
<th>Jenis Kelamin</th>
<th>Alamat</th>
<th>No Telepon</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<tr>
<td>1</td>
<td>Siti Aminah</td>
<td>28</td>
<td>Perempuan</td>
<td>Jember</td>
<td>08123456789</td>
<td>
<button class="btn btn-warning btn-sm">Edit</button>
<button class="btn btn-danger btn-sm">Hapus</button>
</td>
</tr>

<tr>
<td>2</td>
<td>Ahmad Fauzi</td>
<td>35</td>
<td>Laki-laki</td>
<td>Banyuwangi</td>
<td>08234567891</td>
<td>
<button class="btn btn-warning btn-sm">Edit</button>
<button class="btn btn-danger btn-sm">Hapus</button>
</td>
</tr>

<tr>
<td>3</td>
<td>Dewi Lestari</td>
<td>22</td>
<td>Perempuan</td>
<td>Bondowoso</td>
<td>08345678912</td>
<td>
<button class="btn btn-warning btn-sm">Edit</button>
<button class="btn btn-danger btn-sm">Hapus</button>
</td>
</tr>

</tbody>

</table>

</div>

</div>
</div>

</div>

</body>
</html>
