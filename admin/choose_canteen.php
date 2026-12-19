<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM canteens");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choose Canteen</title>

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
    width:500px;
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

select{
    width:100%;
    padding:12px;
    margin:20px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:16px;
}

input[type=submit]{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    font-size:18px;
    cursor:pointer;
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

<h2>Choose Your Canteen</h2>

<form action="food_menu.php" method="GET">

<select name="canteen_id" required>

<option value="">Select Canteen</option>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['canteen_id']; ?>">
<?php echo $row['canteen_name']; ?> (<?php echo $row['location']; ?>)
</option>

<?php
}
?>

</select>

<input type="submit" value="Continue">

</form>

</div>

</body>
</html>