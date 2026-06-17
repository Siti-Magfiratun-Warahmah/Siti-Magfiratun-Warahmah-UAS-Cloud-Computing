<?php

session_start();

include 'config.php';

if(file_exists('auto_backup.php')){
    include 'auto_backup.php';
}

if(!isset($_SESSION['login'])){

header("Location: login.php");

exit;

}

$role = $_SESSION['role'];

$userId = $_SESSION['user_id'];

$username = $_SESSION['username'];

if($role == 'admin'){

$query =
"SELECT files.*, users.username
FROM files
JOIN users ON files.user_id = users.id
ORDER BY files.id DESC";

}elseif($role == 'viewer'){

    $totalPublicViewer =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM files
WHERE is_public='yes'"
)
)['total'];
    
$query =
"SELECT files.*, users.username
FROM files
JOIN users ON files.user_id = users.id
WHERE is_public='yes'
ORDER BY files.id DESC";

}else{

$query =
"SELECT files.*, users.username
FROM files
JOIN users ON files.user_id = users.id
WHERE user_id='$userId'
ORDER BY files.id DESC";

}

$result = mysqli_query($conn,$query);

function formatSize($size){

if($size >= 1048576){

return round($size/1048576,2).' MB';

}elseif($size >= 1024){

return round($size/1024,2).' KB';

}else{

return $size.' B';

}

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard - Sky Base</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

background:
linear-gradient(
135deg,
#eef2ff,
#faf5ff,
#ffffff
);

padding:40px;

color:#374151;

}

.container{
max-width:1200px;
margin:auto;
}

.card{

background:
rgba(255,255,255,0.8);

backdrop-filter:blur(12px);

padding:30px;

border-radius:28px;

box-shadow:
0 10px 30px rgba(0,0,0,0.05);

margin-bottom:30px;

}

.title{

font-size:42px;
font-weight:700;

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

.subtitle{

margin-top:10px;
font-size:17px;

}

.role{

display:inline-block;

margin-top:18px;

padding:10px 18px;

background:#ede9fe;

color:#6d28d9;

border-radius:14px;

font-size:13px;
font-weight:600;

}

.logout{

display:inline-block;

margin-top:25px;

color:#ef4444;

text-decoration:none;

font-weight:600;

}

.upload-wrapper{

display:flex;

justify-content:center;

align-items:center;

flex-direction:column;

}

.upload-box{

border:2px dashed #c4b5fd;

padding:40px;

border-radius:24px;

text-align:center;

cursor:pointer;

transition:0.3s;

background:#faf5ff;

width:100%;

max-width:500px;

display:flex;

justify-content:center;

align-items:center;

flex-direction:column;

min-height:200px;

font-size:22px;

font-weight:500;

}

.upload-box:hover{

background:#f5f3ff;

transform:translateY(-3px);

}

input[type=file]{
display:none;
}

.checkbox{

margin-top:20px;

font-size:16px;

}

.btn{

background:
linear-gradient(
135deg,
#6366f1,
#8b5cf6
);

border:none;

padding:15px 30px;

border-radius:16px;

color:white;

cursor:pointer;

font-weight:600;

transition:0.3s;

margin-top:20px;

}

.btn:hover{

transform:translateY(-3px);

}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

th,td{

padding:18px;

border-bottom:1px solid #eee;

text-align:left;

}

.view{
color:#059669;
text-decoration:none;
margin-right:10px;
font-weight:600;
}

.download{
color:#2563eb;
text-decoration:none;
margin-right:10px;
font-weight:600;
}

.delete{
color:#ef4444;
text-decoration:none;
font-weight:600;
}

.approve{
color:#16a34a;
text-decoration:none;
margin-right:10px;
font-weight:600;
}

.reject{
color:#dc2626;
text-decoration:none;
font-weight:600;
}

.stats{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:20px;

margin-top:25px;

}

.stat-box{

padding:25px;

border-radius:22px;

}

.stat-box h3{

font-size:17px;

margin-bottom:10px;

}

.stat-box h1{

font-size:34px;

}

.input-admin{

width:100%;
padding:15px;
border-radius:16px;
border:1px solid #ddd;
margin-bottom:20px;
outline:none;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="title">

☁ Sky Base

</div>

<div class="subtitle">

Anda login sebagai
<b><?= strtoupper($role) ?></b>

</div>

<div class="role">

<?= strtoupper($role) ?>

</div>

<br>

<a href="logout.php" class="logout">

Logout

</a>

<?php if($role == 'viewer'): ?>

<p style="
margin-top:18px;
color:#6b7280;
">

Mode Viewer:
Hanya dapat melihat dan mendownload file public.

</p>

<?php endif; ?>

<?php if($role == 'user'): ?>

<p style="
margin-top:18px;
color:#6b7280;
">

Mode User:
Dapat upload, download,
melihat dan menghapus file sendiri.

</p>

<?php endif; ?>

</div>

<?php if($role == 'admin'): ?>

<?php

$totalFiles =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM files"
)
)['total'];

