<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

$admin_canteen = $_SESSION['admin_canteen'];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM food_menu WHERE canteen_id=? ORDER BY FIELD(category, 'Breakfast', 'Morning Break', 'Lunch - Veg', 'Lunch - Non Veg', 'Evening Break', 'Juice'), food_name");
mysqli_stmt_bind_param($stmt, "s", $admin_canteen);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$food_count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Food Menu</title>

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
    width:95%;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:green;
}

table{
    width:100%;
    border-collapse:collapse;
}

table,th,td{
    border:1px solid #ccc;
}

th{
    background:green;
    color:white;
    padding:12px;
}

td{
    text-align:center;
    padding:10px;
}

.food-thumb{
    width:55px;
    height:55px;
    object-fit:cover;
    border-radius:8px;
    box-shadow:0 3px 8px rgba(0,0,0,0.15);
}

.available{
    color:green;
    font-weight:bold;
}

.soldout{
    color:red;
    font-weight:bold;
}

.edit{
    background:orange;
    color:white;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:red;
    color:white;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

.no-data{
    text-align:center;
    padding:30px;
    color:gray;
    font-size:18px;
}

.back{
    margin-top:20px;
    text-align:center;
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

<h2>Food Menu  <?php echo htmlspecialchars($admin_canteen); ?></h2>

<?php if($food_count == 0) { ?>

<p class="no-data">No food items added yet. <a href="add_food.php">Add Food Item</a></p>

<?php } else { ?>

<div class="table-wrap"><table>

<tr>
<th>ID</th>
<th>Image</th>
<th>Food Name</th>
<th>Category</th>
<th>Price</th>
<th>Status</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php if(!empty($row['image'])) { ?>
<img class="food-thumb" src="../<?php echo htmlspecialchars($row['image']); ?>" alt="Food Image">
<?php } ?>
</td>

<td><?php echo htmlspecialchars($row['food_name']); ?></td>

<td><?php echo htmlspecialchars($row['category']); ?></td>

<td>&#8377;<?php echo number_format($row['price'], 2); ?></td>

<td class="<?php echo ($row['status']=='Available') ? 'available' : 'soldout'; ?>">
<?php echo $row['status']; ?>
</td>

<td>
<a class="edit" href="edit_food.php?id=<?php echo $row['id']; ?>">Edit</a>
</td>

<td>
<a class="delete"
href="delete_food.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this food item?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table></div>

<?php } ?>

<div class="back">
<a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>

</body>
</html>
