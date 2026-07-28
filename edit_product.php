<?php

include("config.php");

$id = $_GET["id"];

$product = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));

$categories = mysqli_query($conn,"SELECT * FROM categories");

if(isset($_POST["update"]))
{

$product_name = $_POST["product_name"];
$description = $_POST["description"];
$price = $_POST["price"];
$quantity = $_POST["quantity"];
$category_id = $_POST["category_id"];

$image = $product["image"];

if($_FILES["image"]["name"] != "")
{

$image = $_FILES["image"]["name"];

$tmp = $_FILES["image"]["tmp_name"];

move_uploaded_file($tmp,"uploads/".$image);

}

$sql = "UPDATE products SET

product_name='$product_name',

description='$description',

price='$price',

quantity='$quantity',

category_id='$category_id',

image='$image'

WHERE id='$id'";
if(mysqli_query($conn,$sql))
{

header("Location: index.php");

exit();

}
else
{

echo "<div class='alert alert-danger'>

Error Updating Product.

</div>";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">

Edit Product

</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
value="<?php echo $product["product_name"]; ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required><?php echo $product["description"]; ?></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?php echo $product["price"]; ?>"
required>

</div>

<div class="mb-3">

<label>Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
value="<?php echo $product["quantity"]; ?>"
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

<option
value="<?php echo $cat["id"]; ?>"
<?php if($cat["id"]==$product["category_id"]) echo "selected"; ?>>

<?php echo $cat["category_name"]; ?>

</option>

<?php

}

?>

</select>

</div>

<div class="mb-3">

<label>Current Image</label><br>

<img
src="uploads/<?php echo $product["image"]; ?>"
width="100">

</div>

<div class="mb-3">

<label>New Image</label>

<input
type="file"
name="image"
class="form-control">

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update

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