<?php

session_start();

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Sky Base - Modern Cloud Storage</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:
linear-gradient(
135deg,
#eef2ff,
#faf5ff,
#ffffff
);

overflow-x:hidden;

color:#374151;

}

/* NAVBAR */

.navbar{

width:100%;

padding:24px 8%;

display:flex;

justify-content:space-between;

align-items:center;

position:fixed;

top:0;

left:0;

z-index:999;

background:
rgba(255,255,255,0.7);

backdrop-filter:blur(16px);

box-shadow:
0 4px 20px rgba(0,0,0,0.03);

}

.logo{

font-size:34px;

font-weight:700;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

-webkit-background-clip:text;

-webkit-text-fill-color:transparent;

}

.nav-links{

display:flex;

align-items:center;

gap:18px;

}

.nav-links a{

text-decoration:none;

font-size:15px;

font-weight:500;

color:#4b5563;

transition:0.3s;

}

.nav-links a:hover{

color:#7c3aed;

}

.btn-login{

padding:12px 22px;

border-radius:14px;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

color:white !important;

font-weight:600;

}

/* HERO */

.hero{

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

padding:140px 8% 80px;

gap:60px;

flex-wrap:wrap;

}

.hero-left{

flex:1;

min-width:320px;

}

.hero-title{

font-size:68px;

line-height:1.15;

font-weight:700;

margin-bottom:25px;

color:#111827;

}

.hero-title span{

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

-webkit-background-clip:text;

-webkit-text-fill-color:transparent;

}

.hero-desc{

font-size:18px;

line-height:1.9;

color:#6b7280;

margin-bottom:35px;

max-width:650px;

}

.hero-buttons{

display:flex;

gap:18px;

flex-wrap:wrap;

}

.primary-btn{

padding:16px 28px;

border-radius:18px;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

color:white;

text-decoration:none;

font-weight:600;

transition:0.3s;

}

.primary-btn:hover{

transform:translateY(-3px);

}

.secondary-btn{

padding:16px 28px;

border-radius:18px;

background:white;

color:#7c3aed;

text-decoration:none;

font-weight:600;

border:1px solid #ddd;

transition:0.3s;

}

.secondary-btn:hover{

transform:translateY(-3px);

}

/* HERO CARD */

.hero-right{

flex:1;

min-width:320px;

display:flex;

justify-content:center;

}

.cloud-card{

width:100%;

max-width:480px;

padding:35px;

border-radius:35px;

background:
rgba(255,255,255,0.78);

backdrop-filter:blur(16px);

box-shadow:
0 10px 40px rgba(0,0,0,0.06);

}

.cloud-top{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:30px;

}

.storage-bar{

width:100%;

height:16px;

background:#ede9fe;

border-radius:999px;

overflow:hidden;

margin-top:15px;

}

.storage-fill{

width:72%;

height:100%;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

border-radius:999px;

}

.file-box{

padding:18px;

border-radius:18px;

background:#faf5ff;

margin-top:18px;

display:flex;

justify-content:space-between;

align-items:center;

}

.file-left{

display:flex;

align-items:center;

gap:14px;

}

.file-icon{

font-size:28px;

}

.file-name{

font-weight:600;

}

.file-size{

font-size:13px;

color:#6b7280;

}

/* FEATURES */

.features{

padding:100px 8%;

}

.section-title{

text-align:center;

font-size:46px;

font-weight:700;

margin-bottom:20px;

}

.section-desc{

text-align:center;

font-size:17px;

color:#6b7280;

max-width:750px;

margin:auto;

line-height:1.8;

margin-bottom:60px;

}

.feature-grid{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(280px,1fr));

gap:28px;

}

.feature-card{

padding:35px;

border-radius:28px;

background:
rgba(255,255,255,0.82);

backdrop-filter:blur(14px);

box-shadow:
0 10px 30px rgba(0,0,0,0.04);

transition:0.3s;

}

.feature-card:hover{

transform:translateY(-6px);

}

.feature-icon{

font-size:42px;

margin-bottom:20px;

}

.feature-title{

font-size:24px;

font-weight:600;

margin-bottom:15px;

}

.feature-desc{

line-height:1.9;

color:#6b7280;

}

/* ROLE SECTION */

.roles{

padding:40px 8% 100px;

}

.role-grid{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(250px,1fr));

gap:25px;

}

.role-card{

padding:30px;

border-radius:26px;

background:white;

box-shadow:
0 10px 30px rgba(0,0,0,0.05);

}

.role-card h2{

margin-bottom:20px;

}

.role-card ul{

padding-left:20px;

line-height:2;

color:#6b7280;

}

/* FOOTER */

.footer{

padding:35px;

text-align:center;

font-size:14px;

color:#6b7280;

}

/* RESPONSIVE */

