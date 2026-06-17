<?php

function addActivity($conn,$userId,$username,$activity)
{
    $ip = $_SERVER['REMOTE_ADDR'];

    $time =
    date('Y-m-d H:i:s');

    mysqli_query(
        $conn,
        "INSERT INTO activity_logs
        (
            user_id,
            username,
            activity,
            activity_time,
            ip_address
        )
        VALUES
        (
            '$userId',
            '$username',
            '$activity',
            '$time',
            '$ip'
        )"
    );
}

/*
|--------------------------------------------------------------------------
| LOG AKSES DITOLAK
|--------------------------------------------------------------------------
*/

function addDeniedLog($conn,$username,$activity)
{
    $ip = $_SERVER['REMOTE_ADDR'];

    $time =
    date('Y-m-d H:i:s');

    mysqli_query(
        $conn,
        "INSERT INTO activity_logs
        (
            user_id,
            username,
            activity,
            activity_time,
            ip_address
        )
        VALUES
        (
            '0',
            '$username',
            '[DITOLAK] $activity',
            '$time',
            '$ip'
        )"
    );
}

?>