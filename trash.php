<?php

session_start();

include 'config.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role']=='admin'){

$query = mysqli_query(
$conn,
"SELECT *
FROM trash_files
ORDER BY deleted_at DESC"
);

}else{

$userId = $_SESSION['user_id'];

$query = mysqli_query(
$conn,
"SELECT *
FROM trash_files
WHERE user_id='$userId'
ORDER BY deleted_at DESC"
);

}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Trash Center</title>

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

.restore{
color:#16a34a;
text-decoration:none;
font-weight:600;
margin-right:15px;
}

.delete{
color:#dc2626;
text-decoration:none;
font-weight:600;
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

<h2>🗑 Trash Center</h2>

<table>

<tr>

<?php if($_SESSION['role']=='admin'): ?>
<th>User ID</th>
<?php endif; ?>

<th>Nama File</th>
<th>Dihapus Pada</th>
<th>Aksi</th>

</tr>

<?php while($trash=mysqli_fetch_assoc($query)): ?>

<tr>

<?php if($_SESSION['role']=='admin'): ?>
<td><?= $trash['user_id'] ?></td>
<?php endif; ?>

<td>
<?= htmlspecialchars($trash['filename']) ?>
</td>

<td>
<?= $trash['deleted_at'] ?>
</td>

<td>

<a class="restore"
href="restore_file.php?id=<?= $trash['id'] ?>">
♻ Restore
</a>

<a class="delete"
onclick="return confirm('Hapus permanen file ini?')"
href="delete_permanent.php?id=<?= $trash['id'] ?>">
❌ Hapus Permanen
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>