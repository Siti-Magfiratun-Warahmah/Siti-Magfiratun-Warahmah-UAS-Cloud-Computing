<?php

include 'config.php';

/*
|--------------------------------------------------------------------------
| MEMBUAT FOLDER BACKUP HARIAN
|--------------------------------------------------------------------------
*/

function getBackupFolder()
{
    $date = date('Y-m-d');

    $folder = __DIR__ . "/backup/$date";

    if (!is_dir(__DIR__ . "/backup")) {
        mkdir(__DIR__ . "/backup", 0777, true);
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    return $folder;
}

/*
|--------------------------------------------------------------------------
| MEMBUAT FOLDER BACKUP MIRROR
|--------------------------------------------------------------------------
*/

function getMirrorFolder()
{
    $date = date('Y-m-d');

    $folder = __DIR__ . "/backup_mirror/$date";

    if (!is_dir(__DIR__ . "/backup_mirror")) {
        mkdir(__DIR__ . "/backup_mirror", 0777, true);
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    return $folder;
}

/*
|--------------------------------------------------------------------------
| ZIP DIRECTORY
|--------------------------------------------------------------------------
*/

function zipDirectory($source, $destination)
{
    if (!extension_loaded('zip')) {
        return false;
    }

    if (!file_exists($source)) {
        return false;
    }

    $zip = new ZipArchive();

    if (!$zip->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
        return false;
    }

    $source = realpath($source);

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $source,
            RecursiveDirectoryIterator::SKIP_DOTS
        ),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($files as $file) {

        $file = realpath($file);

        if (is_dir($file)) {

            $zip->addEmptyDir(
                str_replace(
                    $source . DIRECTORY_SEPARATOR,
                    '',
                    $file
                )
            );

        } else {

            $zip->addFile(
                $file,
                str_replace(
                    $source . DIRECTORY_SEPARATOR,
                    '',
                    $file
                )
            );
        }
    }

    $zip->close();

    return true;
}

/*
|--------------------------------------------------------------------------
| BACKUP SOURCE CODE
|--------------------------------------------------------------------------
*/

function backupSourceCode()
{
    $backupFolder = getBackupFolder();

    $zipFile =
        $backupFolder .
        "/source_code.zip";

    $zip = new ZipArchive();

    if (
        !$zip->open(
            $zipFile,
            ZipArchive::CREATE |
            ZipArchive::OVERWRITE
        )
    ) {
        return false;
    }

    $rootPath = realpath(__DIR__);

    $exclude = [
        realpath(__DIR__ . '/backup'),
        realpath(__DIR__ . '/backup_mirror')
    ];

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $rootPath,
            RecursiveDirectoryIterator::SKIP_DOTS
        ),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($files as $file) {

        $filePath = $file->getRealPath();

        $skip = false;

        foreach ($exclude as $excluded) {

            if (
                $excluded &&
                strpos($filePath, $excluded) === 0
            ) {
                $skip = true;
                break;
            }

        }

        if ($skip) {
            continue;
        }

        $relativePath =
            substr(
                $filePath,
                strlen($rootPath) + 1
            );

        if ($file->isDir()) {

            $zip->addEmptyDir(
                $relativePath
            );

        } else {

            $zip->addFile(
                $filePath,
                $relativePath
            );

        }
    }

    $zip->close();

    copy(
        $zipFile,
        getMirrorFolder() .
        "/source_code.zip"
    );

    return $zipFile;
}

function backupUploads()
{
    $source = __DIR__ . "/uploads";

    if (!is_dir($source)) {
        mkdir($source, 0777, true);
    }

    $zipFile =
        getBackupFolder() .
        "/uploads.zip";

    zipDirectory(
        $source,
        $zipFile
    );

    copy(
        $zipFile,
        getMirrorFolder() .
        "/uploads.zip"
    );

    return $zipFile;
}

/*
|--------------------------------------------------------------------------
| BACKUP TRASH
|--------------------------------------------------------------------------
*/

function backupTrash()
{
    $source = __DIR__ . "/trash";

    if (!is_dir($source)) {
        mkdir($source, 0777, true);
    }

    $zipFile =
        getBackupFolder() .
        "/trash.zip";

    zipDirectory(
        $source,
        $zipFile
    );

    copy(
        $zipFile,
        getMirrorFolder() .
        "/trash.zip"
    );

    return $zipFile;
}

