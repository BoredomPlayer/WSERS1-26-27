   <?php

$lang="EN";

if(isset($_GET['lang'])){ 
    $lang=$_GET['lang'];
}

$Translations = [];

$fileTranslations = fopen("Language.csv", "r");
while (!feof($fileTranslations)) {
    $anotherLineOfText = fgets($fileTranslations);
    $oneLineArray = explode(";", $anotherLineOfText);

    if (count($oneLineArray) ==3) {
        if ($lang=="EN"){
            $Translations[$oneLineArray[0]] = $oneLineArray[1];
        }
        else if ($lang=="DE"){
            $Translations[$oneLineArray[0]] = $oneLineArray[2];
        }
    }
}




?>
<?php
        function navigationBar($location)
        {
global $lang;
global $Translations;

$englishLanguageQuery = $_GET;
$englishLanguageQuery['lang'] = 'EN';
$germanLanguageQuery = $_GET;
$germanLanguageQuery['lang'] = 'DE';
    
            ?>
    <nav>
        <ul id="login-link">
            <li><a  href="login.php?lang=<?= $lang?>" <?php if ($location=="Login") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["LoginBTN"]?></a></li>
            <li><a href="registration.php?lang=<?= $lang?>" <?php if ($location=="Registration") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["RegistrationBTN"]?></a></li>
        </ul>
        <ul id="main-menu">
            <li><a href="index.php?lang=<?= $lang?>" <?php if ($location=="Home") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["NavBarHomeBTN"]?></a></li>
            <li><a href="about.php?lang=<?= $lang?>" <?php if ($location=="About") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["NavBarAboutBTN"]?></a></li>
            <li><a href="contact.php?lang=<?= $lang?>" <?php if ($location=="Contact") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["NavBarContactBTN"]?></a></li>
            <li><a href="products.php?lang=<?= $lang?>" <?php if ($location=="Products") echo 'class="active"'; else echo 'class="inactive"'; ?>> <?= $Translations["NavBarProductsBTN"]?></a></li>
        </ul>
        <ul id="lang-menu">
            <li> <a <?php if ($lang == "EN") echo 'class="active"'; else echo 'class="inactive"'; ?> href="?<?= htmlspecialchars(http_build_query($englishLanguageQuery), ENT_QUOTES, 'UTF-8') ?>"> <?= $Translations["LangBarEN"]?> </a> </li>
            <li> <a <?php if ($lang == "DE") echo 'class="active"'; else echo 'class="inactive"'; ?> href="?<?= htmlspecialchars(http_build_query($germanLanguageQuery), ENT_QUOTES, 'UTF-8') ?>"> <?= $Translations["LangBarDE"]?> </a> </li>
        </ul>
    </nav>
            <?php
        }

   ?>