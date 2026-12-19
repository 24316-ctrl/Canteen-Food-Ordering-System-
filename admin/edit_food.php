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

/* Fetch food item - only if it belongs to this admin's canteen */
$stmt = mysqli_prepare($conn, "SELECT * FROM food_menu WHERE id=? AND canteen_id=?");
mysqli_stmt_bind_param($stmt, "is", $id, $admin_canteen);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$row)
{
    echo "<script>
    alert('Food item not found in your canteen!');
    window.location='view_food.php';
    </script>";
    exit();
}

if(isset($_POST['update']))
{
    $food_name = trim($_POST['food_name']);
    $category  = $_POST['category'];
    $price     = $_POST['price'];
    $status    = $_POST['status'];
    $image     = $row['image'];

    /* Handle new image upload */
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0)
    {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $size = $_FILES['image']['size'];

        if(!in_array($ext, $allowed))
        {
            echo "<script>alert('Only JPG, PNG, GIF, WEBP images allowed!');</script>";
        }
        elseif($size > 2097152)
        {
            echo "<script>alert('Image size should be less than 2MB!');</script>";
        }
        else
        {
            /* Remove old image file */
            if(!empty($row['image']))
            {
                $old_file = "../".$row['image'];
                if(file_exists($old_file)){ @unlink($old_file); }
            }
            $image = "uploads/" . time() . "_" . rand(1000,9999) . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../".$image);
        }
    }

    if(is_numeric($price) && $price > 0)
    {
        $stmt = mysqli_prepare($conn,
            "UPDATE food_menu
             SET food_name=?, category=?, price=?, image=?, status=?
             WHERE id=? AND canteen_id=?");
        mysqli_stmt_bind_param($stmt, "sssdssi", $food_name, $category, $price, $image, $status, $id, $admin_canteen);

        if(mysqli_stmt_execute($stmt))
        {
            echo "<script>
            alert('Food Item Updated Successfully!');
            window.location='view_food.php';
            </script>";
            exit();
        }
    }

    echo "<script>alert('Please enter a valid price!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Food Item</title>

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

input,select{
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

.current-img{
    display:block;
    width:110px;
    height:110px;
    object-fit:cover;
    border-radius:10px;
    margin:12px auto;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

.file-note{
    display:block;
    color:#888;
    font-size:12px;
    margin:-5px 0 5px;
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

<h2>Edit Food Item</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="food_name"
value="<?php echo htmlspecialchars($row['food_name']); ?>"
required>

<select name="category">

<option <?php if($row['category']=="Breakfast") echo "selected"; ?>>Breakfast</option>

<option <?php if($row['category']=="Morning Break") echo "selected"; ?>>Morning Break</option>

<option <?php if($row['category']=="Lunch - Veg") echo "selected"; ?>>Lunch - Veg</option>

<option <?php if($row['category']=="Lunch - Non Veg") echo "selected"; ?>>Lunch - Non Veg</option>

<option <?php if($row['category']=="Evening Break") echo "selected"; ?>>Evening Break</option>

<option <?php if($row['category']=="Juice") echo "selected"; ?>>Juice</option>

</select>

<input type="number" step="0.01" min="1"
name="price"
value="<?php echo $row['price']; ?>"
required>

<?php if(!empty($row['image'])) { ?>
<img class="current-img" src="../<?php echo htmlspecialchars($row['image']); ?>" alt="Current Image">
<?php } ?>

<input type="file"
name="image"
accept="image/jpeg,image/png,image/gif,image/webp">
<small class="file-note">Leave empty to keep current image</small>

<select name="status">

<option <?php if($row['status']=="Available") echo "selected"; ?>>Available</option>

<option <?php if($row['status']=="Sold Out") echo "selected"; ?>>Sold Out</option>

</select>

<input type="submit"
name="update"
value="Update Food Item">

</form>

<div class="back">
<a href="view_food.php"> Back to Food List</a>
</div>

</div>

</body>
</html>
