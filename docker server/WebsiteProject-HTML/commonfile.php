   <?php

$lang="EN";

if(isset($_GET['lang'])){ 
    $lang=$_GET['lang'];
}

$Translations = [];

$fileTranslations = fopen(__DIR__ . "/lang.csv", "r");
if ($fileTranslations === false) {
    throw new RuntimeException("Unable to open lang.csv");
}

fgetcsv($fileTranslations, 0, ";", '"', "");
$langColumn = strtoupper($lang) == "EN" ? 1 : 2;
while (($oneLineArray = fgetcsv($fileTranslations, 0, ";", '"', "")) !== false) {
    if (count($oneLineArray) >= 3 && isset($oneLineArray[$langColumn])) {
        $key = trim($oneLineArray[0]);
        if ($key !== "") {
            $Translations[$key] = $oneLineArray[$langColumn];
        }
    }
}
fclose($fileTranslations);





?>
<?php
        function navigationBar($location,$lang)
        {
            ?>
    <nav>
        <ul id="main-menu">
            <li><a <?php if($lang=="EN"){ print ('href="index.php" ');} else {print ('href="index-de.php" ');}?><?php if ($location == "Home") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Home";} else {print "Home";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="about.php" ');} else {print ('href="about-de.php" ');}?><?php if ($location == "About") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "About";} else {print "Über Uns";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="contact.php" ');} else {print ('href="contact-de.php" ');}?><?php if ($location == "Contact") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Contact Us";} else {print "Kontaktiren Sie Uns";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="products.php" ');} else {print ('href="products-de.php" ');}?><?php if ($location == "Products") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Products";} else {print "Produkte";}?></a></li>
        </ul>
        <ul id="lang-menu">
            
    </ul>
    </nav>
            <?php
        }
   ?>