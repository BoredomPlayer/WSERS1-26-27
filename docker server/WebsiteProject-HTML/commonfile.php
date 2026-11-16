   <?php

$lang="EN";

<<<<<<< HEAD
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
=======
$translations =[];

$fileTranslations = fopen("lang.csv","r");
while(!feof($fileTranslations))
    {
        $anotherLineOfText = fgets($fileTranslations);
        $oneLineArray = explode(";",$anotherLineOfText);
        if (count($oneLineArray)==3)
        {
            if ($lang=="EN")
            {
            $translations[$oneLineArray[0]] = $oneLineArray[1];
            }
            else{
                $translations[$oneLineArray[0]] = $oneLineArray[2];
            }
        }
    }

//var_dump($translations);


        function navigationBar($location)
>>>>>>> 27ee6312daf4003534840118126d7a2afa09d46c
        {
            ?>
    <nav>
        <ul id="main-menu">
<<<<<<< HEAD
            <li><a <?php if($lang=="EN"){ print ('href="index.php" ');} else {print ('href="index-de.php" ');}?><?php if ($location == "Home") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Home";} else {print "Home";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="about.php" ');} else {print ('href="about-de.php" ');}?><?php if ($location == "About") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "About";} else {print "Über Uns";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="contact.php" ');} else {print ('href="contact-de.php" ');}?><?php if ($location == "Contact") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Contact Us";} else {print "Kontaktiren Sie Uns";}?></a></li>
            <li><a <?php if($lang=="EN"){ print ('href="products.php" ');} else {print ('href="products-de.php" ');}?><?php if ($location == "Products") { echo ' class="active"'; } else {echo 'class="inactive"';} ?>><?php if($lang == "EN") {print "Products";} else {print "Produkte";}?></a></li>
=======
            
        </ul>
        <ul id="language-menu">
            <li ><a onclick="$lang='EN'" onclick="<?php if($location=="Home"){print("index.php");} elseif($location=="Contact"){print("contact.php");}elseif($location=="About"){print("about.php");}else{print("products.php");}?>">English</a></li>
            <li ><a onclick="$lang='DE'" onclick="<?php if($location=="Home"){print("index.php");} elseif($location=="Contact"){print("contact.php");}elseif($location=="About"){print("about.php");}else{print("products.php");}?>">German</a></li>
>>>>>>> 27ee6312daf4003534840118126d7a2afa09d46c
        </ul>
        <ul id="lang-menu">
            
    </ul>
    </nav>
            <?php
        }
   ?>