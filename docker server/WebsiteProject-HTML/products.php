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
    $ProductsDesc=[];
    $ProductsIsForSale=[];
    $ProductsStock=[];

    $FileProducts=fopen("Products.csv","r");

   while (!feof($FileProducts)) {
    $anotherLineOfProducts = fgets($FileProducts);
    $oneProductArray = explode(";", $anotherLineOfProducts);

    if (count($oneProductArray) ==9) {
        if ($lang=="EN"){
            $ProductsName[$oneProductArray[0]] = $oneProductArray[1];
            $ProductsDesc[$oneProductArray[0]] = $oneProductArray[7];
        }
        else if ($lang=="DE"){
            $ProductsName[$oneProductArray[0]] = $oneProductArray[2];
            $ProductsDesc[$oneProductArray[0]] = $oneProductArray[8];
        }
        $ProductsSRC[$oneProductArray[0]] = $oneProductArray[3];
        $ProductsPrice[$oneProductArray[0]] = $oneProductArray[4];
        $ProductsIsForSale[$oneProductArray[0]] = $oneProductArray[5];
        $ProductsStock[$oneProductArray[0]] = $oneProductArray[6];
    }
    if (count($oneProductArray) !=9) {
        print("Error: A product(s) data is formatted incorrectly, please contact the website administrator.");
    }
}
    ?>

    <div class="AllItems">
    <?php
    for ($i=1;$i<count($ProductsName);$i++)
        {
            global $ProductsName, $ProductsPrice, $ProductsSRC, $ProductsIsForSale, $ProductsStock, $ProductsDesc;
            if ($ProductsIsForSale[$i]!="true" || $ProductsIsForSale[$i] == null || $ProductsIsForSale== "" || $ProductsStock[$i]<=0 || $ProductsStock[$i]==null || $ProductsStock[$i]=="") {
            continue;
            }
            else{
    ?>
    <div id="product">
    <div><?= $ProductsName[$i]?></div>
    <img class="product-image" src="<?= $ProductsSRC[$i]?>" alt="<?= $ProductsName[$i]?>" width="320px" height="320px">
    <div>$<?= $ProductsPrice[$i]?></div>
    <div><?= $ProductsDesc[$i]?></div>
    </div>
    <?php
        } }
    ?>
    </div>
</body>
</html>