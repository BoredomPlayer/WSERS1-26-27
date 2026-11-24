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
navigationBar("Registration");
$emailPatterncheck = "[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$";

if(isset($_POST["username"], $_POST["email"], $_POST["fullname"], $_POST["password"],$_POST["password_confirmation"], $_POST["age"], $_POST["gender"])) {
    print("We are proccessing your registration now");

    $userisOKtoBeCreated=true;

    $fileUsers=fopen("Users.csv", "r");

    while (!feof($fileUsers)) {
        $anotherUser = fgets($fileUsers);
        $oneUserArray = explode(";", $anotherUser);
        if (count($oneUserArray) == 6) 
            if ($oneUserArray[0] == $_POST["username"]) {
                $userisOKtoBeCreated=false;
                print("The username is already taken. Please choose a different username.");
                break;
            };
            if (!preg_match($emailPatterncheck, $_POST["email"])) {
                $userisOKtoBeCreated=false;
                print("The email format is invalid. Please enter a valid email address.");
                break;
            }
            if ($oneUserArray[2] == $_POST["email"]) {
                $userisOKtoBeCreated=false;
                print("The email is already registered. Please use a different email.");
                break;
        }
    }
    if($userisOKtoBeCreated){
    $fileUsers=fopen("Users.csv", "a");
    $hashedPassword = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $newUserData = $_POST["username"].";". $hashedPassword .";".$_POST["email"].";".$_POST["fullname"].";".$_POST["age"].";".$_POST["gender"]."\n";
    fputs($fileUsers, $newUserData);
    print("Your registration was successful. You can now log in with your credentials.");
    }
} 

else{
?>



    <h1><?= $Translations["RegistrationForm"] ?></h1>

    <form method="post" id="RegistrationForm">
        <div> <?= $Translations["RegistrationFormUsername"] ?> <input type="text" name="username" required></div>
        <div> <?= $Translations["RegistrationFormPassword"] ?> <input type="password" name="password" required></div>
        <div> <?= $Translations["RegistrationFormPasswordConfirmation"] ?> <input type="password" name="password_confirmation" required></div>
        <div> <?= $Translations["RegistrationFormEmail"] ?> <input type="email" name="email" required></div>
        <div> <?= $Translations["RegistrationFormName"] ?> <input type="text" name="fullname" required></div>
        <div> <?= $Translations["RegistrationFormAge"] ?> <input type="number" name="age" required></div>
        <div> <?= $Translations["RegistrationFormGender"] ?><select name="gender" required></div>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
            <option value="Prefer not to say">Prefer not to say</option>
        </select>
    <div><button type="submit"><?= $Translations["RegisterFormSubmit"] ?></button></div>
    </form>
<?php
};

?>
</body>
</html>