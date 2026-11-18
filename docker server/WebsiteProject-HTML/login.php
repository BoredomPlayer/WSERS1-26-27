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
    print("POST is set");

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
    print("Username and password are matching. Welcome back to our website!");
}
else{
    print("Username or Password Incorrect! Try again");
}   
}
 

?>
    
<h1>Login form</h1>

<form method="POST" id="userForm">
    <div>Username: <input type="text" name="username" required></div>
    <div>Password: <input type="password" name="password"></div>
    <button type="submit">Log In</button>
</form>



</body>
</html>