<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/../serverconfig/db.php';
$backup_file = __DIR__ . "/dbBackups/backup_".$dbName."_" . date("Y-m-d_H-i-s") . ".sql";
takeBacup($db,$backup_file,$dbName);
require __DIR__ . '/../serverconfig/dbconnect.php';
$backup_file = __DIR__ . "/dbBackups/backup_".$dbName."_" . date("Y-m-d_H-i-s") . ".sql";
takeBacup($conn,$backup_file,$dbName);
ini_set('error_log', __DIR__ . '/php_errors.log');
function takeBacup($conn,$backup_file,$db_name){
    $handle = fopen($backup_file, "w");
    // Add CREATE DATABASE and USE statement
    fwrite($handle, "CREATE DATABASE IF NOT EXISTS `$db_name`;\n");
    fwrite($handle, "USE `$db_name`;\n\n");
    
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_array()) {
        $table = $row[0];
    
        // Get CREATE TABLE statement
        $createTableRes = $conn->query("SHOW CREATE TABLE `$table`");
        $createTableRow = $createTableRes->fetch_array();
        fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n" . $createTableRow[1] . ";\n\n");
    
        // Get table data
        $rows = $conn->query("SELECT * FROM `$table`");
        while ($data = $rows->fetch_assoc()) {
            $vals = array_map([$conn, 'real_escape_string'], array_values($data));
            $vals = "'" . implode("','", $vals) . "'";
            fwrite($handle, "INSERT INTO `$table` VALUES ($vals);\n");
        }
        fwrite($handle, "\n\n");
    }
    
    fclose($handle);
    // $conn->close();
    
    // echo "Backup created successfully: " . $backup_file."<br>";
}
