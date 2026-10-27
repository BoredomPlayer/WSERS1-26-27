<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="mystyles.css?<?= time();?>" rel="stylesheet"/>
</head>

<body>
    <?php
    include_once("commonfile.php");
    navigationBar("Products", "DE")
        ?>
    <h1>Unsere Produkte</h1>
    <p>Entdecken Sie unsere Vielzahl an hochwertigen Produkten, die darauf ausgelegt sind, Ihre Bedürfnisse zu erfüllen.
    </p>
    <?php
    $Products=["Jeans","Shorts","Socken","T-Shirt","Kapuzenpullover","Cowboyhut"];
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

</body>

</html>