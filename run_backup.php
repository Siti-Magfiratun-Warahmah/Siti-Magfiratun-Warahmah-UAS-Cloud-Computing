<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    exit('Akses ditolak');
}

include 'backup_helper.php';

runFullBackup('manual');

echo "

<script>

alert('Backup berhasil dibuat');

window.location='dashboard.php';

</script>

";

?>