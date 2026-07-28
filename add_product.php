<?php

include("config.php");

$categories = mysqli_query($conn,"SELECT * FROM categories");

if(isset($_POST["save"]))
{

$product_name = trim($_POST["product_name"]);
$description = trim($_POST["description"]);
$price = trim($_POST["price"]);
$quantity = trim($_POST["quantity"]);
$category_id = $_POST["category_id"];

$image = $_FILES["image"]["name"];
$tmp = $_FILES["image"]["tmp_name"];

move_uploaded_file($tmp,"uploads/".$image);

$sql = "INSERT INTO products
(product_name,description,price,quantity,category_id,image)

VALUES

('$product_name','$description','$price','$quantity','$category_id','$image')";
if(mysqli_query($conn,$sql))
{

header("Location: index.php");

exit();

}
else
{

echo "<div class='alert alert-danger'>

Error Adding Product.

</div>";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">

Add Product

</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-select">

<?php

while($cat=mysqli_fetch_assoc($categories))
{

?>

<option value="<?php echo $cat["id"]; ?>">

<?php echo $cat["category_name"]; ?>

</option>

<?php

}

?>

</select>

</div>

<div class="mb-3">

<label>Image</label>

<input
type="file"
name="image"
class="form-control"
required>

</div>

<button
type="submit"
name="save"
class="btn btn-success">

Save

</button>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</body>

</html>