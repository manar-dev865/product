<?php

include("config.php");

$keyword = "";

if(isset($_GET["search"]))
{

$keyword = $_GET["keyword"];

$sql = "SELECT products.*,
categories.category_name

FROM products

INNER JOIN categories

ON products.category_id=categories.id

WHERE product_name LIKE '%$keyword%'";

$result = mysqli_query($conn,$sql);

}
else
{

header("Location:index.php");

exit();

}

?>
<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Search Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Search Result</h2>

<a href="index.php" class="btn btn-secondary mb-3">

Back

</a>

<table class="table table-bordered">

<tr>

<th>Name</th>

<th>Category</th>

<th>Price</th>

<th>Quantity</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row["product_name"]; ?></td>

<td><?php echo $row["category_name"]; ?></td>

<td><?php echo $row["price"]; ?></td>

<td><?php echo $row["quantity"]; ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>