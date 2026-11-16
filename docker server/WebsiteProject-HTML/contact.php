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
<<<<<<< HEAD
   <h1>Welcome,  <?php echo $_GET['name'];?>!</h1>
    <h1>Your problem has been duly noted.</h1>
    <h1>I have better things to do than fix your issues, like... <? "\n" . '"'. $_GET['message'] . '"'?></h1>";
    <input type="button" value="Back" onclick="history.back()">';<?php }

else {?>

    <h1><?= $Translations['ContactPageIntro'] ?></h1>
    <p><?= $Translations['ContactPageInfo'] ?></p>
    <h1><?= $Translations['ContactPageFormStart'] ?></h1>
    <h2><?= $Translations['ContactPageFormName'] ?></h2>
    <form method="GET" action="contact.php">
        <input type="text" name="name" placeholder="<?= $Translations['ContactPageFormNamePH'] ?>" required>
        <input type="email" name="email" placeholder="<?= $Translations['ContactPageFormEmailPH'] ?>" required>
        <input type="text" name="message" placeholder="<?= $Translations['ContactPageFormMessagePH'] ?>" maxlength="120" required>
        <input type="submit" value="Submit">
    </form> <?php }
=======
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
>>>>>>> 27ee6312daf4003534840118126d7a2afa09d46c
    ?>
</body>
</html>