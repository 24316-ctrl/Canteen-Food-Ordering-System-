<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['food_id'], $_POST['quantity']))
{
    $food_id  = (int)$_POST['food_id'];
    $quantity = (int)$_POST['quantity'];

    if($quantity < 1)
    {
        $quantity = 1;
    }

    /* Get food details (price + canteen) */
    $stmt = mysqli_prepare($conn,
        "SELECT canteen_id, price
         FROM food_menu
         WHERE id=? AND status='Available'");
    mysqli_stmt_bind_param($stmt, "i", $food_id);
    mysqli_stmt_execute($stmt);
    $food = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if(!$food)
    {
        echo "<script>
                alert('Food not available!');
                window.location='choose_canteen.php';
              </script>";
        exit();
    }

    $canteen_id = $food['canteen_id'];
    $total = $food['price'] * $quantity;

    /* If same food already in cart, increase quantity */
    $stmt = mysqli_prepare($conn,
        "SELECT id, quantity, total_price FROM cart WHERE user_id=? AND food_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $food_id);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if($existing)
    {
        $new_qty   = $existing['quantity'] + $quantity;
        $new_total = $food['price'] * $new_qty;

        $stmt = mysqli_prepare($conn,
            "UPDATE cart SET quantity=?, total_price=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "idi", $new_qty, $new_total, $existing['id']);
        mysqli_stmt_execute($stmt);
    }
    else
    {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO cart(user_id, food_id, canteen_id, quantity, total_price)
             VALUES(?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisid", $user_id, $food_id, $canteen_id, $quantity, $total);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: view_cart.php");
exit();
?>
