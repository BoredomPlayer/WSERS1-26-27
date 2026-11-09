<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        .box{
            height: 30px;
            width: 30px;
            margin: 2px;
        }
        .blue{
            background-color: blue;
        }
        .yellow{
            background-color: red;
        }
    </style>

   


        <?php 
    if (isset($_GET['numB']) . isset($_GET['numY'])){?>
    <input type="button" value="Back" onclick="history.back()">
    <?php
    $x = 0;
    print(((int)($_GET['numB']). " blue " . (int)($_GET['numY']). " black"));
    if((int)($_GET['numB'])<(int)($_GET['numY'])){  

    for ($i = 0; $i < (int)($_GET['numY'] ?? 0); $i++) {
          ?>
        <div class="yellow box"></div>
<?php
    if ($x < (int)($_GET['numB'])){
        ?>
        <div class="blue box"></div>
        <?php $x++; 
    }
    }
    }
    else{
    for ($i = 0; $i < (int)($_GET['numB'] ?? 0); $i++) {
        ?>
        <div class="blue box"></div>
<?php
    if ($x < (int)($_GET['numY'])){
        ?>
        <div class="yellow box"></div>
        <?php $x++; 
    }
    }
    }
    }
    else{?>
        <h1>Numbas Form</h1>
    <form method="GET" action="ex28.10.26.php">
        <input type="number" name="numY" placeholder="Number yellow" required>
        <input type="number" name="numB" placeholder="Number Blue" required>
        <input type="submit" value="Submit">
    </form>
    <?php
    }
  ?>
</body>

</html>