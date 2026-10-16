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
    <th>index of item</th>
    <th>name of item</th>
  </tr>
  <?php
$products_en=["Jeans", "Socks", "T-Shirt", "Sweater", "Cap", "Hoodie"];
for ($i=0; $i < count($products_en); $i++){?>
    
<tr>
    <td><?= $i?></td>
    <td><?= $products_en[$i]?></td>
  </tr>

 <?php   
};
  ?>
</table>
    <ul>
        <?php


?>
    </ul>
</body>
</html>