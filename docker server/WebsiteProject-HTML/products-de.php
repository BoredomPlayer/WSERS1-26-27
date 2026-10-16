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
    navigationBar("Products", "DE")
        ?>
    <h1>Unsere Produkte</h1>
    <p>Entdecken Sie unsere Vielzahl an hochwertigen Produkten, die darauf ausgelegt sind, Ihre Bedürfnisse zu erfüllen.
    </p>
    <?php
    $Products = ["Jeans", "Shorts", "Socks", "T-Shirt", "Hoodie", "Cowboy Hat"];
    $ProductsSRC = ["images/jeans.webp", "images/Shorts.jpg", "images/Socks.webp", "images/T-Shirt.jpg", "images/Hoodie.webp", "images/Cowboy-Hat.webp"];
    $ProductsPrice = [29.99, 24.99, 9.99, 19.99, 34.99, 54.99];
    for ($i = 1; $i < count($Products); $i++) {
        ?>
        <img id="product" src=<?= $ProductsSRC[$i] ?> height="120px" width="80px">
        <?php
    }
    ?>

</body>

</html>