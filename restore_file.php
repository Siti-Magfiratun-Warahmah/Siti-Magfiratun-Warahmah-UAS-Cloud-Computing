<?php

session_start();

include 'config.php';
include 'activity_helper.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
$conn,
"SELECT * FROM trash_files WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(!$data){
    die('Data trash tidak ditemukan');
}

if(
$_SESSION['role'] != 'admin' &&
$data['user_id'] != $_SESSION['user_id']
){
    die('Akses ditolak');
}

if(!file_exists($data['trash_path'])){
    die('File trash tidak ditemukan');
}

$restoreFolder = "uploads/";

if(!is_dir($restoreFolder)){
    mkdir($restoreFolder,0777,true);
}

rename(
$data['trash_path'],
$data['original_path']
);

mysqli_query(
$conn,
"INSERT INTO files
(
user_id,
filename,
filepath,
size,
is_public,
uploaded_at
)
VALUES
(
'".$data['user_id']."',
'".$data['filename']."',
'".$data['original_path']."',
'".$data['size']."',
'".$data['is_public']."',
NOW()
)"
);

mysqli_query(
$conn,
"DELETE FROM trash_files
WHERE id='".$data['id']."'"
);

addActivity(
$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Restore file '.$data['filename']
);

header("Location: trash.php");

exit;

?>