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
navigationBar("Contact");
?>
    
<?php 
if (isset($_GET['name'])) {?>
    <h1><?= $translations["ContactFormResponseIntro"]. $_GET['name'] ?>!</h1>
    <h1><?= $translations["ContactFormResponseL1"] ?></h1>
    <h1><?= $translations["ContactFormResponseL2"] ?></h1>;
    <input type="button" value="Back" onclick="history.back()">
<?php }
else {
    ?>
    <h1><?= $translations["ContactTitle"] ?></h1>
    <p><?= $translations["ContactInfo"] ?></p>
    <h1><?= $translations["ContactFormTitle"] ?></h1>
    <h2><?= $translations["ContactFormPleaseName"] ?></h2>
    <form method="GET" action="contact.php">
        <input type="text" name="name" placeholder="<?= $translations["ContactFormNamePH"] ?>" required>
        <input type="text" name=problem placeholder="<?= $translations["ContactFormProbPH"] ?>" required>
        <input type="submit" value="Submit">
    </form>
    <?php 
    }
    ?>
</body>
</html>