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
    <form>
        <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
        <?php $selectedOption = $_GET["OptionToCompare"] ?? ""; ?>
        <select name="OptionToCompare">
            <option value="0" <?= $selectedOption == "0" ? "selected" : "" ?>>Equal</option>
            <option value="1" <?= $selectedOption == "1" ? "selected" : "" ?>>Greater than</option>
            <option value="2" <?= $selectedOption == "2" ? "selected" : "" ?>>Less than</option>
        </select>
        <input name="PriceToCompareAgainst" type="number" step="0.01" placeholder="Enter price" value="<?= htmlspecialchars($_GET["PriceToCompareAgainst"] ?? "", ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Filter</button>
    </form>
    <?php


    $FileProducts=fopen("Products.csv","r");

    fgets($FileProducts);
    $priceInput = $_GET["PriceToCompareAgainst"] ?? null;
    $hasValidPrice = $priceInput !== null
        && $priceInput !== ""
        && (float)$priceInput !== 0.0;

    ?>
    <div class="AllItems">
    <?php

   while (!feof($FileProducts)) {
    $NewLineOfProducts = fgets($FileProducts);
    $oneProductArrayItems = explode(";",$NewLineOfProducts);
    if (count($oneProductArrayItems) == 8){

    if ($hasValidPrice && isset($_GET["OptionToCompare"])) {
        $option = $_GET["OptionToCompare"];
        $price = (float)$priceInput;
        $productPrice = floatval($oneProductArrayItems[4]);

        if (($option == "0" && $productPrice != $price) ||
            ($option == "1" && $productPrice <= $price) ||
            ($option == "2" && $productPrice >= $price)) {
            continue; // Skip this product if it doesn't match the filter
        }
    }

   ?>
   <div class="product">
    <div><?php if ($lang=="EN") { echo $oneProductArrayItems[1];} else {echo $oneProductArrayItems[2];} ?></div>
    <img class="product-image" src="<?= $oneProductArrayItems[3] ?>" alt="<?= $oneProductArrayItems[0] ?>">
    <div><?= $oneProductArrayItems[4] ?>$</div>
    <div>Stock: <?= $oneProductArrayItems[5] ?></div>
    <div><?php if ($lang == "EN") { echo $oneProductArrayItems[6]; } else { echo $oneProductArrayItems[7]; } ?></div>
    </div>
    <?php
    } }
    ?>
    </div>
</body>
</html>