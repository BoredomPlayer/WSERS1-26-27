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
if (isset($_GET['name'])) {
    echo"<h1>Welcome, " . $_GET['name']."!</h1>
    <h1>Your problem has been duly noted.</h1>
    <h1>I have better things to do than fix your issues, like... \n" . '"'. $_GET['message'] . '"'. "</h1>";
    echo '<input type="button" value="Back" onclick="history.back()">';}

else {
    echo 
    '<h1>Contact Us</h1>
    <p>This is the contact page of our website. If you have any questions or need assistance, please feel free to reach out to us using the contact form below or through the provided contact information. We are here to help and look forward to hearing from you.</p>
    <h1>Contact Form</h1>
    <h2>Please type in your name:</h2>
    <form method="GET" action="contact.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="message" placeholder="Your Message" maxlength="120" required>
        <input type="submit" value="Submit">
    </form>';}
    ?>
</body>
</html>