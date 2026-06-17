<?php

session_start();

include 'config.php';
include 'backup_helper.php';
include 'activity_helper.php';

if($_SESSION['role'] != 'admin'){

    addDeniedLog(
        $conn,
        $_SESSION['username'],
        'Percobaan akses reject_request.php'
    );

    header("Location: dashboard.php");
    exit;

}

createBackupBeforeUpdate();

$id = $_GET['id'];

$get = mysqli_query(

$conn,

"SELECT * FROM upgrade_requests
WHERE id='$id'"

);

$data = mysqli_fetch_assoc($get);

$user_id = $data['user_id'];

mysqli_query(

$conn,

"UPDATE users
SET notif='Maaf, pengajuan upgrade role kamu ditolak admin.'
WHERE id='$user_id'"

);

mysqli_query(

$conn,

"UPDATE upgrade_requests
SET status='rejected'
WHERE id='$id'"

);

addActivity(

$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Menolak upgrade role user ID '.$user_id

);

echo "

<script>

alert('Pengajuan berhasil ditolak.');

window.location='dashboard.php';

</script>

";

?>
