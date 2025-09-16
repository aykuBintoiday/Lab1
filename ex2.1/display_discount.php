<?php

$product_description = $_POST['product_description'];
$list_price         = $_POST['list_price'];
$discount_percent   = $_POST['discount_percent'];

echo "<p>Description: $product_description</p>";
echo "<p>List Price: $list_price</p>";
echo "<p>Discount Percent: $discount_percent</p>";
?>

<?php

$product_description = filter_input(INPUT_POST, 'product_description');
$list_price         = filter_input(INPUT_POST, 'list_price', FILTER_VALIDATE_FLOAT);
$discount_percent   = filter_input(INPUT_POST, 'discount_percent', FILTER_VALIDATE_FLOAT);
echo "<h1>Filter_input</h1>";
echo "<p>Description: $product_description</p>";
echo "<p>List Price: $list_price</p>";
echo "<p>Discount Percent: $discount_percent</p>";
?>

<?php
$product_description = filter_input(INPUT_POST, 'product_description');
$list_price         = filter_input(INPUT_POST, 'list_price', FILTER_VALIDATE_FLOAT);
$discount_percent   = filter_input(INPUT_POST, 'discount_percent', FILTER_VALIDATE_FLOAT);

$discount      = $list_price * $discount_percent * 0.01;
$discount_price= $list_price - $discount;

$list_price_f       = "$" . number_format($list_price, 2);
$discount_percent_f = $discount_percent . "%";
$discount_f         = "$" . number_format($discount, 2);
$discount_price_f   = "$" . number_format($discount_price, 2);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Discount Calculator</title>
    <meta charset="UTF-8">
</head>
<body>
<h1>Product Discount Results</h1>
<p>Product Description: <?php echo htmlspecialchars($product_description); ?></p>
<p>List Price: <?php echo htmlspecialchars($list_price_f); ?></p>
<p>Standard Discount: <?php echo htmlspecialchars($discount_percent_f); ?></p>
<p>Discount Amount: <?php echo $discount_f; ?></p>
<p>Discount Price: <?php echo $discount_price_f; ?></p>


</body>
</html>


