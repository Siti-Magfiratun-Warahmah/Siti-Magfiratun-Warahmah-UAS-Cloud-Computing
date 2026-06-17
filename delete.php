<?php

session_start();

include 'config.php';
include 'activity_helper.php';

if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;

}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| CEGAH VIEWER MENGHAPUS FILE
|--------------------------------------------------------------------------
*/

if($_SESSION['role'] == 'viewer'){

    addDeniedLog(
        $conn,
        $_SESSION['username'],
        'Percobaan menghapus file'
    );

    die('Viewer tidak bisa menghapus file');

}

if($_SESSION['role'] == 'admin'){

    $query = mysqli_query(

        $conn,

        "SELECT * FROM files
        WHERE id='$id'"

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

    $_SESSION['notif'] = [

        'type' => 'error',
        'message' => 'File tidak ditemukan'

    ];

    header("Location: dashboard.php");
    exit;

}

$today = date('Y-m-d');

if(!is_dir("trash")){

    mkdir("trash",0777,true);

}

$trashFolder = "trash/".$today;

if(!is_dir($trashFolder)){

    mkdir($trashFolder,0777,true);

}

$oldPath = $file['filepath'];

$newPath = $trashFolder."/".basename($oldPath);

if(file_exists($oldPath)){

    if(rename($oldPath,$newPath)){

        mysqli_query(

            $conn,

            "INSERT INTO trash_files
            (
                original_file_id,
                user_id,
                filename,
                original_path,
                trash_path,
                size,
                is_public,
                deleted_at
            )
            VALUES
            (
                '".$file['id']."',
                '".$file['user_id']."',
                '".$file['filename']."',
                '".$oldPath."',
                '".$newPath."',
                '".$file['size']."',
                '".$file['is_public']."',
                NOW()
            )"

        );

        mysqli_query(

            $conn,

            "DELETE FROM files
            WHERE id='".$file['id']."'"

        );

        addActivity(

            $conn,
            $_SESSION['user_id'],
            $_SESSION['username'],
            'Menghapus file '.$file['filename']

        );

        $_SESSION['notif'] = [

            'type' => 'success',
            'message' => 'File berhasil dipindahkan ke Trash 🗑️'

        ];

    }else{

        $_SESSION['notif'] = [

            'type' => 'error',
            'message' => 'Gagal memindahkan file ke Trash'

        ];

    }

}else{

    $_SESSION['notif'] = [

        'type' => 'error',
        'message' => 'File fisik tidak ditemukan'

    ];

}

header("Location: dashboard.php");

exit;

?>
