<?php
include 'koneksi.php';
$data = mysqli_query($koneksi,"SELECT * FROM pasien");
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>MedCare Hospital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>

<style>

body{
background:#f4f7fb;
font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */

.navbar{
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

/* HERO */

.hero{
padding:120px 80px;
background:linear-gradient(120deg,#eaf2ff,#ffffff);
}

.hero img{
width:450px;
border-radius:15px;
}

/* SECTION */

.section{
padding:90px 80px;
}

/* CARD */

.card-stat{
border:none;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
padding:30px;
transition:0.3s;
}

.card-stat:hover{
transform:translateY(-10px);
}

/* DOCTOR */

.doctor-card img{
width:120px;
border-radius:50%;
}

/* TESTIMONI */

.testimonial{
background:white;
border-radius:10px;
padding:25px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

/* CERTIFICATE */

.cert img{
width:100%;
border-radius:10px;
}

/* MAP */

.map{
border-radius:10px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

</style>

</head>

<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid px-5">

<a class="navbar-brand fw-bold text-primary">🏥 MedCare</a>

<ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="pasien.php">Pasien</a></li>
<li class="nav-item"><a class="nav-link" href="dokter.php">Dokter</a></li>
<li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal</a></li>

</ul>

</div>
</nav>



<!-- HERO -->

<div class="hero">

<div class="container-fluid">

<div class="row align-items-center">

<div class="col-md-6" data-aos="fade-right">

<h1 class="fw-bold text-primary mb-3">
Modern Hospital Management
</h1>

<p class="text-muted mb-4">
Platform digital modern untuk mengelola layanan kesehatan,
pasien, dokter, jadwal konsultasi, dan informasi rumah sakit.
</p>

<a href="tambah.php" class="btn btn-primary btn-lg">
Tambah Pasien
</a>

</div>

<div class="col-md-6 text-center" data-aos="fade-left">

<img src="https://img.freepik.com/free-photo/doctor-with-stethoscope-hands-hospital-background_1423-1.jpg">

</div>

</div>

</div>

</div>



<!-- STATISTICS -->

<div class="section bg-light">

<div class="container-fluid">

<div class="row g-4">

<div class="col-md-3" data-aos="fade-up">
<div class="card-stat">
<h6>Total Pasien</h6>
<h2 class="text-primary"><?= $total ?></h2>
</div>
</div>

<div class="col-md-3" data-aos="fade-up">
<div class="card-stat">
<h6>Dokter</h6>
<h2 class="text-primary">12</h2>
</div>
</div>

<div class="col-md-3" data-aos="fade-up">
<div class="card-stat">
<h6>Kamar</h6>
<h2 class="text-primary">24</h2>
</div>
</div>

<div class="col-md-3" data-aos="fade-up">
<div class="card-stat">
<h6>Pasien Hari Ini</h6>
<h2 class="text-primary">5</h2>
</div>
</div>

</div>

</div>

</div>



<!-- ABOUT -->

<div class="section">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6" data-aos="fade-right">

<img src="https://images.unsplash.com/photo-1580281657527-47f249e8f4df" class="img-fluid rounded">

</div>

<div class="col-md-6" data-aos="fade-left">

<h2>Our Hospital</h2>

<p class="text-muted">
MedCare Hospital merupakan rumah sakit modern dengan
teknologi digital untuk meningkatkan kualitas pelayanan kesehatan.
</p>

</div>

</div>

</div>

</div>



<!-- WHY CHOOSE US -->

<div class="section bg-light">

<div class="container">

<h2 class="text-center mb-5">Why Choose Our Hospital</h2>

<div class="row">

<div class="col-md-4" data-aos="zoom-in">
<div class="card-stat">
<h5>Professional Doctors</h5>
<p>Tim dokter spesialis berpengalaman.</p>
</div>
</div>

<div class="col-md-4" data-aos="zoom-in">
<div class="card-stat">
<h5>Modern Equipment</h5>
<p>Peralatan medis teknologi terbaru.</p>
</div>
</div>

<div class="col-md-4" data-aos="zoom-in">
<div class="card-stat">
<h5>24/7 Service</h5>
<p>Layanan kesehatan selama 24 jam.</p>
</div>
</div>

</div>

</div>

</div>



<!-- DOCTORS -->

<div class="section">

<div class="container">

<h2 class="text-center mb-5">Our Doctors</h2>

<div class="row text-center">

<div class="col-md-3" data-aos="fade-up">

<div class="doctor-card">

<img src="https://randomuser.me/api/portraits/men/32.jpg">

<h6 class="mt-2">Dr. Andi</h6>
<p class="text-muted">Cardiologist</p>

</div>

</div>

<div class="col-md-3" data-aos="fade-up">

<div class="doctor-card">

<img src="https://randomuser.me/api/portraits/women/44.jpg">

<h6 class="mt-2">Dr. Maya</h6>
<p class="text-muted">Pediatrician</p>

</div>

</div>

</div>

</div>

</div>



<!-- TESTIMONIAL -->

<div class="section bg-light">

<div class="container">

<h2 class="text-center mb-5">Patient Stories</h2>

<div class="row">

<div class="col-md-6" data-aos="fade-right">

<div class="testimonial">

<p>
Pelayanan rumah sakit sangat baik dan dokter sangat profesional.
</p>

<b>- Ahmad</b>

</div>

</div>

<div class="col-md-6" data-aos="fade-left">

<div class="testimonial">

<p>
Fasilitas lengkap dan modern.
</p>

<b>- Siti</b>

</div>

</div>

</div>

</div>

</div>



<!-- CERTIFICATE -->

<div class="section">

<div class="container">

<h2 class="text-center mb-5">Certificates</h2>

<div class="row">

<div class="col-md-4 cert" data-aos="zoom-in">
<img src="https://img.freepik.com/free-vector/certificate-template_23-2148500034.jpg">
</div>

<div class="col-md-4 cert" data-aos="zoom-in">
<img src="https://img.freepik.com/free-vector/certificate-template_23-2148500034.jpg">
</div>

<div class="col-md-4 cert" data-aos="zoom-in">
<img src="https://img.freepik.com/free-vector/certificate-template_23-2148500034.jpg">
</div>

</div>

</div>

</div>



<!-- VISION MISSION -->

<div class="section bg-light">

<div class="container">

<div class="row">

<div class="col-md-6" data-aos="fade-right">

<h3>Vision</h3>
<p>Menjadi rumah sakit modern dan terpercaya.</p>

</div>

<div class="col-md-6" data-aos="fade-left">

<h3>Mission</h3>
<ul>
<li>Memberikan pelayanan kesehatan terbaik</li>
<li>Menggunakan teknologi modern</li>
<li>Meningkatkan kualitas tenaga medis</li>
</ul>

</div>

</div>

</div>

</div>



<!-- LOCATION -->

<div class="section">

<div class="container">

<h3 class="mb-4">Location</h3>

<div class="map">

<iframe
src="https://www.google.com/maps?q=rumah+sakit+malang&output=embed"
width="100%"
height="350"
style="border:0;">
</iframe>

</div>

</div>

</div>



<!-- FOOTER -->

<footer class="bg-dark text-white text-center p-4">

© 2026 MedCare Hospital System

</footer>



<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({
duration:1000
});
</script>

</body>
</html>
