<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['canteen_id']) || $_GET['canteen_id'] == "")
{
    header("Location: choose_canteen.php");
    exit();
}

$canteen_id = $_GET['canteen_id'];

/* Verify canteen exists */
$stmt = mysqli_prepare($conn, "SELECT canteen_name, location FROM canteens WHERE canteen_id=?");
mysqli_stmt_bind_param($stmt, "s", $canteen_id);
mysqli_stmt_execute($stmt);
$canteen = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$canteen)
{
    header("Location: choose_canteen.php");
    exit();
}

/* Fetch available foods of this canteen */
$stmt = mysqli_prepare($conn,
    "SELECT * FROM food_menu
     WHERE canteen_id=? AND status='Available'
     ORDER BY FIELD(category, 'Breakfast', 'Morning Break', 'Lunch - Veg', 'Lunch - Non Veg', 'Evening Break', 'Juice'), food_name");
mysqli_stmt_bind_param($stmt, "s", $canteen_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$foods = array();
while($row = mysqli_fetch_assoc($result))
{
    $foods[] = $row;
}

/* Collect distinct categories */
$categories = array();
foreach($foods as $f)
{
    if($f['category'] != "" && !in_array($f['category'], $categories))
    {
        $categories[] = $f['category'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($canteen['canteen_name']); ?> - Food Menu</title>

<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:#f5f7fa;
    min-height:100vh;
}

.header{
    background:linear-gradient(135deg,#11998e 0%,#38ef7d 100%);
    color:white;
    padding:20px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
    position:relative;
    box-shadow:0 4px 20px rgba(0,0,0,0.15);
}

.logout{
    position:absolute;
    right:20px;
    top:20px;
}

.logout a{
    background:rgba(255,255,255,0.25);
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:8px;
    font-size:15px;
    font-weight:600;
    transition:background 0.2s;
}

.logout a:hover{
    background:rgba(255,255,255,0.4);
}

.canteen-name{
    text-align:center;
    margin:30px 0 5px;
    font-size:32px;
    color:#1e8449;
}

.canteen-loc{
    text-align:center;
    color:#777;
    font-size:15px;
    margin-bottom:20px;
}

/* Search box */
.search-box{
    max-width:520px;
    margin:20px auto;
    padding:0 15px;
}

.search-box input{
    width:100%;
    padding:15px 20px 15px 48px;
    border:2px solid #e0e0e0;
    border-radius:50px;
    font-size:16px;
    background:white url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="%23999" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>') no-repeat 16px center;
    outline:none;
    transition:border 0.2s, box-shadow 0.2s;
}

.search-box input:focus{
    border-color:#11998e;
    box-shadow:0 0 0 4px rgba(17,153,142,0.15);
}

/* Category tabs */
.cat-tabs{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:10px;
    padding:5px 15px 15px;
}

.cat-btn{
    padding:10px 22px;
    border:2px solid #11998e;
    background:white;
    color:#11998e;
    border-radius:50px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:all 0.2s;
    font-family:inherit;
}

.cat-btn:hover{
    background:#11998e;
    color:white;
}

.cat-btn.active{
    background:#11998e;
    color:white;
}

/* Food cards */
.menu{
    width:92%;
    margin:15px auto;
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
}

.card{
    width:250px;
    background:white;
    margin:15px;
    padding:22px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.10);
    text-align:center;
    transition:transform 0.3s, box-shadow 0.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 30px rgba(0,0,0,0.18);
}

.card .cat-badge{
    display:inline-block;
    background:rgba(255,152,0,0.15);
    color:#e65100;
    font-size:11px;
    font-weight:700;
    padding:4px 14px;
    border-radius:50px;
    text-transform:uppercase;
    letter-spacing:0.5px;
    margin-bottom:10px;
}

.food-img{
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

.card h3{
    color:#1e8449;
    font-size:19px;
    margin:6px 0;
}

.price{
    color:#e65100;
    font-size:20px;
    font-weight:700;
    margin:8px 0 12px;
}

input[type=number]{
    width:80px;
    padding:8px;
    margin:5px 0 12px;
    border:1.5px solid #e0e0e0;
    border-radius:8px;
    text-align:center;
    font-size:15px;
}

button{
    background:linear-gradient(135deg,#43e97b,#11998e);
    color:white;
    border:none;
    padding:11px 22px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    transition:transform 0.2s, box-shadow 0.2s;
    box-shadow:0 4px 12px rgba(0,0,0,0.12);
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,0.18);
}

.cart-link{
    text-align:center;
    margin:30px 0 50px;
}

.cart-link a{
    display:inline-block;
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:14px 30px;
    text-decoration:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    box-shadow:0 6px 18px rgba(30,60,114,0.4);
    transition:transform 0.2s;
}

.cart-link a:hover{
    transform:translateY(-2px);
}

.no-food{
    text-align:center;
    color:gray;
    font-size:18px;
    margin:40px 0;
}

.no-match{
    display:none;
    text-align:center;
    color:gray;
    font-size:18px;
    margin:40px 0;
}

@media (max-width:600px){
    .header{ font-size:17px; padding:15px; }
    .logout{ position:static; text-align:center; margin-top:10px; }
    .canteen-name{ font-size:26px; }
}

</style>


<link rel="stylesheet" href="../responsive.css">




<body>

<div class="header">
CANTEEN FOOD ORDERING SYSTEM

<div class="logout">
<a href="logout.php">Logout</a>
</div>

</div>

<h1 class="canteen-name"><?php echo htmlspecialchars($canteen['canteen_name']); ?></h1>

<p class="canteen-loc">Location: <?php echo htmlspecialchars($canteen['location']); ?></p>

<?php if(count($foods) == 0) { ?>

<p class="no-food">No food items available in this canteen right now.</p>

<?php } else { ?>

<div class="search-box">
<input type="text" id="foodSearch" placeholder="Search your favourite food..." oninput="filterFood()">
</div>

<div class="cat-tabs" id="catTabs">
<button type="button" class="cat-btn active" data-cat="all" onclick="filterByCat('all', this)">All</button>
<?php foreach($categories as $cat) { ?>
<button type="button" class="cat-btn" data-cat="<?php echo htmlspecialchars($cat); ?>" onclick="filterByCat(this.dataset.cat, this)"><?php echo htmlspecialchars($cat); ?></button>
<?php } ?>
</div>

<div class="menu" id="foodGrid">

<?php foreach($foods as $row) { ?>

<div class="card" data-name="<?php echo htmlspecialchars(strtolower($row['food_name'])); ?>" data-cat="<?php echo htmlspecialchars($row['category']); ?>">

<?php if(!empty($row['image'])) { ?>
<img class="food-img" src="../<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['food_name']); ?>">
<?php } ?>

<span class="cat-badge"><?php echo htmlspecialchars($row['category']); ?></span>

<h3><?php echo htmlspecialchars($row['food_name']); ?></h3>

<p class="price">&#8377;<?php echo number_format($row['price'], 2); ?></p>

<form action="cart.php" method="POST">

<input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">

<input type="number" name="quantity" value="1" min="1" required>

<br>

<button type="submit" name="add_cart">Add to Cart</button>

</form>

</div>

<?php } ?>

</div>

<p class="no-match" id="noMatch">No food found matching your search.</p>

<?php } ?>

<div class="cart-link">
<a href="view_cart.php">Go to My Cart</a>
</div>

<script>

function filterFood(){
    var q  = document.getElementById('foodSearch').value.trim().toLowerCase();
    var cards = document.querySelectorAll('#foodGrid .card');
    var visible = 0;
    cards.forEach(function(card){
        var name = card.getAttribute('data-name');
        var cat  = card.getAttribute('data-cat');
        var activeCat = document.querySelector('.cat-btn.active').getAttribute('data-cat');
        var catOk = (activeCat === 'all' || cat === activeCat);
        var nameOk = (q === '' || name.indexOf(q) !== -1);
        if(catOk && nameOk){
            card.style.display = '';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });
    document.getElementById('noMatch').style.display = (visible === 0) ? 'block' : 'none';
}

function filterByCat(cat, btn){
    document.querySelectorAll('.cat-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    filterFood();
}

</script>

</body>
</html>