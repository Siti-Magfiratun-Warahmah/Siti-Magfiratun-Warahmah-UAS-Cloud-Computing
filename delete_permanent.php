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
"SELECT * FROM trash_files
WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(!$data){
    die('Data tidak ditemukan');
}

if(
$_SESSION['role'] != 'admin' &&
$data['user_id'] != $_SESSION['user_id']
){
    die('Akses ditolak');
}

if(file_exists($data['trash_path'])){
    unlink($data['trash_path']);
}

mysqli_query(
$conn,
"DELETE FROM trash_files
WHERE id='".$data['id']."'"
);

mysqli_query(
$conn,
"INSERT INTO trash_actions
(
user_id,
filename,
action_type,
action_time
)
VALUES
(
'".$_SESSION['user_id']."',
'".$data['filename']."',
'permanent_delete',
NOW()
)"
);

addActivity(
$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Delete permanen '.$data['filename']
);

header("Location: trash.php");

exit;

?>
