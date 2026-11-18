<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="mystyles.css?<?= time() ?>" rel="stylesheet">
</head>
<body>
<?php
include_once("commonfile.php");
navigationBar("Login");


if (isset($_POST["username"],$_POST["password"])){
    $fileUsers= fopen("Users.csv","r");
    $flagUserLoggedIn =false;
    print("POST is set! ");

    while (!feof($fileUsers)){

        $newUserFromFile = fgets($fileUsers);
        $currentUserData= explode(";",$newUserFromFile);

        if (count($currentUserData) == 6){

            if(($_POST["username"]==$currentUserData[0]) && (password_verify($_POST["password"],$currentUserData[1]))
                )
            {
                $flagUserLoggedIn=true;
                break;
            }
        }
    }
    if ($flagUserLoggedIn){
    print$Translations['LoginCorrect'];
}
else{
    print$Translations['LoginWrong'];
}   
}
 

?>
    
<h1><?= $Translations["LoginFormTitle"] ?></h1>

<form method="POST" id="userForm">
    <div><?= $Translations["LoginFormUsername"] ?> <input type="text" name="username" required></div>
    <div><?= $Translations["LoginFormPassword"] ?><input type="password" name="password"></div>
    <button type="submit">Log In</button>
</form>



</body>
</html>