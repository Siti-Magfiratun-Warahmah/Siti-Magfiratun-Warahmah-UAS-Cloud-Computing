<?php

session_start();

include 'config.php';

if(!isset($_SESSION['login'])){

header("Location:login.php");

exit;

}

if($_SESSION['role'] != 'admin'){

exit('Akses ditolak');

}

$username =
$_POST['username'];

$password =
md5($_POST['password']);

$cek =
mysqli_query(

$conn,

"SELECT * FROM users
WHERE username='$username'"

);

if(mysqli_num_rows($cek) > 0){

$_SESSION['notif'] = [

'type' => 'error',

'message' =>
'Username sudah digunakan'

];

header("Location:dashboard.php");

exit;

}

mysqli_query(

$conn,

"INSERT INTO users(

username,
password,
role,
storage_limit

)

VALUES(

'$username',
'$password',
'viewer',
52428800

)"

);

$_SESSION['notif'] = [

'type' => 'success',

'message' =>
'Viewer berhasil dibuat 👀'

];

header("Location:dashboard.php");

?>