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
navigationBar("Contact","DE");
?>

<?php 
if (isset($_GET['name'])) {
    echo"<h1>Welcome, " . $_GET['name']."!</h1>
    <h1>Dein problem wurde notiert.</h1>
    <h1>Ich habe bessere Dinge zu tun als deine Probleme zu beheben, wie... \n" . '"'. $_GET['message'] . '"'. "</h1>";
    echo '<input type="button" value="Back" onclick="history.back()">';}

else {
    echo 
    '<h1>Contact Us</h1>
    <p>Dies ist die Kontaktseite unserer Website. Wenn Sie Fragen haben oder Unterstützung benötigen, zögern Sie nicht, uns über das Kontaktformular unten oder über die bereitgestellten Kontaktdaten zu erreichen. Wir sind hier, um zu helfen und freuen uns darauf, von Ihnen zu hören.</p>
    <h1>Kontakt Form</h1>
    <h2>Bitte geben Sie Ihren Namen ein:</h2>
    <form method="GET" action="contact.php">
        <input type="text" name="name" placeholder="Ihr Name" required>
        <input type="email" name="email" placeholder="Ihre Email" required>
        <input type="text" name="message" placeholder="Ihre Nachricht" maxlength="120" required>
        <input type="submit" value="Submit">
    </form>';}
    ?>

</body>

</html>