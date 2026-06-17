<?php

session_start();

include 'config.php';
include 'activity_helper.php';

if(isset($_SESSION['user_id'])){

    addActivity(
        $conn,
        $_SESSION['user_id'],
        $_SESSION['username'],
        'Logout dari sistem'
    );

}

session_destroy();

header("Location: login.php");

exit;

?>