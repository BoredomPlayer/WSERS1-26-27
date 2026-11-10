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
navigationBar("Home","EN");
?>
    <h1><?= $Translations["HomePageWelcome"] ?></h1>
    <p><?= $Translations["HomePageMainText"] ?></p>
</body>

</html>