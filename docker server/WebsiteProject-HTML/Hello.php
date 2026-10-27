<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
if (isset($_GET['num1'])) {
    echo"<h1>The combined value is, " . ($_GET['num1'] + $_GET['num2']) . "!</h1>
    <h1>Your NUMBAS have been duly noted.</h1>
    <h1>Thank you for your NUMBAS.</h1>";
    echo '<input type="button" value="Back" onclick="history.back()">';
}
else {
    echo 
    '<h1>Gimme numbas</h1>
    <h1>Numbas Form</h1>
    <h2>Please type in your NUMBAS:</h2>
    <form method="GET" action="Hello.php">
        <input type="number" name="num1" placeholder="First Number" required>
        <input type="number" name="num2" placeholder="Second Number" required>
        <input type="submit" value="Submit">
    </form>';}
    ?>
</body>
</html>