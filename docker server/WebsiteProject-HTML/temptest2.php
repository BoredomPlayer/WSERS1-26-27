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
    <th>index Nr.</th>
    <th>First Name</th>
    <th>Height in cm</th>
  </tr>
  <?php
  $count=0;
$heights =["Valerii"=>181,
           "Anastasiia"=>170,
           "Thomas"=>175,
           "Artur"=>159,
           "Violetta"=>160,
           "David"=>120];

$heights["Thomas"]=180;
$heights["Artur"]=175;
foreach($heights as $Name => $Height){
$count++;
?>
    
<tr>
    <td><?= $count?></td>
    <td><?= $Name?></td>
    <td><?= $Height?>cm</td>
  </tr>

 <?php   
};
if (isset($heights["David"])){
  echo ($heights["David"]);
};
  ?>
</table>
</body>
</html>