@media(max-width:900px){

.hero-title{

font-size:50px;

}

.nav-links{

display:none;

}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">

☁ Sky Base

</div>

<div class="nav-links">

<a href="#features">

Fitur

</a>

<a href="#roles">

Role

</a>

<a href="login.php"
class="btn-login">

Login

</a>

</div>

</div>

<!-- HERO -->

<section class="hero">

<div class="hero-left">

<h1 class="hero-title">

Modern <span>Cloud Storage</span>
for Smart Digital Collaboration

</h1>

<p class="hero-desc">

Sky Base adalah platform cloud storage modern
dengan sistem upload file profesional,
pengelolaan hak akses pengguna,
monitoring storage,
dan keamanan file yang dirancang
untuk pengalaman digital yang elegan,
cepat, dan nyaman digunakan.

</p>

<div class="hero-buttons">

<a href="register.php"
class="primary-btn">

Register

</a>

<a href="login.php"
class="secondary-btn">

Login

</a>

</div>

</div>

<div class="hero-right">

<div class="cloud-card">

<div class="cloud-top">

<div>

<h2>Cloud Storage</h2>

<p style="color:#6b7280;">

72% Storage Used

</p>

</div>

<div style="font-size:42px;">

☁

</div>

</div>

<div class="storage-bar">

<div class="storage-fill"></div>

</div>

<div class="file-box">

<div class="file-left">

<div class="file-icon">

📄

</div>

<div>

<div class="file-name">

proposal_project.pdf

</div>

<div class="file-size">

2.4 MB

</div>

</div>

</div>

<div>

✅

</div>

</div>

<div class="file-box">

<div class="file-left">

<div class="file-icon">

🖼

</div>

<div>

<div class="file-name">

design_ui.png

</div>

<div class="file-size">

4.1 MB

</div>

</div>

</div>

<div>

🔒

</div>

</div>

<div class="file-box">

<div class="file-left">

<div class="file-icon">

🎥

</div>

<div>

<div class="file-name">

presentation.mp4

</div>

<div class="file-size">

24 MB

</div>

</div>

</div>

<div>

🌍

</div>

</div>

</div>

</div>

</section>

<!-- FEATURES -->

<section class="features"
id="features">

<h1 class="section-title">

✨ Fitur Unggulan

</h1>

<p class="section-desc">

Sky Base menghadirkan sistem cloud storage modern
dengan pengelolaan file,
keamanan,
dan hak akses pengguna
yang profesional dan fleksibel.

</p>

<div class="feature-grid">

<div class="feature-card">

<div class="feature-icon">

📂

</div>

<div class="feature-title">

Smart File Upload

</div>

<div class="feature-desc">

Upload berbagai jenis file populer
dengan sistem validasi format,
ukuran maksimal,
dan pengaturan upload dinamis oleh admin.

</div>

</div>

<div class="feature-card">

<div class="feature-icon">

🔐

</div>

<div class="feature-title">

Role Management

</div>

<div class="feature-desc">

Sistem role modern:
Admin,
User,
Viewer,
dan Guest
dengan hak akses berbeda
untuk keamanan cloud storage lebih baik.

</div>

</div>

<div class="feature-card">

<div class="feature-icon">

📊

</div>

<div class="feature-title">

Storage Monitoring

</div>

<div class="feature-desc">

Admin dapat memonitor total upload,
penggunaan storage,
jumlah file public/private,
dan aktivitas platform secara realtime.

</div>

</div>

<div class="feature-card">

<div class="feature-icon">

🚀

</div>

<div class="feature-title">

Upgrade Request System

</div>

<div class="feature-desc">

Viewer dapat mengajukan kenaikan role menjadi User,
dan admin memiliki hak untuk menerima atau menolak permintaan.

</div>

</div>

</div>

</section>

<!-- ROLE -->

<section class="roles"
id="roles">

<h1 class="section-title">

👥 Sistem Role Pengguna

</h1>

<p class="section-desc">

Sky Base menggunakan sistem role management
untuk menjaga keamanan,
hak akses,
dan pengelolaan file secara profesional.

</p>

<div class="role-grid">

<div class="role-card">

<h2>

👑 Admin

</h2>

<ul>

<li>Mengelola semua file</li>

<li>Melihat statistik storage</li>

<li>Mengatur jenis upload</li>

<li>Mengatur kapasitas upload</li>

<li>Menyetujui upgrade role</li>

</ul>

</div>

<div class="role-card">

<h2>

📤 User

</h2>

<ul>

<li>Upload file</li>

<li>Delete file sendiri</li>

<li>Download file</li>

<li>Mengatur file public/private</li>

</ul>

</div>

<div class="role-card">

<h2>

👁 Viewer

</h2>

<ul>

<li>Melihat file public</li>

<li>Download file public</li>

<li>Mengajukan upgrade role</li>

<li>Tidak dapat upload file</li>

</ul>

</div>

<div class="role-card">

<h2>

🌐 Guest

</h2>

<ul>

<li>Melihat homepage</li>

<li>Melihat informasi platform</li>

<li>Tidak dapat mengakses dashboard</li>

<li>Tidak dapat upload file</li>

</ul>

</div>

</div>

</section>

<!-- FOOTER -->

<div class="footer">

© <?php echo date('Y'); ?>
Sky Base — Modern Cloud Storage Platform

</div>

</body>
</html>