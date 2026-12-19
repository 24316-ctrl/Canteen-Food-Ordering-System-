<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];

if(isset($_POST['save']))
{
    $food_name = trim($_POST['food_name']);
    $category  = $_POST['category'];
    $price     = $_POST['price'];
    $status    = $_POST['status'];
    $image     = "";

    /* Handle image upload */
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0)
    {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $size = $_FILES['image']['size'];

        if(!in_array($ext, $allowed))
        {
            echo "<script>alert('Only JPG, PNG, GIF, WEBP images allowed!');</script>";
        }
        elseif($size > 2097152) /* 2MB */
        {
            echo "<script>alert('Image size should be less than 2MB!');</script>";
        }
        else
        {
            $image = "uploads/" . time() . "_" . rand(1000,9999) . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../".$image);
        }
    }

    if(is_numeric($price) && $price > 0)
    {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_menu(canteen_id, food_name, category, price, image, status)
             VALUES(?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssdss", $admin_canteen, $food_name, $category, $price, $image, $status);

        if(mysqli_stmt_execute($stmt))
        {
            echo "<script>
            alert('Food Item Added Successfully!');
            window.location='view_food.php';
            </script>";
            exit();
        }
        else
        {
            echo "<script>alert('Failed to Add Food Item!');</script>";
        }
    }
    else
    {
        echo "<script>alert('Please enter a valid price!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Food Menu</title>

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

.info{
    text-align:center;
    color:#1a5fb4;
    font-weight:bold;
}

input,select{
    width:100%;
    padding:12px;
    margin:12px 0;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
    font-size:16px;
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

.back{
    text-align:center;
    margin-top:20px;
}

.back a{
    text-decoration:none;
    color:blue;
    font-weight:bold;
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM
</div>

<div class="container">

<h2>Add Food Item</h2>

<p class="info">Canteen: <?php echo htmlspecialchars($_SESSION['admin_canteen']); ?></p>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="food_name"
placeholder="Enter Food Name"
required>

<select name="category" required>

<option value="">Select Category</option>
<option>Breakfast</option>
<option>Morning Break</option>
<option>Lunch - Veg</option>
<option>Lunch - Non Veg</option>
<option>Evening Break</option>
<option>Juice</option>

</select>

<input type="number" step="0.01" min="1"
name="price"
placeholder="Enter Price ()"
required>

<input type="file"
name="image"
accept="image/jpeg,image/png,image/gif,image/webp">

<select name="status">

<option>Available</option>
<option>Sold Out</option>

</select>

<input type="submit"
name="save"
value="Add Food Item">

</form>

<div class="back">
<a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>

</body>
</html>