$totalUsers =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM users WHERE role='user'"
)
)['total'];

$totalViewer =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM users WHERE role='viewer'"
)
)['total'];

$totalPublic =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM files WHERE is_public='yes'"
)
)['total'];

$totalPrivate =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM files WHERE is_public='no'"
)
)['total'];

$totalStorage =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(size) as total FROM files"
)
)['total'];

$totalStorageMB =
round($totalStorage / 1048576,2);
    $backupCount =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) as total FROM backup_logs"
)
)['total'];

$lastBackup =
mysqli_query(
$conn,
"SELECT * FROM backup_logs
ORDER BY id DESC
LIMIT 1"
);

$lastBackupData =
mysqli_fetch_assoc($lastBackup);

?>

<div class="card">

<h2 style="
margin-bottom:30px;
font-size:30px;
">

📊 Statistik Sky Base

</h2>

<div class="stats">

<div class="stat-box"
style="background:#eef2ff;">

<h3>Total File</h3>

<h1>

<?= $totalFiles ?>

</h1>

</div>

<div class="stat-box"
style="background:#faf5ff;">

<h3>Total User</h3>

<h1>

<?= $totalUsers ?>

</h1>

</div>

<div class="stat-box"
style="background:#f5f3ff;">

<h3>Total Viewer</h3>

<h1>

<?= $totalViewer ?>

</h1>

</div>

<div class="stat-box"
style="background:#ede9fe;">

<h3>Storage Digunakan</h3>

<h1>

<?= $totalStorageMB ?> MB

</h1>

</div>

<div class="stat-box"
style="background:#ecfeff;">

<h3>File Public</h3>

<h1>

<?= $totalPublic ?>

</h1>

</div>

<div class="stat-box"
style="background:#fef2f2;">

<h3>File Private</h3>

<h1>

<?= $totalPrivate ?>

</h1>

</div>

</div>

</div>

<div class="card">

<h2 style="
margin-bottom:30px;
font-size:30px;
">

💾 Sistem Backup

</h2>

<div class="stats">

<div class="stat-box"
style="background:#ecfeff;">

<h3>Total Backup</h3>

<h1>

<?= $backupCount ?>

</h1>

</div>

<div class="stat-box"
style="background:#f0fdf4;">

<h3>Backup Terakhir</h3>

<h1 style="font-size:18px;">

<?php

if($lastBackupData){

echo date(
'd M Y H:i',
strtotime(
$lastBackupData['backup_date']
)
);

}else{

echo 'Belum Ada';

}

?>

</h1>

</div>

</div>

<a href="run_backup.php">

<button class="btn">

💾 Buat Backup Sekarang

</button>

</a>
    
    <a href="backup_history.php">

<button class="btn">

📦 Riwayat Backup

</button>

</a>

</div>

<div class="card">

<h2 style="
margin-bottom:30px;
font-size:30px;
">

⚙ Pengaturan Upload

</h2>

<?php

$settingQuery =
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
);

$setting =
mysqli_fetch_assoc($settingQuery);

if(isset($_POST['save_setting'])){

$allowed =
$_POST['allowed_extensions'];

$max =
$_POST['max_upload_size'];

mysqli_query(
$conn,
"UPDATE settings
SET allowed_extensions='$allowed',
max_upload_size='$max'"
);

echo "

<script>

alert('Pengaturan berhasil disimpan');

window.location='dashboard.php';

</script>

";

}

?>

<form method="POST">

<input type="text"

name="allowed_extensions"

value="<?= $setting['allowed_extensions'] ?>"

