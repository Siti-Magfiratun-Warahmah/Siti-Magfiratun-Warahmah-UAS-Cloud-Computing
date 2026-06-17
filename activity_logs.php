<?php

session_start();

include 'config.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    die('Akses ditolak');
}

$logs = mysqli_query(
$conn,
"SELECT *
FROM activity_logs
ORDER BY id DESC
LIMIT 200"
);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Activity Logs</title>

<style>

body{
font-family:Poppins,sans-serif;
padding:30px;
background:#f8fafc;
}

.card{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

.btn{
display:inline-block;
padding:10px 18px;
background:#6366f1;
color:white;
border-radius:10px;
text-decoration:none;
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="card">

<a href="dashboard.php" class="btn">
← Dashboard
</a>

<h2>📋 Activity Logs</h2>

<table>

<tr>
<th>User</th>
<th>Aktivitas</th>
<th>IP</th>
<th>Waktu</th>
</tr>

<?php while($log=mysqli_fetch_assoc($logs)): ?>

<tr>

<td>
<?= htmlspecialchars($log['username']) ?>
</td>

<td>
<?= htmlspecialchars($log['activity']) ?>
</td>

<td>
<?= htmlspecialchars($log['ip_address']) ?>
</td>

<td>
<?= $log['activity_time'] ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
