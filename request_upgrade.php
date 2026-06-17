<?php

session_start();
include 'config.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$old_role = $_SESSION['role'];

if($old_role == 'guest'){
    $request_role = 'viewer';
}else{
    $request_role = 'user';
}

$check = mysqli_query($conn,
"SELECT * FROM upgrade_requests
WHERE user_id='$user_id'
AND status='pending'");

if(mysqli_num_rows($check) == 0){

mysqli_query($conn,
"INSERT INTO upgrade_requests
(user_id, username, old_role, request_role)
VALUES
('$user_id','$username','$old_role','$request_role')");

}

header("Location: dashboard.php");
exit;

?>