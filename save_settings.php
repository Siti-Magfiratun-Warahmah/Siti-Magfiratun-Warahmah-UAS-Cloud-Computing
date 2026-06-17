<?php

session_start();

include 'config.php';
include 'backup_helper.php';
include 'activity_helper.php';

createBackupBeforeUpdate();

if($_SESSION['role'] != 'admin'){
exit;
}

$allowed =
$_POST['allowed_extensions'];

$max =
$_POST['max_upload_size']
* 1024 * 1024;

mysqli_query($conn,

"UPDATE settings

SET

allowed_extensions='$allowed',

max_upload_size='$max'

WHERE id='1'"

);

addActivity(

$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Mengubah pengaturan upload sistem'

);

header("Location:dashboard.php");

?>