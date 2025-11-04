<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$db = "clinicare";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    
    $conn->set_charset("utf8mb4");
    
} catch (mysqli_sql_exception $e) {
    error_log("Database Connection Error: " . $e->getMessage());

die("ANG TOTOONG ERROR AY: " . $e->getMessage());
}
?>