placeholder="pdf,docx,png,jpg"

class="input-admin">

<input type="number"

name="max_upload_size"

value="<?= $setting['max_upload_size'] ?>"

placeholder="Ukuran maksimal upload (MB)"

class="input-admin">

<button class="btn"

name="save_setting">

Simpan Pengaturan

</button>

</form>

</div>

<div class="card">

<h2 style="
margin-bottom:30px;
font-size:30px;
">

🔄 Kelola Role User

</h2>

<table>

<tr>

<th>Username</th>
<th>Role Sekarang</th>
<th>Naikkan</th>
<th>Turunkan</th>

</tr>

<?php

$userRole =
mysqli_query(
$conn,
"SELECT * FROM users
WHERE role!='admin'"
);

while($u =
mysqli_fetch_assoc($userRole)):

?>

<tr>

<td>

<?= $u['username'] ?>

</td>

<td>

<?= strtoupper($u['role']) ?>

</td>

<td>

<?php if($u['role']=='viewer'): ?>

<a class="approve"

href="approve_request.php?direct=1&id=<?= $u['id'] ?>&role=user">

⬆ Jadikan User

</a>

<?php elseif($u['role']=='guest'): ?>

<a class="approve"

href="approve_request.php?direct=1&id=<?= $u['id'] ?>&role=viewer">

⬆ Jadikan Viewer

</a>

<?php else: ?>

-

<?php endif; ?>

</td>

<td>

<?php if($u['role']=='user'): ?>

<a class="reject"

href="downgrade_role.php?id=<?= $u['id'] ?>&role=viewer">

⬇ Jadikan Viewer

</a>

<?php elseif($u['role']=='viewer'): ?>

<a class="reject"

href="downgrade_role.php?id=<?= $u['id'] ?>&role=guest">

⬇ Jadikan Guest

</a>

<?php else: ?>

-

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<div class="card">

<h2 style="
margin-bottom:30px;
font-size:30px;
">

📩 Permintaan Upgrade Role

</h2>

<table>

<tr>

<th>User</th>
<th>Dari</th>
<th>Menjadi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$req =
mysqli_query(
$conn,
"SELECT * FROM upgrade_requests
ORDER BY id DESC"
);

while($r =
mysqli_fetch_assoc($req)):

?>

<tr>

<td>

<?= $r['username'] ?>

</td>

<td>

<?= $r['old_role'] ?>

</td>

<td>

<?= $r['request_role'] ?>

</td>

<td>

<?= strtoupper($r['status']) ?>

</td>

<td>

<?php if($r['status']=='pending'): ?>

<a class="approve"

href="approve_request.php?id=<?= $r['id'] ?>">

✅ Approve

</a>

<a class="reject"

href="reject_request.php?id=<?= $r['id'] ?>">

❌ Reject

</a>

<?php else: ?>

-

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

<?php endif; ?>

<?php if($role == 'viewer'): ?>

<div class="card">

<h2 style="
margin-bottom:20px;
font-size:28px;
">

🚀 Upgrade Role

</h2>

<p style="
margin-bottom:20px;
line-height:1.8;
color:#6b7280;
">

Ajukan upgrade menjadi USER
agar bisa upload dan menghapus file sendiri.

</p>

<a href="request_upgrade.php">

<button class="btn">

Ajukan Menjadi User

</button>

</a>

</div>

<?php endif; ?>

<?php if($role == 'user'): ?>

<div class="card">

<form method="POST"

action="upload.php"

enctype="multipart/form-data">

<div class="upload-wrapper">

<label class="upload-box">

<div id="fileText">

📂 Klik untuk upload file

</div>

<input type="file"

name="fileToUpload"

id="fileInput"

required>

</label>

<div class="checkbox">

<input type="checkbox"

name="is_public"

value="yes">

Izinkan viewer melihat file ini

</div>

<button class="btn">

Upload File

</button>

</div>

</form>

</div>

<?php endif; ?>
    <?php if($role == 'user'): ?>

<?php

$totalTrash =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM trash_files
WHERE user_id='$userId'"
)
)['total'];

?>

<div class="card">

<h2 style="margin-bottom:25px;">
🗑 Tempat Sampah Saya
</h2>

<div class="stats">

