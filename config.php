<?php
date_default_timezone_set('Asia/Jakarta');
$conn = mysqli_connect(

"sql107.infinityfree.com",

"if0_41965136",

"rahmahnih33",

"if0_41965136_sky_base"

);

if(!$conn){

die("Koneksi gagal: "
. mysqli_connect_error());

}

?>