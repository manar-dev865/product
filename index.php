<?php

include("config.php");

$sql = "SELECT products.*,
categories.category_name

FROM products

INNER JOIN categories

ON products.category_id = categories.id

ORDER BY products.id DESC";

$result = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">

Product Management System

</h2>

<a href="add_product.php" class="btn btn-success mb-3">

Add Product

</a>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Image</th>

<th>Name</th>

<th>Category</th>

<th>Price</th>

<th>Quantity</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($result))

{

?>

<tr>

<td><?php echo $row["id"]; ?></td>

<td>

<img
src="uploads/<?php echo $row["image"]; ?>"
width="80">

</td>

<td><?php echo $row["product_name"]; ?></td>

<td><?php echo $row["category_name"]; ?></td>

<td><?php echo $row["price"]; ?></td>

<td><?php echo $row["quantity"]; ?></td>

<td>

<a href="edit_product.php?id=<?php echo $row["id"]; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="delete_product.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm">

Delete

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>