/*
|--------------------------------------------------------------------------
| BACKUP DATABASE
|--------------------------------------------------------------------------
*/

function backupDatabase()
{
    global $conn;

    $file =
        getBackupFolder() .
        "/database_cloud_storage_" .
        date('Y-m-d') .
        ".sql";

    $tables = [];

    $result =
        mysqli_query(
            $conn,
            "SHOW TABLES"
        );

    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    $output = "";

    foreach ($tables as $table) {

        $create =
            mysqli_fetch_row(
                mysqli_query(
                    $conn,
                    "SHOW CREATE TABLE `$table`"
                )
            );

        $output .= "\n\n";
        $output .= $create[1] . ";";
        $output .= "\n\n";

        $rows =
            mysqli_query(
                $conn,
                "SELECT * FROM `$table`"
            );

        while ($data =
            mysqli_fetch_assoc($rows)) {

            $columns =
                array_keys($data);

            $values =
                array_map(
                    function ($value) use ($conn) {

                        if ($value === null) {
                            return "NULL";
                        }

                        return "'" .
                            mysqli_real_escape_string(
                                $conn,
                                $value
                            ) .
                            "'";
                    },
                    array_values($data)
                );

            $output .=
                "INSERT INTO `$table` (`" .
                implode("`,`", $columns) .
                "`) VALUES (" .
                implode(",", $values) .
                ");\n";
        }
    }

    file_put_contents(
        $file,
        $output
    );

    copy(
        $file,
        getMirrorFolder() .
        "/" .
        basename($file)
    );

    return $file;
}
/*
|--------------------------------------------------------------------------
| BACKUP FILE KONFIGURASI
|--------------------------------------------------------------------------
*/

function backupConfig()
{
    $source =
    __DIR__ . "/config.php";

    $dest =
    getBackupFolder()
    . "/config.php";

    copy(
        $source,
        $dest
    );

    copy(
        $dest,
        getMirrorFolder()
        . "/config.php"
    );

    return $dest;
}
/*
|--------------------------------------------------------------------------
| SIMPAN LOG BACKUP
|--------------------------------------------------------------------------
*/

function saveBackupLog(
    $source,
    $uploads,
    $database,
    $type = 'manual'
)
{
    global $conn;

    $folder =
        getBackupFolder();
$backupDate = date('Y-m-d H:i:s');

mysqli_query(
    $conn,
    "INSERT INTO backup_logs
    (
        backup_date,
        backup_folder,
        source_code_file,
        uploads_file,
        database_file,
        backup_type
    )
    VALUES
    (
        '$backupDate',
        '$folder',
        '$source',
        '$uploads',
        '$database',
        '$type'
    )"
);
}

/*
|--------------------------------------------------------------------------
| JALANKAN FULL BACKUP
|--------------------------------------------------------------------------
*/

function runFullBackup(
    $type = 'manual'
)
{
    $source =
        backupSourceCode();

    $uploads =
        backupUploads();

    backupTrash();

    backupConfig();

    $database =
        backupDatabase();

    saveBackupLog(
        $source,
        $uploads,
        $database,
        $type
    );
}

/*
|--------------------------------------------------------------------------
| CEK BACKUP HARI INI
|--------------------------------------------------------------------------
*/

function backupTodayExists()
{
    global $conn;

    $today =
        date('Y-m-d');

    $check =
        mysqli_query(
            $conn,
            "SELECT id
             FROM backup_logs
             WHERE DATE(backup_date)='$today'
             LIMIT 1"
        );

    return mysqli_num_rows($check) > 0;
}

/*
|--------------------------------------------------------------------------
| BACKUP OTOMATIS HARIAN
|--------------------------------------------------------------------------
*/

function runDailyBackup()
{
    if (!backupTodayExists()) {

        runFullBackup(
            'daily_auto'
        );

        return true;
    }

    return false;
}

/*
|--------------------------------------------------------------------------
| BACKUP SEBELUM UPDATE
|--------------------------------------------------------------------------
*/

function createBackupBeforeUpdate()
{
    runFullBackup(
        'before_update'
    );
}