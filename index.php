<?php
include 'db.php';

$result=mysqli_query(
$conn,
"SELECT * FROM products"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Website</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Online Shopping</h1>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<div class="product">
<h3><?php echo $row['name']; ?></h3>

<img src="images/<?php echo strtolower($row['name']); ?>.jpg"
width="180" height="150">

<h3><?php echo $row['name']; ?></h3>

<p>Price: ₹<?php echo $row['price']; ?></p>

<a href="cart.php?id=<?php echo $row['id']; ?>">
<button>Add To Cart</button>
</a>

<p>Price: ₹<?php echo $row['price']; ?></p>

<a href="cart.php?id=<?php echo $row['id']; ?>">
<button>Add To Cart</button>
</a>

</div>

<?php
}
?>

</body>
</html>