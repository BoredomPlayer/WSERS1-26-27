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
navigationBar("Contact","EN");
?>
    
<?php 
if (isset($_GET['name'])) {?>
   <h1>Welcome,  <?php echo $_GET['name'];?>!</h1>
    <h1>Your problem has been duly noted.</h1>
    <h1>I have better things to do than fix your issues, like... <? "\n" . '"'. $_GET['message'] . '"'?></h1>";
    <input type="button" value="Back" onclick="history.back()">';<?php }

else {?>

    <h1><?= $translations['ContactPageIntro'] ?></h1>
    <p><?= $translations['ContactPageInfo'] ?></p>
    <h1><?= $translations['ContactPageFormStart'] ?></h1>
    <h2><?= $translations['ContactPageFormName'] ?></h2>
    <form method="GET" action="contact.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="message" placeholder="Your Message" maxlength="120" required>
        <input type="submit" value="Submit">
    </form> <?php }
    ?>
</body>
</html>