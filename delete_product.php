<?php

include("config.php");

$id = $_GET["id"];

$sql = "DELETE FROM products WHERE id='$id'";

if(mysqli_query($conn,$sql))
{

header("Location: index.php");

exit();

}
else
{

echo "Error Deleting Product.";

}

?>