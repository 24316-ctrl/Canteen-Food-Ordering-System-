<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* Fetch image before delete (to remove the file) */
$stmt = mysqli_prepare($conn, "SELECT image FROM food_menu WHERE id=? AND canteen_id=?");
mysqli_stmt_bind_param($stmt, "is", $id, $admin_canteen);
mysqli_stmt_execute($stmt);
$res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if($res && !empty($res['image']))
{
    $file = "../".$res['image'];
    if(file_exists($file)){ @unlink($file); }
}

/* Delete only if the food belongs to this admin's canteen */
$stmt = mysqli_prepare($conn, "DELETE FROM food_menu WHERE id=? AND canteen_id=?");
mysqli_stmt_bind_param($stmt, "is", $id, $admin_canteen);
mysqli_stmt_execute($stmt);

echo "<script>
alert('Food Item Deleted Successfully!');
window.location='view_food.php';
</script>";
?>