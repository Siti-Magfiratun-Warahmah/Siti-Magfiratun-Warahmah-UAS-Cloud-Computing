<?php

session_start();

include 'config.php';
include 'backup_helper.php';
include 'activity_helper.php';

/*
|--------------------------------------------------------------------------
| CEK HAK AKSES ADMIN
|--------------------------------------------------------------------------
*/

if($_SESSION['role'] != 'admin'){

    addDeniedLog(
        $conn,
        $_SESSION['username'],
        'Percobaan akses approve_request.php'
    );

    header("Location: dashboard.php");

    exit;

}

/*
|--------------------------------------------------------------------------
| BACKUP SEBELUM PERUBAHAN DATA
|--------------------------------------------------------------------------
*/

createBackupBeforeUpdate();

$id = $_GET['id'];

$get = mysqli_query(

$conn,

"SELECT * FROM upgrade_requests
WHERE id='$id'"

);

$data = mysqli_fetch_assoc($get);

$user_id = $data['user_id'];

$new_role = $data['request_role'];

/*
|--------------------------------------------------------------------------
| UPDATE ROLE USER
|--------------------------------------------------------------------------
*/

mysqli_query(

$conn,

"UPDATE users
SET role='$new_role',
notif='Selamat! Pengajuan upgrade role kamu diterima admin.'
WHERE id='$user_id'"

);

/*
|--------------------------------------------------------------------------
| UPDATE STATUS PERMINTAAN
|--------------------------------------------------------------------------
*/

mysqli_query(

$conn,

"UPDATE upgrade_requests
SET status='approved'
WHERE id='$id'"

);

/*
|--------------------------------------------------------------------------
| LOG AKTIVITAS ADMIN
|--------------------------------------------------------------------------
*/

addActivity(

$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Approve upgrade role user ID '.$user_id.' menjadi '.$new_role

);

echo "

<script>

alert('Pengajuan berhasil diterima.');

window.location='dashboard.php';

</script>

";

?>
