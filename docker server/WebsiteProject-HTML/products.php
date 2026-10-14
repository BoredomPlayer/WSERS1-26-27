<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="mystyles.css" rel="stylesheet">
</head>
<body>
<?php
include_once("commonfile.php");
navigationBar("Products","EN");
?>
    <h1>Our Products</h1>
    <p>This is the products page of our website. Explore our range of high-quality products designed to meet your needs.</p>
    <?php
    for ($i=1;$i<3;$i++){
    ?>
    <img id="product" src="images/jeans.webp" height="120px" width="80px">
    <?php
    }
    ?>
</body>
</html>