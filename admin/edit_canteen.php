<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM canteens WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $canteen_id = $_POST['canteen_id'];
    $canteen_name = $_POST['canteen_name'];
    $location = $_POST['location'];

    mysqli_query($conn,"UPDATE canteens
    SET
    canteen_id='$canteen_id',
    canteen_name='$canteen_name',
    location='$location'
    WHERE id='$id'");

    echo "<script>
    alert('Canteen Updated Successfully!');
    window.location='view_canteen.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Canteen</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f2f2f2;
}

.header{
    background:green;
    color:white;
    text-align:center;
    padding:20px;
    font-size:30px;
    font-weight:bold;
}

.container{
    width:450px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

input[type=submit]{
    background:green;
    color:white;
    border:none;
    cursor:pointer;
    font-size:18px;
}

input[type=submit]:hover{
    background:darkgreen;
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM
</div>

<div class="container">

<h2>Edit Canteen</h2>

<form method="POST">

<input type="text"
name="canteen_id"
value="<?php echo $row['canteen_id']; ?>"
required>

<input type="text"
name="canteen_name"
value="<?php echo $row['canteen_name']; ?>"
required>

<input type="text"
name="location"
value="<?php echo $row['location']; ?>"
required>

<input type="submit"
name="update"
value="Update Canteen">

</form>

</div>

</body>
</html>