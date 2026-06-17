<?php

session_start();

include 'config.php';
include 'backup_helper.php';
include 'activity_helper.php';

if($_SESSION['role'] != 'admin'){

    addDeniedLog(
        $conn,
        $_SESSION['username'],
        'Percobaan akses downgrade_role.php'
    );

    header("Location: dashboard.php");

    exit;

}

createBackupBeforeUpdate();

$id = $_GET['id'];

$role = $_GET['role'];

mysqli_query(
$conn,
"UPDATE users
SET role='$role'
WHERE id='$id'"
);

addActivity(

$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Downgrade role user ID '.$id.' menjadi '.$role

);

header("Location: dashboard.php");

?>
