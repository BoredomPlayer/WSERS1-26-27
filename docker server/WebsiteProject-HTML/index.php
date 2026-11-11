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
navigationBar("Home");
?>
    <h1><?= $translations["HomepageWelcome"] ?></h1>
    <p><?= $translations["HomepageInfo"] ?></p>
</body>

</html>