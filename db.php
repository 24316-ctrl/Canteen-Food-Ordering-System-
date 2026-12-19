<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "canteen_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try
{
    $conn = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($conn, "utf8");
}
catch (mysqli_sql_exception $e)
{
    die("Database Connection Failed: " . $e->getMessage());
}
?>
