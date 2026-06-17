<?php

session_start();
include 'config.php';

if($_SESSION['role'] != 'admin'){
    die('Akses ditolak');
}

$data = mysqli_query(
$conn,
"SELECT *
FROM backup_logs
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Backup</title>
<style>

body{
font-family:Poppins;
padding:30px;
background:#f8fafc;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:15px;
border-bottom:1px solid #eee;
}

</style>
</head>

<body>

<h2>📦 Riwayat Backup</h2>

<table>

<tr>
<th>ID</th>
<th>Tanggal</th>
<th>Lokasi</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)): ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['backup_date'] ?></td>

<td><?= $row['backup_folder'] ?></td>

</tr>

<?php endwhile; ?>

</table>

</body>
</html>