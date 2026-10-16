<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
table, th, td {
  border:1px solid black;
}
</style>
</head>
<body>
<table style="width:100%">
  <tr>
    <th>First Name</th>
    <th>Last Name</th>
  </tr>
  <?php
$FirstName =["John", "Angelina", "Anne", "Dwayne", "Artur", "Damn"];

$LastName =["Doe", "Jolie", "Hathaway", "johnson", "Akmehdov", "Daniel"];

for ($i=0; $i < count($FirstName); $i++){
?>
    
<tr>
    <td><?= $FirstName[$i]?></td>
    <td><?= $LastName[$i]?></td>
  </tr>

 <?php   
};
  ?>
</table>
</body>
</html>