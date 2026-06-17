<?php

session_start();

include 'config.php';
include 'activity_helper.php';

if(!isset($_SESSION['login'])){

    header("Location:login.php");
    exit;

}

$id = $_GET['id'];

if($_SESSION['role'] == 'admin'){

    $query = mysqli_query(
        $conn,
        "SELECT * FROM files
        WHERE id='$id'"
    );

}elseif($_SESSION['role'] == 'viewer'){

    $query = mysqli_query(
        $conn,
        "SELECT * FROM files
        WHERE id='$id'
        AND is_public='yes'"
    );

}else{

    $userId = $_SESSION['user_id'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM files
        WHERE id='$id'
        AND user_id='$userId'"
    );

}

$file = mysqli_fetch_assoc($query);

if(!$file){

    die('File tidak ditemukan');

}

$path = $file['filepath'];

if(!file_exists($path)){

    die('File tidak ditemukan');

}

/*
|--------------------------------------------------
| Simpan Activity Log
|--------------------------------------------------
*/

addActivity(
    $conn,
    $_SESSION['user_id'],
    $_SESSION['username'],
    'Download file '.$file['filename']
);

/*
|--------------------------------------------------
| Download File
|--------------------------------------------------
*/

header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . basename($path) . "\"");
header("Expires: 0");
header("Cache-Control: must-revalidate");
header("Pragma: public");
header("Content-Length: " . filesize($path));

readfile($path);

exit;

?>