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
navigationBar("Products");
?>
    <h1><?= $Translations["ProductsTitle"]?></h1>
    <p><?= $Translations["ProductsIntro"]?></p>
    <?php

    $ProductsName=[];
    $ProductsPrice=[];
    $ProductsSRC=[];

    $FileProducts=fopen("Products.csv","r");

   while (!feof($FileProducts)) {
    $anotherLineOfProducts = fgets($FileProducts);
    $oneProductArray = explode(";", $anotherLineOfProducts);

    if (count($oneProductArray) ==5) {
        if ($lang=="EN"){
            $ProductsName[$oneProductArray[0]] = $oneProductArray[1];
        }
        else if ($lang=="DE"){
            $ProductsName[$oneProductArray[0]] = $oneProductArray[2];
        }
        $ProductsSRC[$oneProductArray[0]] = $oneProductArray[3];
        $ProductsPrice[$oneProductArray[0]] = $oneProductArray[4];
    }
    if (count($oneProductArray) !=5) {
        print("Error: The product data is not in the correct format.");
    }
}
    ?>

    <div class="AllItems">
    <?php
    for ($i=1;$i<count($ProductsName);$i++)
        {
            global $ProductsName, $ProductsPrice, $ProductsSRC;
    ?>
    <div id="product">
    <div><?= $ProductsName[$i]?></div>
    <img src="<?= $ProductsSRC[$i]?>" alt="<?= $ProductsName[$i]?>" width="320px" height="320px">
    <div>$<?= $ProductsPrice[$i]?></div>
    </div>
    <?php
        }
    ?>
    </div>
</body>
</html>