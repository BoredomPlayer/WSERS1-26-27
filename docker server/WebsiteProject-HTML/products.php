<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="mystyles.css?<?= time();?>" rel="stylesheet">
</head>
<body>
<?php
include_once("commonfile.php");
navigationBar("Products","EN");
?>
    <h1>Our Products</h1>
    <p>This is the products page of our website. Explore our range of high-quality products designed to meet your needs.</p>
    <?php
    $Products=["Jeans","Shorts","Socks","T-Shirt","Hoodie","Cowboy Hat"];
    $ProductsSRC=["images/jeans.webp","images/Shorts.jpg","images/Socks.webp","images/T-Shirt.jpg","images/Hoodie.webp","images/Cowboy-Hat.webp"];
    $ProductsPrice=[29.99, 24.99, 9.99, 19.99,34.99, 54.99];
    ?>

    <div class="AllItems">
    <?php
    for ($i=1;$i<count($Products);$i++)
        {
    ?>
    <div id="product">
    <div><?= $Products[$i]?></div>
    <img src="<?= $ProductsSRC[$i]?>" alt="<?= $Products[$i]?>" width="320px" height="320px">
    <div>$<?= $ProductsPrice[$i]?></div>
    </div>
    <?php
        }
    ?>
    </div>
</body>
</html>