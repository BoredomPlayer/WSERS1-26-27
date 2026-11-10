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

    if (count($oneLineArray) == 3) {
    if ($lang=="EN"){
        $Translations[$oneLineArray[0]] = $oneLineArray[1];
    } else {
        $Translations[$oneLineArray[0]] = $oneLineArray[2];
    }
  }
}





?>
<?php
        function navigationBar($location,$language)
        {
            ?>
    <nav>
        <ul id="main-menu">
            <li><a <?php if($language=="EN"){ print ('href="index.php" ');} else {print ('href="index-de.php" ');}?><?php if ($location == "Home") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Home";} else {print "Home";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="about.php" ');} else {print ('href="about-de.php" ');}?><?php if ($location == "About") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "About";} else {print "Über Uns";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="contact.php" ');} else {print ('href="contact-de.php" ');}?><?php if ($location == "Contact") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Contact Us";} else {print "Kontaktiren Sie Uns";}?></a></li>
            <li><a <?php if($language=="EN"){ print ('href="products.php" ');} else {print ('href="products-de.php" ');}?><?php if ($location == "Products") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "Products";} else {print "Produkte";}?></a></li>
        </ul>
        <ul id="language-menu">
            <li><a <?php if ($location=="Home") {print ('href="index.php" ');} elseif ($location=="About" ) {print ('href="about.php" ');} elseif ($location=="Contact") {print ('href="contact.php" ');} elseif ($location=="Products") {print ('href="products.php" ');}?><?php if ($language == "EN") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "English";} else {print "Englisch";}?></a></li>
            <li><a <?php if ($location=="Home") {print ('href="index-de.php" ');} elseif ($location=="About" ) {print ('href="about-de.php" ');} elseif ($location=="Contact") {print ('href="contact-de.php" ');} elseif ($location=="Products") {print ('href="products-de.php" ');}?><?php if ($language == "DE") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($language == "EN") {print "German";} else {print "Deutsch";}?></a></li>
        </ul>
    </nav>
            <?php
        }
   ?>