<div class="stat-box"
style="background:#fef3c7;">

<h3>Total File Trash</h3>

<h1>

<?= $totalTrash ?>

</h1>

</div>

</div>

<a href="trash.php">

<button class="btn">

🗑 Buka Trash

</button>

</a>

</div>

<?php endif; ?>

<?php

$totalTrash =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM trash_files
WHERE user_id='$userId'"
)
)['total'];

?>

<h1>


</div>

    <?php if($role == 'admin'): ?>

<div class="card">

<h2 style="margin-bottom:30px;font-size:30px;">
🛡 Monitoring Sistem
</h2>
    <div class="card">

<h2 style="
margin-bottom:25px;
font-size:28px;
">
📋 Aktivitas Terbaru
</h2>

<table>

<tr>
<th>User</th>
<th>Aktivitas</th>
<th>Waktu</th>
</tr>

<?php

$latestLogs =
mysqli_query(
$conn,
"SELECT *
FROM activity_logs
ORDER BY id DESC
LIMIT 10"
);

while($log =
mysqli_fetch_assoc($latestLogs)):

?>

<tr>

<td>
<?= htmlspecialchars($log['username']) ?>
</td>

<td>
<?= htmlspecialchars($log['activity']) ?>
</td>

<td>
<?= $log['activity_time'] ?>
</td>

</tr>

<?php endwhile; ?>

</table>

<br>

<a href="activity_logs.php">

<button class="btn">

📋 Lihat Semua Log

</button>

</a>

</div>

<div class="stats">

<div class="stat-box" style="background:#fff7ed;">
<h3>Trash File</h3>
<h1>

<?php
echo mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total FROM trash_files"
)
)['total'];
?>

</h1>
</div>

<div class="stat-box" style="background:#f0fdf4;">
<h3>Aktivitas Hari Ini</h3>
<h1>

<?php
echo mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM activity_logs
WHERE DATE(activity_time)=CURDATE()"
)
)['total'];
?>

</h1>
</div>

<div class="stat-box" style="background:#eef2ff;">
<h3>Backup Mirror</h3>
<h1>

<?php
echo is_dir('backup_mirror')
? count(scandir('backup_mirror'))-2
: 0;
?>

</h1>
</div>

<div class="stat-box" style="background:#faf5ff;">
<h3>Total Sampah User</h3>
<h1>

<?php
echo mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total FROM trash_files"
)
)['total'];
?>

</h1>
</div>

</div>

<br>

<a href="trash.php">
<button class="btn">
🗑 Kelola Trash
</button>
</a>

<a href="activity_logs.php">
<button class="btn">
📋 Activity Log
</button>
</a>

</div>

<?php endif; ?>
    
<div class="card">

<h2 style="margin-bottom:25px;">

📁 File Manager

</h2>

<table>

<tr>

<?php if($role == 'admin'
|| $role == 'viewer'): ?>

<th>User</th>

<?php endif; ?>

<th>Nama File</th>
<th>Ukuran</th>
<th>Tanggal</th>
<th>Aksi</th>

</tr>

<?php while($f = mysqli_fetch_assoc($result)): ?>

<tr>

<?php if($role == 'admin'
|| $role == 'viewer'): ?>

<td>

<?= $f['username'] ?>

</td>

<?php endif; ?>

<td>

<?= htmlspecialchars($f['filename']) ?>

</td>

<td>

<?= formatSize($f['size']) ?>

</td>

<td>

<?= date(
'd M Y H:i',
strtotime($f['uploaded_at'])
) ?>

</td>

<td>

<a class="view"

href="<?= $f['filepath'] ?>"

target="_blank">

👁 Lihat

</a>

<a class="download"

href="download.php?id=<?= $f['id'] ?>">

⬇ Download

</a>

<?php if($role == 'admin'
|| $role == 'user'): ?>

<a class="delete"

href="delete.php?id=<?= $f['id'] ?>"

onclick="return confirm('Yakin hapus file?')">

🗑 Hapus

</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<script>

const fileInput =
document.getElementById('fileInput');

const fileText =
document.getElementById('fileText');

if(fileInput){

fileInput.addEventListener('change', function(){

if(this.files.length > 0){

fileText.innerHTML =
'📄 ' + this.files[0].name;

}

});

}

</script>

</body>
</html>