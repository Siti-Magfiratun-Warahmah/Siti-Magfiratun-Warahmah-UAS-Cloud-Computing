<?php

session_start();

include 'config.php';

if(!isset($_SESSION['login'])){

header("Location: login.php");

exit;

}

if($_SESSION['role'] != 'user'
&& $_SESSION['role'] != 'admin'){

include 'activity_helper.php';

addDeniedLog(
$conn,
$_SESSION['username'],
'Percobaan upload file oleh viewer'
);

echo "

<script>

alert('Viewer tidak dapat upload file');

window.location='dashboard.php';

</script>

";

exit;

}

$user_id = $_SESSION['user_id'];

$is_public = "no";

if(isset($_POST['is_public'])){

$is_public = "yes";

}

$settingQuery =
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
);

$setting =
mysqli_fetch_assoc($settingQuery);

$allowed_extensions =
explode(
',',
strtolower(
$setting['allowed_extensions']
)
);

$max_upload_size =
$setting['max_upload_size'];

if(isset($_FILES['fileToUpload'])){

$file = $_FILES['fileToUpload'];

$file_name =
time().'_'.$file['name'];

$file_tmp =
$file['tmp_name'];

$file_size =
$file['size'];

$file_ext =
strtolower(
pathinfo(
$file_name,
PATHINFO_EXTENSION
)
);

if(!in_array(
$file_ext,
$allowed_extensions
)){

echo "

<script>

alert(
'Jenis file tidak diperbolehkan admin!'
);

window.location='dashboard.php';

</script>

";

exit;

}

/*
|--------------------------------------------------------------------------
| CEK UKURAN FILE
|--------------------------------------------------------------------------
|
| max_upload_size pada database
| sudah disimpan dalam BYTE
|
*/

if($file_size > ($max_upload_size * 1024 * 1024)){
echo "

<script>

alert(
'Ukuran file melebihi batas maksimal admin!'
);

window.location='dashboard.php';

</script>

";

exit;

}

$upload_folder = "uploads/";

if(!is_dir($upload_folder)){

mkdir($upload_folder);

}

$filepath =
$upload_folder.$file_name;

if(move_uploaded_file(
$file_tmp,
$filepath
)){

mysqli_query(
$conn,
"INSERT INTO files
(
user_id,
filename,
filepath,
size,
is_public,
uploaded_at
)

VALUES
(
'$user_id',
'$file_name',
'$filepath',
'$file_size',
'$is_public',
NOW()
)"
);

include 'activity_helper.php';

addActivity(
$conn,
$_SESSION['user_id'],
$_SESSION['username'],
'Upload file '.$file_name
);

echo "

<script>

alert('File berhasil diupload');

window.location='dashboard.php';

</script>

";

}else{

echo "

<script>

alert('Upload gagal');

window.location='dashboard.php';

</script>

";

}

}else{

echo "

<script>

alert('Tidak ada file');

window.location='dashboard.php';

</script>

";

}

?>
