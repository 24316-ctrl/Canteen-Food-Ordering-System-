<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM canteens WHERE id='$id'");

echo "<script>
alert('Canteen Deleted Successfully!');
window.location='view_canteen.php';
</script>";
?>