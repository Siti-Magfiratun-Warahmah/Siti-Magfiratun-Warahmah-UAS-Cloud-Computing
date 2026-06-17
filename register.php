<?php

include 'config.php';

if(isset($_POST['register'])){

$username = $_POST['username'];

$password = md5($_POST['password']);

$cek = mysqli_query(

$conn,

"SELECT * FROM users
WHERE username='$username'"

);

if(mysqli_num_rows($cek) > 0){

$error = "Username sudah digunakan!";

}else{

mysqli_query(

$conn,

"INSERT INTO users(username,password,role)
VALUES('$username','$password','viewer')"

);


$success = "Registrasi berhasil!";

}

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register - Sky Base</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(
135deg,
#eef2ff,
#f5f3ff,
#ffffff
);

overflow:hidden;

position:relative;

}

/* BACKGROUND BLUR */

.circle1{

position:absolute;

width:300px;
height:300px;

background:#c4b5fd;

border-radius:50%;

top:-100px;
left:-100px;

filter:blur(100px);

opacity:0.5;

}

.circle2{

position:absolute;

width:300px;
height:300px;

background:#ddd6fe;

border-radius:50%;

bottom:-100px;
right:-100px;

filter:blur(100px);

opacity:0.5;

}

.card{

position:relative;

width:430px;

padding:45px;

border-radius:30px;

background:
rgba(255,255,255,0.72);

backdrop-filter:blur(18px);

box-shadow:
0 10px 40px
rgba(0,0,0,0.08);

z-index:2;

}

.logo{

font-size:48px;

text-align:center;

margin-bottom:10px;

}

.title{

font-size:38px;

font-weight:700;

text-align:center;

margin-bottom:10px;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

-webkit-background-clip:text;

-webkit-text-fill-color:transparent;

}

.subtitle{

text-align:center;

font-size:14px;

line-height:1.7;

color:#6b7280;

margin-bottom:35px;

}

.input-box{

margin-bottom:18px;

}

.input-box input{

width:100%;

padding:15px;

border-radius:16px;

border:1px solid #ddd;

outline:none;

font-size:15px;

background:white;

transition:0.3s;

}

.input-box input:focus{

border-color:#8b5cf6;

box-shadow:
0 0 0 4px
rgba(139,92,246,0.1);

}

.btn{

width:100%;

padding:15px;

border:none;

border-radius:16px;

font-size:15px;

font-weight:600;

color:white;

cursor:pointer;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

transition:0.3s;

}

.btn:hover{

transform:translateY(-3px);

}

.error{

background:#fee2e2;

color:#991b1b;

padding:14px;

border-radius:14px;

margin-bottom:20px;

font-size:14px;

}

.success{

background:#ecfdf5;

color:#065f46;

padding:14px;

border-radius:14px;

margin-bottom:20px;

font-size:14px;

}

.link{

text-align:center;

margin-top:22px;

font-size:14px;

color:#6b7280;

}

.link a{

text-decoration:none;

font-weight:600;

color:#7c3aed;

}

.home-link{

text-align:center;

margin-top:12px;

}

.home-link a{

text-decoration:none;

font-size:14px;

color:#6366f1;

}

</style>

</head>

<body>

<div class="circle1"></div>
<div class="circle2"></div>

<div class="card">

<div class="logo">
☁
</div>

<div class="title">

Sky Base

</div>

<div class="subtitle">

Create your secure cloud storage account
and access your files anywhere.

</div>

<?php if(isset($error)): ?>

<div class="error">

<?= $error ?>

</div>

<?php endif; ?>

<?php if(isset($success)): ?>

<div class="success">

<?= $success ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="input-box">

<input type="text"

name="username"

placeholder="Masukkan username"

required>

</div>

<div class="input-box">

<input type="password"

name="password"

placeholder="Masukkan password"

required>

</div>

<button class="btn"

name="register">

Buat Akun

</button>

</form>

<div class="link">

Sudah punya akun?

<a href="login.php">

Login

</a>

</div>

<div class="home-link">

<a href="index.php">

← Kembali ke Home

</a>

</div>

</div>

</body>
</html>